/**
* Template Name: MediTrust
* Template URL: https://bootstrapmade.com/meditrust-bootstrap-hospital-website-template/
* Updated: Jul 04 2025 with Bootstrap v5.3.7
* Author: BootstrapMade.com
* License: https://bootstrapmade.com/license/
*/

(function () {
  "use strict";

  /**
   * Apply .scrolled class to the body as the page is scrolled down
   */
  function toggleScrolled() {
    const selectBody = document.querySelector('body');
    const selectHeader = document.querySelector('#header');
    if (!selectHeader || (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top'))) return;
    window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
  }

  document.addEventListener('scroll', toggleScrolled);
  window.addEventListener('load', toggleScrolled);

  /**
   * Mobile nav toggle
   */
  const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

  function mobileNavToogle() {
    document.querySelector('body').classList.toggle('mobile-nav-active');
    mobileNavToggleBtn.classList.toggle('bi-list');
    mobileNavToggleBtn.classList.toggle('bi-x');
  }
  if (mobileNavToggleBtn) {
    mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
  }

  /**
   * Hide mobile nav on same-page/hash links
   */
  document.querySelectorAll('#navmenu a').forEach(navmenu => {
    navmenu.addEventListener('click', () => {
      if (document.querySelector('.mobile-nav-active')) {
        mobileNavToogle();
      }
    });

  });

  /**
   * Toggle mobile nav dropdowns
   */
  document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
    navmenu.addEventListener('click', function (e) {
      e.preventDefault();
      this.parentNode.classList.toggle('active');
      this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
      e.stopImmediatePropagation();
    });
  });

  /**
   * Preloader
   */
  /* const preloader = document.querySelector('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove();
    });
  } */

  /**
   * Scroll top button
   */
  let scrollTop = document.querySelector('.scroll-top');

  function toggleScrollTop() {
    if (scrollTop) {
      window.scrollY > 100 ? scrollTop.classList.add('active') : scrollTop.classList.remove('active');
    }
  }
  if (scrollTop) {
    scrollTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  window.addEventListener('load', toggleScrollTop);
  document.addEventListener('scroll', toggleScrollTop);

  /**
   * Animation on scroll function and init
   */
  function aosInit() {
    AOS.init({
      duration: 600,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }
  window.addEventListener('load', aosInit);

  /**
   * Initiate Pure Counter
   */
  new PureCounter();

  /**
   * Init swiper sliders
   */
  function initSwiper() {
    document.querySelectorAll(".init-swiper").forEach(function (swiperElement) {
      let config = JSON.parse(
        swiperElement.querySelector(".swiper-config").innerHTML.trim()
      );

      if (swiperElement.classList.contains("swiper-tab")) {
        initSwiperWithCustomPagination(swiperElement, config);
      } else {
        new Swiper(swiperElement, config);
      }
    });
  }

  window.addEventListener("load", initSwiper);

  /**
   * Init isotope layout and filters
   */
  document.querySelectorAll('.isotope-layout').forEach(function (isotopeItem) {
    let layout = isotopeItem.getAttribute('data-layout') ?? 'masonry';
    let filter = isotopeItem.getAttribute('data-default-filter') ?? '*';
    let sort = isotopeItem.getAttribute('data-sort') ?? 'original-order';

    let initIsotope;
    imagesLoaded(isotopeItem.querySelector('.isotope-container'), function () {
      initIsotope = new Isotope(isotopeItem.querySelector('.isotope-container'), {
        itemSelector: '.isotope-item',
        layoutMode: layout,
        filter: filter,
        sortBy: sort
      });
    });

    isotopeItem.querySelectorAll('.isotope-filters li').forEach(function (filters) {
      filters.addEventListener('click', function () {
        isotopeItem.querySelector('.isotope-filters .filter-active').classList.remove('filter-active');
        this.classList.add('filter-active');
        initIsotope.arrange({
          filter: this.getAttribute('data-filter')
        });
        if (typeof aosInit === 'function') {
          aosInit();
        }
      }, false);
    });

  });

  /**
   * Initiate glightbox
   */
  const glightbox = GLightbox({
    selector: '.glightbox'
  });

  /**
   * Frequently Asked Questions Toggle
   */
  document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header').forEach((faqItem) => {
    faqItem.addEventListener('click', () => {
      faqItem.parentNode.classList.toggle('faq-active');
    });
  });

})();


const loader = document.getElementById("loader");

const compressionQuality = 0.7

const compressedImages = {
  main: null,
  additional: [],
}

// Inicializar eventos de fotografía
function inicializarEventosFoto(path_fotografia = '', modulo = 'doctor') {

  // ----------------------------------------------------
  // MOSTRAR IMAGEN EXISTENTE (si viene desde backend)
  // ----------------------------------------------------
  if (path_fotografia && path_fotografia.trim() !== "") {

    const ruta = `./assets/img/${modulo}/${path_fotografia}`;

    // imagen con manejador para detectar si NO existe
    const imgHTML = `
            <div class="preview-item">
                <img id="fotoExistente" src="${ruta}" alt="Foto" 
                    style="max-width: 100%; max-height: 200px;">
                <div class="preview-info">
                    <strong>${path_fotografia}</strong><br>
                    (Imagen cargada previamente)
                </div>
                <div class="remove-image" title="Eliminar imagen">
                    <i class="fa fa-times"></i>
                </div>
            </div>
        `;

    $("#imagenPrincipalPreview").html(imgHTML);

    // Si la imagen NO existe → limpiar
    $("#fotoExistente").on("error", function () {
      $("#imagenPrincipalPreview").empty();
    });

    // Botón eliminar para imagen existente
    $(document).on("click", ".remove-image", () => {
      $("#imagenPrincipal").val("");
      compressedImages.main = null;
      $("#imagenPrincipalPreview").empty();
    });
  }

  // ----------------------------------------------------
  // EVENTO CAMBIO DE ARCHIVO (subir nueva imagen)
  // ----------------------------------------------------
  $("#imagenPrincipal")
    .off("change")
    .on("change", (e) => {
      const file = e.target.files[0];
      if (!file) return;

      if (!file.type.match("image.*")) {
        alert("Por favor seleccione una imagen válida");
        return;
      }

      $("#imagenPrincipalPreview").empty();
      $("#imagenPrincipalPreview").html(
        '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Procesando imagen...</div>'
      );

      const reader = new FileReader();
      reader.onload = (e) => {
        const originalSize = (file.size / 1024).toFixed(2);

        compressImage(file, compressionQuality)
          .then((compressedBlob) => {

            compressedImages.main = new File([compressedBlob], file.name, {
              type: "image/jpeg",
              lastModified: new Date().getTime(),
            });

            const compressedSize = (compressedBlob.size / 1024).toFixed(2);
            const savings = (100 - (compressedBlob.size / file.size) * 100).toFixed(2);

            $("#imagenPrincipalPreview").html(`
                            <div class="preview-item">
                                <img src="${URL.createObjectURL(compressedBlob)}" 
                                        alt="Vista previa" 
                                        style="max-width: 100%; max-height: 200px;">
                                <div class="preview-info">
                                    <strong>${file.name}</strong><br>
                                    Original: ${originalSize} KB | 
                                    Comprimido: ${compressedSize} KB | 
                                    Ahorro: ${savings}%
                                </div>
                                <div class="remove-image" title="Eliminar imagen">
                                    <i class="fa fa-times"></i>
                                </div>
                            </div>
                        `);

            $(document).on("click", ".remove-image", () => {
              $("#imagenPrincipal").val("");
              compressedImages.main = null;
              $("#imagenPrincipalPreview").empty();
            });
          })
          .catch((err) => {
            console.error("Error comprimiendo imagen:", err);
            $("#imagenPrincipalPreview").html('<div class="alert alert-danger">Error al procesar la imagen</div>');
          });
      };

      reader.readAsDataURL(file);
    });

  // ----------------------------------------------------
  // EVENTO CAPTURAR FOTO (CÁMARA)
  // ----------------------------------------------------
  $("#btnCapturar")
    .off("click")
    .on("click", () => {
      abrirCamaraWeb();
    });
}

// Función para comprimir imagen
function compressImage(image, quality) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader()

    reader.onload = (event) => {
      const img = new Image()
      img.src = event.target.result

      img.onload = () => {
        let width = img.width
        let height = img.height

        const maxDimension = 2600
        if (width > maxDimension || height > maxDimension) {
          if (width > height) {
            height = Math.round(height * (maxDimension / width))
            width = maxDimension
          } else {
            width = Math.round(width * (maxDimension / height))
            height = maxDimension
          }
        }

        const canvas = document.createElement("canvas")
        const ctx = canvas.getContext("2d")

        canvas.width = width
        canvas.height = height

        ctx.drawImage(img, 0, 0, width, height)

        canvas.toBlob(
          (blob) => {
            resolve(blob)
          },
          "image/jpeg",
          quality,
        )
      }

      img.onerror = (error) => {
        reject(error)
      }
    }

    reader.onerror = (error) => {
      reject(error)
    }

    reader.readAsDataURL(image)
  })
}

// Abrir cámara web
function abrirCamaraWeb() {
  const cameraHtml = `
    <div id="cameraContainer">
        <video id="videoCamera" width="100%" style="border: 1px solid #ccc; margin-bottom: 10px;"></video>
        <canvas id="canvasCamera" style="display: none;"></canvas>
    </div>
    `

  $.confirm({
    title: "Capturar Fotografía",
    content: cameraHtml,
    buttons: {
      capturar: {
        text: "Capturar Foto",
        btnClass: "btn-primary",
        action: () => {
          capturarFotoCamara()
        },
      },
      cancelar: {
        text: "Cancelar",
        btnClass: "btn-danger",
      },
    },
    onOpen: () => {
      iniciarCamara()
    },
  })
}

// Iniciar cámara
function iniciarCamara() {
  navigator.mediaDevices
    .getUserMedia({ video: { facingMode: "user" } })
    .then((stream) => {
      const video = document.getElementById("videoCamera")
      video.srcObject = stream
      video.play()
    })
    .catch((err) => {
      alert("No se pudo acceder a la cámara: " + err.message)
    })
}

// Capturar foto de cámara
function capturarFotoCamara() {
  const video = document.getElementById("videoCamera")
  const canvas = document.getElementById("canvasCamera")
  const ctx = canvas.getContext("2d")

  canvas.width = video.videoWidth
  canvas.height = video.videoHeight
  ctx.drawImage(video, 0, 0)

  canvas.toBlob(
    (blob) => {
      compressedImages.main = new File([blob], "foto_camara_" + Date.now() + ".jpg", {
        type: "image/jpeg",
        lastModified: new Date().getTime(),
      })

      const previewUrl = URL.createObjectURL(blob)
      const fotoHtml = `
        <div class="preview-item">
            <img src="${previewUrl}" alt="Foto capturada" style="max-width: 100%; max-height: 200px;">
            <div class="preview-info">Foto capturada desde cámara</div>
            <div class="remove-image" title="Eliminar imagen"><i class="fa fa-times"></i></div>
        </div>
        `

      $("#imagenPrincipalPreview").html(fotoHtml)

      // Detener cámara
      const stream = video.srcObject
      const tracks = stream.getTracks()
      tracks.forEach((track) => track.stop())

      $.confirm("close")
    },
    "image/jpeg",
    0.85,
  )
}


// Cargar tratamientos
function cargarTratamientos(tratamientosSeleccionados = []) {
  tratamientosSeleccionados = tratamientosSeleccionados.map(String);
  let html = '';
  $.ajax({
    url: "./backend/getTratamientos.php",
    type: "GET",
    beforeSend: () => {
      if (loader) loader.style.display = "flex"
    },
    success: (data) => {
      if (loader) loader.style.display = "none"
      data = JSON.parse(data);
      if (Array.isArray(data)) {
        html = '<div class="form-group">'
        data.forEach((tratamiento) => {
          const checked = tratamientosSeleccionados.includes(tratamiento.id_tratamiento) ? "checked" : "";
          html += `
                    <div class="form-check">
                        <input class="form-check-input chk-tratamiento" type="checkbox" 
                                value="${tratamiento.id_tratamiento}" ${checked}
                                id="trat_${tratamiento.id_tratamiento}">
                        <label class="form-check-label" for="trat_${tratamiento.id_tratamiento}">
                            ${tratamiento.nombre_tratamiento}
                        </label>
                    </div>
                    `;
        });
        html += "</div>"
        $("#tratamientosContainer").html(html)
      }
    },
  })
}

// Inicializar input file camera para dispositivos móviles
function inicializarInputFileCamera() {
  // Permite capturar foto directamente del dispositivo en móviles
  $("#imagenPrincipal").attr("capture", "environment")
}

function enviarWhatsap() {
  var telefono = "+59177560399";
  var mensaje = "Hola OdontoMagic, me gustaría agendar una cita.";
  var url = "https://wa.me/" + telefono + "?text=" + encodeURIComponent(mensaje);
  window.open(url, "_blank");
}