/* eslint-disable no-undef */
/* global $:writable, jQuery:writable, URL:writable, FormData:writable, navigator:writable, document:writable */


// Días de la semana para horarios
const DIAS_SEMANA = ["LUNES", "MARTES", "MIERCOLES", "JUEVES", "VIERNES", "SABADO", "DOMINGO"]

// getMedicos function declaration
function getMedicos() {
    // Placeholder for getMedicos function implementation
    console.log("Fetching list of doctors...")
}

// Declare jQuery variable
let jQuery

if (typeof window !== "undefined") {
    jQuery = window.jQuery || window.$
}

const $ = jQuery
    ; (($) => {
        // Inicializar evento del botón de registro
        $(document).ready(() => {
            $("#registro").on("click", (e) => {
                e.preventDefault()
                abrirFormularioMedico()
            })

            // Delegados para botones de editar
            /* $(document).on("click", '[onclick*="editarMedico"]', function () {
                const idMedico = $(this).attr("onclick").match(/\d+/)[0]
                editarMedico(idMedico)
            }) */
        })
    })(jQuery || $)

// Abrir formulario para nuevo médico
function abrirFormularioMedico() {
    compressedImages.main = null
    compressedImages.additional = []

    const formHtml = generarFormularioMedico(null)

    $.confirm({
        title: "Registrar Nuevo Médico",
        content: formHtml,
        type: "dark",
        columnClass: "col-md-10 col-md-offset-10 col-xs-10 col-xs-offset-10",
        buttons: {
            guardar: {
                text: "Guardar",
                btnClass: "btn-success",
                action: () => {
                    guardarMedico(null)
                },
            },
            cancelar: {
                text: "Cancelar",
                btnClass: "btn-danger",
            },
        },
        onOpen: () => {
            inicializarEventosFoto()
            inicializarHorarios()
            cargarTratamientos()
            inicializarInputFileCamera()
        },
    })
}

// Editar médico existente
function editarMedico(id_medico) {
    $.ajax({
        url: "./backend/registroMedico.php",
        type: "POST",
        data: { accion: "obtener", id_medico: id_medico },
        beforeSend: function () {
            loader_.style.display = "flex";
        },
        success: (response) => {
            loader_.style.display = "none";
            if (response.success) {
                const medico = response.data
                const formHtml = generarFormularioMedico(medico)

                $.confirm({
                    title: "Editar Médico: " + medico.nombre + " " + medico.paterno,
                    content: formHtml,
                    columnClass: "col-md-10 col-md-offset-10 col-xs-10 col-xs-offset-10",
                    buttons: {
                        actualizar: {
                            text: "Actualizar",
                            btnClass: "btn-success",
                            action: () => {
                                guardarMedico(id_medico)
                            },
                        },
                        cancelar: {
                            text: "Cancelar",
                            btnClass: "btn-danger",
                        },
                    },
                    onOpen: () => {
                        // Cargar datos existentes
                        $("#nombre").val(medico.nombre)
                        $("#paterno").val(medico.paterno)
                        $("#materno").val(medico.materno)
                        $("#ci").val(medico.ci)
                        $("#numero_contacto").val(medico.numero_contacto)
                        $("#correo").val(medico.correo)
                        $("#especialidad").val(medico.especialidad)
                        $("#anios_experiencia").val(medico.anios_experiencia)
                        $("#formacion").val(medico.formacion)
                        $("#descripcion_profesional").val(medico.descripcion_profesional)

                        inicializarEventosFoto(medico.path_fotografia)
                        inicializarHorarios(medico.horarios)
                        cargarTratamientos(medico.tratamientos)
                        inicializarInputFileCamera()

                        // Mostrar foto existente
                        if (medico.path_fotografia) {
                            const fotoHtml = `<div class="preview-item">
                                <img src="./assets/img/doctor/${medico.path_fotografia}" alt="Foto actual">
                                <div class="preview-info">Foto actual del médico</div>
                            </div>`
                            $("#imagenPrincipalPreview").html(fotoHtml)
                        }
                    },
                })
            } else {
                alert(response.message);
            }
        },
        error: () => {
            alert("Error al obtener datos del médico")
        },
    })
}

// Generar HTML del formulario
function generarFormularioMedico(medico = null) {
    const esEdicion = medico !== null

    return `
    <div class="registro-medico-form">
    <!-- BLOQUE: DATOS PERSONALES -->
    <div class="form-block">
        <h5 class="block-title">
            <i class="fa fa-user"></i> Datos Personales
        </h5>
        <div class="block-content">
            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" id="nombre" class="form-control" value="Carlos" required>
            </div>
            <div class="form-group">
                <label>Apellido Paterno *</label>
                <input type="text" id="paterno" class="form-control" value="Mendoza" required>
            </div>
            <div class="form-group">
                <label>Apellido Materno</label>
                <input type="text" id="materno" class="form-control" value="Quispe">
            </div>
            <div class="form-group">
                <label>C.I. *</label>
                <input type="text" id="ci" class="form-control" value="7894561" ${esEdicion ? "readonly" : "required"}>
            </div>
            <div class="form-group">
                <label>Teléfono *</label>
                <input type="text" id="numero_contacto" class="form-control" value="71234567" required>
            </div>
            <div class="form-group">
                <label>Correo Electrónico *</label>
                <input type="email" id="correo" class="form-control" value="carlos.mendoza@example.com" required>
            </div>
        </div>
    </div>

    <!-- BLOQUE: DATOS PROFESIONALES -->
    <div class="form-block">
        <h5 class="block-title">
            <i class="fa fa-stethoscope"></i> Datos Profesionales
        </h5>
        <div class="block-content">
            <div class="form-group">
                <label>Especialidad *</label>
                <input type="text" id="especialidad" class="form-control" value="Odontología General" required>
            </div>
            <div class="form-group">
                <label>Años de Experiencia *</label>
                <input type="number" id="anios_experiencia" class="form-control" min="0" value="8" required>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Formación</label>
                <textarea id="formacion" class="form-control" rows="3">Licenciatura en Odontología - UMSA
Diplomado en Rehabilitación Oral
Certificación en Radiología Dental</textarea>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
                <label>Descripción Profesional</label>
                <textarea id="descripcion_profesional" class="form-control" rows="3">Profesional comprometido con la salud bucal, especializado en tratamientos preventivos y restaurativos.</textarea>
            </div>
        </div>
    </div>

    <!-- BLOQUE: FOTOGRAFÍA -->
    <div class="form-block full-width">
        <h5 class="block-title">
            <i class="fa fa-image"></i> Fotografía
        </h5>
        <div class="block-content">
            <div class="form-group">
                <label>Fotografía del Médico</label>
                <div class="input-group">
                    <input type="file" id="imagenPrincipal" class="form-control" accept="image/*">
                    <button class="btn btn-info" type="button" id="btnCapturar">
                        <i class="fa fa-camera"></i> Capturar
                    </button>
                </div>
            </div>
            <div id="imagenPrincipalPreview" class="image-preview-container mt-3"></div>
        </div>
    </div>

    <!-- BLOQUE: HORARIOS -->
    <div class="form-block full-width">
        <h5 class="block-title">
            <i class="fa fa-calendar"></i> Horarios de Atención
        </h5>
        <div class="block-content">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Día</th>
                            <th>Disponible</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                        </tr>
                    </thead>
                    <tbody id="horariosTable">
                        <tr>
                            <td>Lunes</td>
                            <td><input type="checkbox" checked></td>
                            <td><input type="time" value="08:00"></td>
                            <td><input type="time" value="12:00"></td>
                        </tr>
                        <tr>
                            <td>Martes</td>
                            <td><input type="checkbox" checked></td>
                            <td><input type="time" value="08:00"></td>
                            <td><input type="time" value="12:00"></td>
                        </tr>
                        <tr>
                            <td>Miércoles</td>
                            <td><input type="checkbox"></td>
                            <td><input type="time" value="00:00"></td>
                            <td><input type="time" value="00:00"></td>
                        </tr>
                        <tr>
                            <td>Jueves</td>
                            <td><input type="checkbox" checked></td>
                            <td><input type="time" value="14:00"></td>
                            <td><input type="time" value="18:00"></td>
                        </tr>
                        <tr>
                            <td>Viernes</td>
                            <td><input type="checkbox" checked></td>
                            <td><input type="time" value="09:00"></td>
                            <td><input type="time" value="13:00"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- BLOQUE: TRATAMIENTOS -->
    <div class="form-block full-width">
        <h5 class="block-title">
            <i class="fa fa-pill"></i> Tratamientos
        </h5>
        <div class="block-content">
            <div id="tratamientosContainer" class="tratamientos-grid"> 
            </div>
        </div>
    </div>
</div>

    `
} 

// Inicializar horarios
function inicializarHorarios(horariosExistentes = []) {
    // --- Normalizar: convertir ARRAY a OBJETO por día ---
    let horariosMap = {};
    if (Array.isArray(horariosExistentes)) {
        horariosExistentes.forEach(h => {
            horariosMap[h.dia] = h; // ejemplo: horariosMap["JUEVES"] = {...}
        });
    }

    let html = "";
    DIAS_SEMANA.forEach((dia) => {

        const existe = horariosMap[dia] ? true : false;
        const hora_inicio = existe
            ? horariosMap[dia].hora_inicio_atencion.substring(0, 5)  // “08:00”
            : "08:00";

        const hora_fin = existe
            ? horariosMap[dia].hora_maxima_atencion.substring(0, 5)
            : "17:00";

        html += `
            <tr data-dia="${dia}">
                <td>${dia}</td>
                <td>
                    <input type="checkbox" class="chk-horario" 
                            ${existe ? "checked" : ""} 
                            data-dia="${dia}">
                </td>
                <td>
                    <input type="time" class="form-control form-control-sm hora-inicio" 
                            value="${hora_inicio}" 
                            ${existe ? "" : "disabled"}>
                </td>
                <td>
                    <input type="time" class="form-control form-control-sm hora-fin" 
                            value="${hora_fin}" 
                            ${existe ? "" : "disabled"}>
                </td>
            </tr>
        `;
    });

    $("#horariosTable").html(html);

    // Evento checkbox (habilitar/deshabilitar)
    $(document).off("change", ".chk-horario");
    $(document).on("change", ".chk-horario", function () {
        const $row = $(this).closest("tr");
        const $inicio = $row.find(".hora-inicio");
        const $fin = $row.find(".hora-fin");

        if ($(this).is(":checked")) {
            $inicio.removeAttr("disabled");
            $fin.removeAttr("disabled");
        } else {
            $inicio.attr("disabled", true);
            $fin.attr("disabled", true);
        }
    });
} 

// Guardar médico
function guardarMedico(id_medico = null) {
    // Validar campos obligatorios
    const camposObligatorios = [
        "#nombre", "#paterno", "#ci",
        "#numero_contacto", "#correo",
        "#especialidad", "#anios_experiencia"
    ];

    for (const campo of camposObligatorios) {
        if (!$(campo).val()) {
            alert("Por favor complete todos los campos obligatorios");
            return false;
        }
    }

    // Obtener horarios seleccionados
    const horarios = [];
    $(".chk-horario:checked").each(function () {
        const row = $(this).closest("tr");
        horarios.push({
            dia: $(this).data("dia"),
            hora_inicio: row.find(".hora-inicio").val(),
            hora_fin: row.find(".hora-fin").val(),
            seleccionado: true
        });
    });

    if (horarios.length === 0) {
        alert("Por favor seleccione al menos un día de atención");
        return false;
    }

    // Obtener tratamientos seleccionados
    const tratamientos = [];
    $(".chk-tratamiento:checked").each(function () {
        tratamientos.push($(this).val());
    });

    if (tratamientos.length === 0) {
        alert("Por favor seleccione al menos un tratamiento");
        return false;
    }

    // Construir FormData para envío al backend
    const formData = new FormData();
    formData.append("accion", "guardar");
    formData.append("id_medico", id_medico ?? "");
    formData.append("nombre", $("#nombre").val());
    formData.append("paterno", $("#paterno").val());
    formData.append("materno", $("#materno").val());
    formData.append("ci", $("#ci").val());
    formData.append("numero_contacto", $("#numero_contacto").val());
    formData.append("correo", $("#correo").val());
    formData.append("especialidad", $("#especialidad").val());
    formData.append("anios_experiencia", $("#anios_experiencia").val());
    formData.append("formacion", $("#formacion").val());
    formData.append("descripcion_profesional", $("#descripcion_profesional").val());
    formData.append("horarios", JSON.stringify(horarios));
    formData.append("tratamientos", JSON.stringify(tratamientos));

    // Adjuntar fotografía si existe
    if (compressedImages?.main) {
        console.log("Fotografía agregada al FormData:", compressedImages.main);
        formData.append("fotografia", compressedImages.main);
    } else {
        console.log("No se adjuntó imagen");
    }

    // Envío AJAX
    $.ajax({
        url: "./backend/registroMedico.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        beforeSend: () => {
            loader.style.display = "flex";
        },

        success: (response) => {
            loader.style.display = "none";

            if (response.success) {
                getMedicos();
            } else {
                alert("Error: " + response.message);
                if (response.message === "sesion_expirada") {
                    window.location = "login.php";
                }
            }
        },

        error: () => {
            loader.style.display = "none";
            alert("Error al guardar el médico");
        }
    });

    return false;
} 

// Función horarioMedico para ver citas
function horarioMedico(id_medico) {
    const hoy = new Date()
    const inicio = new Date(hoy.getTime() - 7 * 24 * 60 * 60 * 1000)
    const fin = new Date(hoy.getTime() + 7 * 24 * 60 * 60 * 1000)

    const fecha_inicio = inicio.toISOString().split("T")[0]
    const fecha_fin = fin.toISOString().split("T")[0]

    const calendarHtml = '<div id="tuiCalendar" style="height: 600px;"></div>'

    $.confirm({
        title: "Agenda del Médico",
        content: calendarHtml,
        columnClass: "col-md-10 col-md-offset-10 col-xs-10 col-xs-offset-10",
        buttons: {
            cerrar: {
                text: "Cerrar",
                btnClass: "btn-danger",
            },
        },
        onOpen: () => {
            cargarCalendarioMedico(id_medico, fecha_inicio, fecha_fin)
        },
    })
}

// Cargar calendario con citas
function cargarCalendarioMedico(id_medico, fecha_inicio, fecha_fin) {
    $.ajax({
        url: "./backend/getAgendaMedico.php",
        type: "GET",
        data: {
            id_medico: id_medico,
            fecha_inicio: fecha_inicio,
            fecha_fin: fecha_fin,
        },
        beforeSend: function () {
            $("#tuiCalendar").html('<div id="loader2" class="loader-overlay" style="display:none;"><div class="loader"></div></div>')
            const loader_ = document.getElementById("loader2");
            loader_.style.display = "flex";
        },
        success: (response) => {
            loader_.style.display = "none";
            console.log(response);
            if (response.success) {
                const citas = response.data
                renderizarCalendario(citas)
            }
        },
    })
}

// Renderizar calendario TUI
function renderizarCalendario(citas) {
    let calendarioHtml = '<table class="table table-sm table-hover">'
    calendarioHtml += "<thead><tr><th>Fecha</th><th>Hora</th><th>Paciente</th><th>Estado</th></tr></thead>"
    calendarioHtml += "<tbody>"

    const estadoColores = {
        AGENDADO: "#0066cc",
        NO_SE_PRESENTO: "#999999",
        EN_ATENCION: "#ffcc00",
        ATENDIDO: "#00cc00",
        CANCELADO_PACIENTE: "#ff0000",
        CANCELADO_DOCTOR: "#ff00ff",
    }

    const estadoTexto = {
        AGENDADO: "Agendado",
        NO_SE_PRESENTO: "No se presentó",
        EN_ATENCION: "En atención",
        ATENDIDO: "Atendido",
        CANCELADO_PACIENTE: "Cancelado (Paciente)",
        CANCELADO_DOCTOR: "Cancelado (Doctor)",
    }

    citas.forEach((cita) => {
        const fecha = cita.start.split("T")[0]
        const hora = cita.start.split("T")[1].substring(0, 5)
        const color = estadoColores[cita.state] || "#000"
        const texto = estadoTexto[cita.state] || cita.state

        calendarioHtml += `
        <tr style="border-left: 5px solid ${color};">
            <td>${fecha}</td>
            <td>${hora}</td>
            <td>${cita.title}</td>
            <td><span class="badge" style="background-color: ${color}; color: white;">${texto}</span></td>
        </tr>
        `
    })

    calendarioHtml += "</tbody></table>"
    $("#tuiCalendar").html(calendarioHtml)

}
