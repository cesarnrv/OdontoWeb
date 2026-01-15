/* global $, jQuery, tui */
/* eslint-disable no-undef */

; (($) => {
  let calendar

  $(document).ready(() => {
    inicializarCalendario()
  })

  function inicializarCalendario() {
    const calendarEl = document.getElementById("calendar")
    if (!calendarEl) return

    const Container = $.util.defineClass(null, {
      init: function (element, options, template) {
        this.element = element
        this.options = options || {}
        this.template = template
      },
    })

    const defaultTheme = {
      "common.backgroundColor": "#fafafa",
      "common.border": "1px solid #d5d5d5",
      "week.today.backgroundColor": "#d5f0ff",
      "week.daygridLeft.width": "100px",
      "week.timegridLeft.width": "100px",
    }

    const tui = window.tui // Declare tui variable
    calendar = new tui.Calendar(calendarEl, {
      defaultView: "month",
      taskView: false,
      scheduleView: ["time", "allday"],
      theme: defaultTheme,
      week: {
        showTimezoneCollapseButton: false,
        timezonesCollapsed: false,
        showNowIndicator: true,
        showNewEventTime: true,
      },
      month: {
        narrowWeekend: true,
        startDayOfWeek: 1,
      },
      useDetailPopup: false,
      useCreationPopup: false,
      isReadOnly: false,
    })

    // Cargar eventos del servidor
    loadCitas()

    // Event: Click en fecha
    calendar.on("clickDateTime", (event) => {
      const fecha = formatDate(event.date)
      abrirFormularioRegistroCita(fecha)
    })

    // Event: Click en evento existente
    calendar.on("selectSchedule", (event) => {
      mostrarDetallesCita(event.schedule)
    })

    // Recargar citas cada 5 minutos
    setInterval(loadCitas, 300000)
  }

  function loadCitas() {
    const startDate = new Date()
    startDate.setDate(startDate.getDate() - 30)
    const endDate = new Date()
    endDate.setDate(endDate.getDate() + 30)

    $.ajax({
      async: true,
      type: "GET",
      url: "./backend/getCitas.php",
      data: {
        start: formatDate(startDate),
        end: formatDate(endDate),
      },
      success: (response) => {
        if (typeof response === "string") {
          response = JSON.parse(response)
        }

        calendar.clear()
        response.forEach((event) => {
          calendar.createSchedules([
            {
              id: event.id,
              calendarId: "1",
              title: event.title,
              start: event.start,
              end: event.end,
              color: "#fff",
              backgroundColor: event.backgroundColor,
              borderColor: event.borderColor,
              isAllDay: false,
              customData: {
                estado: event.estado,
                paciente: event.paciente,
                medico: event.medico,
                sintomas: event.sintomas,
              },
            },
          ])
        })
      },
      error: (xhr, status, error) => {
        console.log("[v0] Error loading appointments:", error)
      },
    })
  }

  function formatDate(date) {
    const d = new Date(date)
    const month = String(d.getMonth() + 1).padStart(2, "0")
    const day = String(d.getDate()).padStart(2, "0")
    const year = d.getFullYear()
    return year + "-" + month + "-" + day
  }

  function abrirFormularioRegistroCita(fecha) {
    $.confirm({
      boxWidth: "90%",
      useBootstrap: false,
      title: "Registrar Nueva Cita",
      content: `
                <div class="form-registro-cita">
                    <div class="form-group">
                        <label for="cita_fecha">Fecha <span style="color: red;">*</span></label>
                        <input type="date" id="cita_fecha" class="form-control" value="${fecha}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="cita_paciente">Paciente <span style="color: red;">*</span></label>
                        <select id="cita_paciente" class="form-control select2-cita-paciente" style="width: 100%;"></select>
                    </div>
                    <div class="form-group">
                        <label for="cita_medico">Médico <span style="color: red;">*</span></label>
                        <select id="cita_medico" class="form-control select2-cita-medico" style="width: 100%;"></select>
                    </div>
                    <div class="form-group">
                        <label for="cita_hora">Hora Disponible <span style="color: red;">*</span></label>
                        <select id="cita_hora" class="form-control" style="width: 100%;">
                            <option value="">Selecciona médico primero</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cita_duracion">Duración (minutos)</label>
                        <input type="number" id="cita_duracion" class="form-control" value="30" min="15" max="120">
                    </div>
                    <div class="form-group">
                        <label for="cita_sintomas">Síntomas/Descripción</label>
                        <textarea id="cita_sintomas" class="form-control" rows="3" placeholder="Describe los síntomas del paciente..."></textarea>
                    </div>
                </div>
            `,
      onOpen: () => {
        setTimeout(() => {
          // Inicializar Select2 para pacientes
          $(".select2-cita-paciente").select2({
            placeholder: "Buscar paciente...",
            allowClear: true,
            ajax: {
              url: "./backend/getPacientesSelect2.php",
              dataType: "json",
              delay: 250,
              data: (params) => ({ q: params.term || "" }),
              processResults: (data) => ({ results: data.results }),
            },
            dropdownParent: $(".jconfirm-content"),
          })

          // Inicializar Select2 para médicos
          $(".select2-cita-medico").select2({
            placeholder: "Buscar médico...",
            allowClear: true,
            ajax: {
              url: "./backend/getMedicosSelect2.php",
              dataType: "json",
              delay: 250,
              data: (params) => ({ q: params.term || "" }),
              processResults: (data) => ({ results: data.results }),
            },
            dropdownParent: $(".jconfirm-content"),
          })

          // Event: Cambio de médico para cargar horarios
          $("#cita_medico").on("change", () => {
            cargarHorariosDisponibles()
          })
        }, 300)
      },
      buttons: {
        guardar: {
          text: "Guardar Cita",
          btnClass: "btn-success",
          action: () => {
            guardarCita()
          },
        },
        cancelar: {
          text: "Cancelar",
          btnClass: "btn-secondary",
        },
      },
    })
  }

  function cargarHorariosDisponibles() {
    const id_medico = $("#cita_medico").val()
    const fecha = $("#cita_fecha").val()

    if (!id_medico || !fecha) {
      $("#cita_hora").html('<option value="">Selecciona médico y fecha</option>')
      return
    }

    $.ajax({
      async: true,
      type: "GET",
      url: "./backend/getHorariosDisponibles.php",
      data: {
        id_medico: id_medico,
        fecha: fecha,
      },
      success: (response) => {
        if (typeof response === "string") {
          response = JSON.parse(response)
        }

        const horarioSelect = $("#cita_hora")
        horarioSelect.empty()

        if (response.results && response.results.length > 0) {
          horarioSelect.append('<option value="">Selecciona hora</option>')
          response.results.forEach((horario) => {
            horarioSelect.append(
              `<option value="${horario.hora}" data-id-agenda="${horario.id_agenda}">${horario.hora}</option>`,
            )
          })
        } else {
          horarioSelect.html('<option value="">No hay horarios disponibles</option>')
        }
      },
      error: (xhr, status, error) => {
        console.log("[v0] Error loading schedules:", error)
        $("#cita_hora").html('<option value="">Error al cargar horarios</option>')
      },
    })
  }

  function guardarCita() {
    const fecha = $("#cita_fecha").val()
    const id_paciente = $("#cita_paciente").val()
    const id_medico = $("#cita_medico").val()
    const hora = $("#cita_hora").val()
    const id_medico_agenda = $("#cita_hora option:selected").data("id-agenda")
    const duracion = $("#cita_duracion").val()
    const sintomas = $("#cita_sintomas").val()

    if (!fecha || !id_paciente || !id_medico || !hora) {
      alert("Por favor completa todos los campos obligatorios")
      return false
    }

    $.ajax({
      async: true,
      type: "POST",
      url: "./backend/registroCita.php",
      data: {
        fecha_cita: fecha,
        hora_cita: hora,
        id_medico_agenda: id_medico_agenda,
        id_paciente: id_paciente,
        descripcion_sintomas: sintomas,
        duracion_minutos: duracion,
      },
      success: (response) => {
        if (typeof response === "string") {
          response = JSON.parse(response)
        }

        if (response.success) {
          $.alert({
            title: "Éxito",
            content: "Cita registrada correctamente",
            type: "green",
            onClose: () => {
              loadCitas()
            },
          })
          return true
        } else {
          $.alert({
            title: "Error",
            content: response.message || "Error al registrar cita",
            type: "red",
          })
          return false
        }
      },
      error: (xhr, status, error) => {
        console.log("[v0] Error saving appointment:", error)
        $.alert({
          title: "Error",
          content: "Error al registrar cita: " + error,
          type: "red",
        })
        return false
      },
    })
  }

  function mostrarDetallesCita(schedule) {
    const customData = schedule.customData || {}
    $.alert({
      title: "Detalles de la Cita",
      content: `
                <div class="detalles-cita">
                    <p><strong>Paciente:</strong> ${customData.paciente || "N/A"}</p>
                    <p><strong>Médico:</strong> ${customData.medico || "N/A"}</p>
                    <p><strong>Hora:</strong> ${schedule.start.substring(11, 16)}</p>
                    <p><strong>Estado:</strong> ${customData.estado || "N/A"}</p>
                    <p><strong>Síntomas:</strong> ${customData.sintomas || "N/A"}</p>
                </div>
            `,
      type: "blue",
    })
  }
})(window.jQuery) // Declare jQuery variable
