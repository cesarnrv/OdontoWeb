/* eslint-disable no-undef */

; (($) => {
    window.registrarTratamiento = () => {
        const html = `
            <form id="formRegistroTratamiento" enctype="multipart/form-data">
                <div class="registro-container"> 
                    <div class="form-block">
                        <h3 class="form-block-title"><i class="fa-solid fa-syringe"></i> Datos Tratamiento</h3>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Nombre *</label>
                                <input type="text" name="nombre_tratamiento" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Detalle *</label>
                                <input type="text" name="detalle_tratamiento" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Precio base</label>
                                <input type="number" step="0.1" name="precio" class="form-control">
                            </div>
                            <div class="form-col">
                                <label>Duracion por sesión [min]</label>
                                <input type="number" step="1" name="duracion_estimada_minutos" class="form-control" required>
                            </div>
                        </div> 
                    </div> 

                </div>
                <input type="hidden" name="id_tratamiento" id="id_tratamiento_input" value="">
                <input type="hidden" name="accion" value="guardar">
            </form>
        `

        $.confirm({
            title: "Registrar Nuevo Tratamiento",
            content: html,
            boxWidth: "90%",
            columnClass: "col-md-10 col-md-offset-10 col-xs-10 col-xs-offset-10",
            maxWidth: "1400px",
            useBootstrap: false,
            buttons: {
                guardar: {
                    text: "GUARDAR",
                    btnClass: "btn btn-success",
                    action: () => {
                        guardarTratamiento()
                    },
                },
                cancelar: {
                    text: "CANCELAR",
                    btnClass: "btn btn-secondary",
                },
            },
        })
    }

    window.editarTratamiento = (id_tratamiento) => {
        $.ajax({
            url: "./backend/registroTratamiento.php",
            method: "POST",
            data: {
                accion: "obtener",
                id_tratamiento: id_tratamiento,
            },
            dataType: "json",
            beforeSend: () => {
                loader.style.display = "flex"
            },
            success: (response) => {
                loader.style.display = "none"
                if (response.success) {
                    const tratamiento = response.data
                    const html = `
                        <form id="formRegistroTratamiento" enctype="multipart/form-data">
                            <div class="registro-container">
                                <div class="form-block">
                                    <h3 class="form-block-title"><i class="fa-solid fa-user"></i> Datos Personales</h3>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Nombre *</label>
                                            <input type="text" name="nombre_tratamiento" class="form-control" value="${tratamiento.nombre_tratamiento || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Detalle *</label>
                                            <input type="text" name="detalle_tratamiento" class="form-control" value="${tratamiento.detalle_tratamiento || ""}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Precio base</label>
                                            <input type="number" step="0.1" name="precio" class="form-control" value="${tratamiento.precio || ""}">
                                        </div>
                                        <div class="form-col">
                                            <label>Duracion por sesión [min]</label>
                                            <input type="number" step="1" name="duracion_estimada_minutos" class="form-control" value="${tratamiento.duracion_estimada_minutos || ""}" >
                                        </div>
                                    </div> 
                                </div>

                            </div>
                            <input type="hidden" name="id_tratamiento" id="id_tratamiento" value="${id_tratamiento}">
                            <input type="hidden" name="accion" value="guardar">
                        </form>
                    `

                    $.confirm({
                        title: "Editar tratamiento",
                        content: html,
                        boxWidth: "90%",
                        columnClass: "col-md-10 col-md-offset-10 col-xs-10 col-xs-offset-10",
                        maxWidth: "1400px",
                        useBootstrap: false,
                        buttons: {
                            guardar: {
                                text: "GUARDAR",
                                btnClass: "btn btn-success",
                                action: () => {
                                    guardarTratamiento()
                                },
                            },
                            cancelar: {
                                text: "CANCELAR",
                                btnClass: "btn btn-secondary",
                            },
                        },
                    })
                }
            },
            error: (error) => {
                console.error("[v0] Error al obtener los tratamiento:", error)
                alert("Error al obtener los datos del tratamiento")
            },
        })
    }

    function guardarTratamiento() {
        const form = $("#formRegistroTratamiento")[0]
        const formData = new FormData(form)

        $.ajax({
            url: "./backend/registroTratamiento.php",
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
                                    window.getTratamientos();
                                }
                            }
                        }
                    });
                } else {
                    $.alert({
                        title: "Error",
                        content: response.message || "Error al guardar el tratamiento",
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
        window.registrarTratamiento()
    })
})(window.jQuery)
