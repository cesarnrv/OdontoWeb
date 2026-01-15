/* eslint-disable no-undef */

; (($) => {
    window.registrarPromocion = () => {
        const html = `
            <form id="formRegistroPromocion" enctype="multipart/form-data">
                <div class="registro-container"> 
                    <div class="form-block">
                        <h3 class="form-block-title"><i class="fa-solid fa-syringe"></i> Datos Promoción</h3>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Titulo promoción *</label>
                                <input type="text" name="titulo_promocion" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Detalle *</label>
                                <input type="text" name="detalle_promocion" class="form-control" required>
                            </div>
                        </div> 
                        <div class="form-row">
                            <div class="form-col">
                                <label>Inicia</label>
                                <input type="date" name="fecha_inicio" class="form-control" required>
                            </div>
                            <div class="form-col">
                                <label>Culmina</label>
                                <input type="date" name="fecha_fin" class="form-control" required>
                            </div>
                        </div>   
                    </div> 

                    <!-- BLOQUE: TRATAMIENTOS -->
                    <div class="form-block full-width">
                        <h5 class="block-title">
                            <i class="fa fa-pill"></i> Tratamiento (opcional)
                        </h5>
                        <div class="block-content">
                            <div id="tratamientosContainer" class="tratamientos-grid"> 
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-col">
                                <label>Descuento</label>
                                <input type="number" step="0.1" name="descuento_porcentaje" class="form-control" >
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
                                <label>Imagen de la promo</label>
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

                </div>
                <input type="hidden" name="id_promocion" id="id_promocion_input" value="">
                <input type="hidden" name="accion" value="guardar">
            </form>
        `

        $.confirm({
            title: "Registrar Nueva Promoción",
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
                        guardarPromocion()
                    },
                },
                cancelar: {
                    text: "CANCELAR",
                    btnClass: "btn btn-secondary",
                },
            },
            onOpen: () => {
                inicializarEventosFoto()
                cargarTratamientos()
                inicializarInputFileCamera()
            },
        })
    }

    window.editarPromocion = (id_promocion) => {
        $.ajax({
            url: "./backend/registroPromocion.php",
            method: "POST",
            data: {
                accion: "obtener",
                id_promocion: id_promocion,
            },
            dataType: "json",
            beforeSend: () => {
                loader.style.display = "flex"
            },
            success: (response) => {
                loader.style.display = "none"
                if (response.success) {
                    const promocion = response.data
                    const html = `
                        <form id="formRegistroPromocion" enctype="multipart/form-data">
                            <div class="registro-container">
                                <div class="form-block">
                                    <h3 class="form-block-title"><i class="fa-solid fa-user"></i> Datos promoción</h3>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Titulo promoción *</label>
                                            <input type="text" name="titulo_promocion" class="form-control" value="${promocion.titulo_promocion || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Detalle *</label>
                                            <input type="text" name="detalle_promocion" class="form-control" value="${promocion.detalle_promocion || ""}" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Inicia</label>
                                            <input type="date" name="fecha_inicio" class="form-control" value="${promocion.fecha_inicio || ""}" required>
                                        </div>
                                        <div class="form-col">
                                            <label>Culmina</label>
                                            <input type="date" name="fecha_fin" class="form-control" value="${promocion.fecha_fin || ""}" required>
                                        </div>
                                    </div>   
                                </div>


                                <!-- BLOQUE: TRATAMIENTOS -->
                                <div class="form-block full-width">
                                    <h3 class="form-block-title"><i class="fa-solid fa-user"></i> Tratamiento (opcional)</h3> 
                                    <div class="block-content">
                                        <div id="tratamientosContainer" class="tratamientos-grid"> 
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-col">
                                            <label>Descuento</label>
                                            <input type="number" step="0.1" name="descuento_porcentaje" class="form-control" value="${promocion.descuento_porcentaje || ""}" >
                                        </div> 
                                    </div> 
                                </div>

                                <!-- BLOQUE: FOTOGRAFÍA -->
                                <div class="form-block full-width">
                                    <h3 class="form-block-title"><i class="fa-solid fa-image"></i> Imagen</h3>  
                                    <div class="block-content">
                                        <div class="form-group">
                                            <label>Imagen de la promo</label>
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


                            </div>
                            <input type="hidden" name="id_promocion" id="id_promocion" value="${id_promocion}">
                            <input type="hidden" name="accion" value="guardar">
                        </form>
                    `

                    $.confirm({
                        title: "Editar promocion",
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
                                    guardarPromocion()
                                },
                            },
                            cancelar: {
                                text: "CANCELAR",
                                btnClass: "btn btn-secondary",
                            },
                        },
                        onOpen: () => {
                            inicializarEventosFoto(promocion.path_promocion_imagen,'promo')
                            cargarTratamientos(promocion.tratamientos)
                            inicializarInputFileCamera()
                        },
                    })
                }
            },
            error: (error) => {
                console.error("[v0] Error al obtener las promociones:", error)
                alert("Error al obtener los datos de la promoción")
            },
        })
    }

    window.verImagenPromocion = (img = 'nn.jpg') => {
        const rutaBase = './assets/img/promo/';
        const rutaImagen = rutaBase + img;
        const rutaFallback = rutaBase + 'nn.jpg';
        const imgTemp = new Image();
        imgTemp.onload = function () {
            mostrarModal(rutaImagen);
        };
        imgTemp.onerror = function () {
            mostrarModal(rutaFallback);
        };
        imgTemp.src = rutaImagen;
        function mostrarModal(rutaFinal) {
            $.alert({
                title: false,
                content: `
                <img src="${rutaFinal}" class="promo-img">
            `,
                buttons: {
                    ok: {
                        text: "Cerrar",
                        btnClass: "btn-blue",
                        action: function () { }
                    }
                }
            });
            if (!document.getElementById('promo-img-style')) {
                const style = document.createElement('style');
                style.id = "promo-img-style";
                style.innerHTML = `
                .promo-img {
                    width: 100%;
                    max-width: 70vw; /* 70% de pantalla grande */
                    border-radius: 14px;
                    box-shadow: 0px 6px 18px rgba(0,0,0,0.25);
                }

                /* Para pantallas pequeñas (celulares) */
                @media (max-width: 600px) {
                    .promo-img {
                        max-width: 100vw !important;
                    }
                }
            `;
                document.head.appendChild(style);
            }
        }
    }

    function guardarPromocion() {
        const form = $("#formRegistroPromocion")[0]
        // Obtener tratamientos seleccionados
        const tratamientos = [];
        $(".chk-tratamiento:checked").each(function () {
            tratamientos.push($(this).val());
            return;
        });

        const formData = new FormData(form)

        if (compressedImages?.main) {
            console.log("Fotografía agregada al FormData:", compressedImages.main);
            formData.append("fotografia", compressedImages.main);
        } else {
            console.log("No se adjuntó imagen");
        }

        formData.append("tratamientos", JSON.stringify(tratamientos));

        $.ajax({
            url: "./backend/registroPromocion.php",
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
                                    window.getPromociones();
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
        window.registrarPromocion()
    })
})(window.jQuery)
