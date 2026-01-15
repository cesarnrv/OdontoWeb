/* eslint-disable no-undef */
/* global $ jQuery getPacientes */

; (($) => {
    window.registrarPaciente = () => {
        const html = `
            <form id="formRegistroPaciente" enctype="multipart/form-data">
                <div class="registro-container">
                    <!-- Datos Personales -->
                    <div class="form-block">
                        <h3 class="form-block-title"><i class="fa-solid fa-user"></i> Datos Personales</h3>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Nombre *</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Apellido Paterno *</label>
                                <input type="text" name="paterno" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Apellido Materno</label>
                                <input type="text" name="materno" class="form-control">
                            </div>
                            <div class="form-col">
                                <label>C.I. *</label>
                                <input type="text" name="ci" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Teléfono *</label>
                                <input type="text" name="numero_contacto" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Correo Electrónico *</label>
                                <input type="email" name="correo" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row full-width">
                            <div class="form-col">
                                <label>Persona de Referencia</label>
                                <select name="id_referencia_persona" class="form-control select2-referencia" style="width: 100%;"></select>
                            </div>
                        </div>
                    </div>

                    <!-- Datos del Paciente -->
                    <div class="form-block">
                        <h3 class="form-block-title"><i class="fa-solid fa-hospital-user"></i> Datos del Paciente</h3>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Fecha de Nacimiento *</label>
                                <input type="date" name="fecha_nacimiento" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Sexo *</label>
                                <select name="sexo" class="form-control" required>
                                    <option value="OTRO">Seleccionar...</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option> 
                                </select>
                            </div>
                        </div>
                        <div class="form-row full-width">
                            <div class="form-col">
                                <label>Alergias</label>
                                <textarea name="alergias" class="form-control" rows="3" placeholder="Describe las alergias del paciente..."></textarea>
                            </div>
                        </div>
                        <div class="form-row full-width">
                            <div class="form-col">
                                <label>Antecedentes Médicos</label>
                                <textarea name="antecedentes_medicos" class="form-control" rows="3" placeholder="Describe los antecedentes médicos del paciente..."></textarea>
                            </div>
                        </div> 
                    </div>
                </div>
                <input type="hidden" name="id_paciente" id="id_paciente_input" value="">
                <input type="hidden" name="accion" value="guardar">
            </form>
        `

        $.confirm({
            title: "Registrar Nuevo Paciente",
            content: html,
            boxWidth: "90%",
            maxWidth: "1400px",
            useBootstrap: false,
            buttons: {
                guardar: {
                    text: "GUARDAR",
                    btnClass: "btn btn-success",
                    action: () => {
                        guardarPaciente()
                    },
                },
                cancelar: {
                    text: "CANCELAR",
                    btnClass: "btn btn-secondary",
                },
            },
            onOpen: () => {
                setTimeout(() => {
                    inicializarSelect2()
                }, 300)
            },
        })
    }

    window.editarPaciente = (id_paciente) => {
        $.ajax({
            url: "./backend/registroPaciente.php",
            method: "POST",
            data: {
                accion: "obtener",
                id_paciente: id_paciente,
            },
            dataType: "json",
            beforeSend: () => {
                loader.style.display = "flex"
            },
            success: (response) => {
                loader.style.display = "none"
                if (response.success) {
                    const paciente = response.data
                    const html = `
                        <form id="formRegistroPaciente" enctype="multipart/form-data">
                            <div class="registro-container">
                                <div class="form-block">
                                    <h3 class="form-block-title"><i class="fa-solid fa-user"></i> Datos Personales</h3>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Nombre *</label>
                                            <input type="text" name="nombre" class="form-control" value="${paciente.nombre || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Apellido Paterno *</label>
                                            <input type="text" name="paterno" class="form-control" value="${paciente.paterno || ""}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Apellido Materno</label>
                                            <input type="text" name="materno" class="form-control" value="${paciente.materno || ""}">
                                        </div>
                                        <div class="form-col">
                                            <label>C.I. *</label>
                                            <input type="text" name="ci" class="form-control" value="${paciente.ci || ""}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Teléfono *</label>
                                            <input type="text" name="numero_contacto" class="form-control" value="${paciente.numero_contacto || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Correo Electrónico *</label>
                                            <input type="email" name="correo" class="form-control" value="${paciente.correo || ""}" required>
                                        </div>
                                    </div>
                                    <div class="form-row full-width">
                                        <div class="form-col">
                                            <label>Persona de Referencia</label>
                                            <select name="id_referencia_persona" class="form-control select2-referencia" style="width: 100%;" data-value="${paciente.id_referencia_persona || ""}"></select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-block">
                                    <h3 class="form-block-title"><i class="fa-solid fa-hospital-user"></i> Datos del Paciente</h3>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Fecha de Nacimiento *</label>
                                            <input type="date" name="fecha_nacimiento" class="form-control" value="${paciente.fecha_nacimiento || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Sexo *</label>
                                            <select name="sexo" class="form-control" required>
                                                <option value="OTRO">Seleccionar...</option>
                                                <option value="M" ${paciente.sexo === "M" ? "selected" : ""}>Masculino</option>
                                                <option value="F" ${paciente.sexo === "F" ? "selected" : ""}>Femenino</option>
                                                <option value="OTRO" ${paciente.sexo === "OTRO" ? "selected" : ""}>Otro</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row full-width">
                                        <div class="form-col">
                                            <label>Alergias</label>
                                            <textarea name="alergias" class="form-control" rows="3">${paciente.alergias || ""}</textarea>
                                        </div>
                                    </div>
                                    <div class="form-row full-width">
                                        <div class="form-col">
                                            <label>Antecedentes Médicos</label>
                                            <textarea name="antecedentes_medicos" class="form-control" rows="3">${paciente.antecedentes_medicos || ""}</textarea>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <input type="hidden" name="id_paciente" id="id_paciente_input" value="${id_paciente}">
                            <input type="hidden" name="accion" value="guardar">
                        </form>
                    `

                    $.confirm({
                        title: "Editar Paciente",
                        content: html,
                        boxWidth: "90%",
                        maxWidth: "1400px",
                        useBootstrap: false,
                        buttons: {
                            guardar: {
                                text: "GUARDAR",
                                btnClass: "btn btn-success",
                                action: () => {
                                    guardarPaciente()
                                },
                            },
                            cancelar: {
                                text: "CANCELAR",
                                btnClass: "btn btn-secondary",
                            },
                        },
                        onOpen: () => {
                            setTimeout(() => {
                                inicializarSelect2(paciente.id_referencia_persona)
                            }, 300)
                        },
                    })
                }
            },
            error: (error) => {
                console.error("[v0] Error al obtener paciente:", error)
                alert("Error al obtener los datos del paciente")
            },
        })
    }

    function inicializarSelect2(selectedValue = null) {
        if ($(".select2-referencia").hasClass("select2-hidden-accessible")) {
            $(".select2-referencia").select2("destroy")
        }

        const modalContainer = $(".jconfirm").find(".jconfirm-content")

        $(".select2-referencia").select2({
            ajax: {
                url: "./backend/getPersonasReferencia.php",
                dataType: "json",
                delay: 250,
                data: (params) => ({
                    q: params.term || "",
                }),
                processResults: (data) => {
                    console.log("[v0] Select2 data received:", data)
                    return {
                        results: data.results,
                    }
                },
            },
            allowClear: true,
            placeholder: "Buscar persona de referencia...",
            minimumInputLength: 0,
            width: "100%",
            dropdownParent: modalContainer,
        })

        $(".select2-referencia").on("select2:opening", function () {
            if (!$(this).data("select2").dropdown.$search) {
                return
            }
            $(this).data("select2").dropdown.$search.prop("placeholder", "Buscar por nombre o C.I.")
        });

        if (selectedValue) {
            $.ajax({
                url: "./backend/getPersonasReferencia.php",
                dataType: "json",
                data: {
                    q: "",
                },
                success: (data) => {
                    console.log("[v0] All personas loaded:", data)
                    const option = data.results.find((r) => r.id == selectedValue)
                    if (option) {
                        const newOption = new Option(option.text, option.id, true, true)
                        $(".select2-referencia").append(newOption).trigger("change")
                    }
                },
            })
        }
    }

    function guardarPaciente() {
        const form = $("#formRegistroPaciente")[0]
        const formData = new FormData(form)

        $.ajax({
            url: "./backend/registroPaciente.php",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: () => {
                loader.style.display = "flex"
            },
            success: (response) => {
                loader.style.display = "none"
                if (response.success) {
                    $.alert({
                        title: "Éxito",
                        content: response.message,
                        buttons: {
                            ok: {
                                text: "OK",
                                btnClass: "btn-blue",
                                action: function () {
                                    window.getPacientes();
                                }
                            }
                        }
                    });
                } else {
                    $.alert({
                        title: "Error",
                        content: response.message || "Error al guardar el paciente",
                    })
                }
            },
            error: (error) => {
                console.error("[v0] Error:", error)
                $.alert({
                    title: "Error",
                    content: "Error al procesar la solicitud",
                })
            },
        })

        return false
    }

    $(document).on("click", "#registro", () => {
        window.registrarPaciente()
    })
})(window.jQuery)
