<!DOCTYPE html>
<?php
session_start();

require_once './assets/vendor/autoload.php';
$loader = new Twig_Loader_Filesystem('./views');
$twig = new Twig_Environment($loader);

/* if (!$_SESSION['usuario']) {
  header("Location: index.php");
  exit();
}
 */
?>
<html lang="es">

<head>
  <title>Doctors - OdontoMagic</title>
  <?php
  echo $twig->render('linkStyle.twig');
  ?>
</head>

<body class="doctors-page">

  <?php
  $_SESSION['page'] = 'doctors';
  if (!$_SESSION['usuario']) {
    echo $twig->render('menuVisita.twig', array('datSesion' => $_SESSION));
  } else {
    echo $twig->render('menuLogin.twig', array('datSesion' => $_SESSION));
  }
  ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="#">Categoria</a></li>
            <li class="breadcrumb-item active current">Doctors</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper">
        <h1>Nuestros Doctores</h1>
        <p>Conoce al equipo de profesionales altamente calificados dedicados a cuidar de tu salud bucal.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Doctors Section -->
    <section id="doctors" class="doctors section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center align-items-center">

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/1.jpg" alt="Yaquelin Brigida Geronimo Chambi" class="img-fluid">

                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="#" onclick="verEspecialidad(1)" class="social-link"><i
                        class="bi bi-activity"></i>&nbsp;&nbsp;&nbsp;Ver especialidades</a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dra. Yaquelin B. Geronimo Chambi</h4>
                <span class="doctor-specialty">Cirujano Dentista - Odontopediatría</span>
                <p class="doctor-bio">Especializada en Odontopediatría. La escucha activa y la paciencia son mis
                  herramientas, buscando resultados de excelencia con un trato humano y personalizado.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">7+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="verEspecialidad(1)" class="btn-appointment2">Ver Especialidades</a><br>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/3.jpg" alt="Jorge Andres Sahonero Daza" class="img-fluid">

                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="#" onclick="verEspecialidad(3)" class="social-link"><i
                        class="bi bi-activity"></i>&nbsp;&nbsp;&nbsp;Ver especialidades</a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dr. Jorge Andres Sahonero Daza</h4>
                <span class="doctor-specialty">Cirujano Dentista - Rehabilitación Oral y Estética</span>
                <p class="doctor-bio">Odontólogo rehabilitador especializado en restauración integral y planificación de
                  tratamientos multidisciplinarios con resultados duraderos.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">7+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="verEspecialidad(3)" class="btn-appointment2">Ver Especialidades</a><br>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="assets/img/health/4.jpg" alt="Angela Ivana Laura Aranda" class="img-fluid">

                <div class="doctor-overlay">
                  <div class="doctor-social">
                    <a href="#" onclick="verEspecialidad(4)" class="social-link"><i
                        class="bi bi-activity"></i>&nbsp;&nbsp;&nbsp;Ver especialidades</a>
                  </div>
                </div>
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dra. Angela Ivana Laura Aranda</h4>
                <span class="doctor-specialty">Cirujano Dentista - Odontología General Integral</span>
                <p class="doctor-bio">Comprometida con la salud integral, combino precisión técnica y alta calidad con
                  un trato profundamente humano, creando un ambiente cálido y seguro.</p>
                <div class="doctor-experience">
                  <span class="experience-badge">3+ Años de Experiencia</span>
                </div>
                <a href="#" onclick="verEspecialidad(4)" class="btn-appointment2">Ver Especialidades</a><br>
                <a href="#" onclick="enviarWhatsap()" class="btn-appointment">Reservar Cita</a>
              </div>
            </div>
          </div><!-- End Doctor Card -->




        </div>

      </div>

    </section><!-- /Doctors Section -->

  </main>

  <?php
  echo $twig->render('footer.twig');
  ?>

  <?php
  echo $twig->render('linkScript.twig');
  ?>

</body>


<!-- Doctor Details Modal -->
<div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
      <div class="row g-0">
        <!-- Left Side: Image -->
        <div class="col-lg-5 p-0 position-relative" style="background-color: #000;">
          <button type="button"
            class="btn-close position-absolute top-0 end-0 m-3 p-2 bg-white rounded-circle opacity-100 d-lg-none"
            data-bs-dismiss="modal" style="z-index: 10;"></button>
          <img id="modalDoctorImage" src="" alt="Doctor" class="w-100 h-100"
            style="object-fit: cover; min-height: 400px; opacity: 0.8;">
        </div>
        <!-- Right Side: Content -->
        <div class="col-lg-7">
          <div class="p-4 p-lg-5 position-relative h-100 d-flex flex-column">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-4 d-none d-lg-block"
              data-bs-dismiss="modal" aria-label="Close"></button>

            <h2 id="modalDoctorName" class="fw-bold mb-1" style="color: #2c3e50;"></h2>
            <p id="modalDoctorSpecialty" class="text-primary fw-medium mb-4" style="font-size: 1.1rem;"></p>

            <div class="overflow-auto pe-2" style="max-height: 60vh;">
              <!-- Tratamientos -->
              <div class="mb-4">
                <h5 class="fw-bold mb-3" style="color: #5f6368;"><i
                    class="bi bi-activity me-2 text-primary"></i>Tratamientos Especializados</h5>
                <div id="modalTreatments" class="list-group list-group-flush rounded-3">
                  <!-- Items injected by JS -->
                </div>
              </div>

              <!-- Horarios -->
              <div class="mb-4">
                <h5 class="fw-bold mb-3" style="color: #5f6368;"><i
                    class="bi bi-calendar-event me-2 text-info"></i>Horarios de Atención</h5>
                <div id="modalSchedule" class="d-flex flex-column gap-2">
                  <!-- Items injected by JS -->
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function verEspecialidad(id) {
    const modalEl = document.getElementById('doctorModal');
    const modal = new bootstrap.Modal(modalEl);

    // Clear previous data
    document.getElementById('modalDoctorName').textContent = 'Cargando...';
    document.getElementById('modalDoctorSpecialty').textContent = '';
    document.getElementById('modalTreatments').innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"></div></div>';
    document.getElementById('modalSchedule').innerHTML = '';
    document.getElementById('modalDoctorImage').src = 'assets/img/health/' + id + '.jpg';

    // Show modal immediately
    modal.show();

    fetch(`./backend/getDoctorDetails.php?id=${id}`)
      .then(response => response.json())
      .then(data => {
        if (data.success && data.doctor) {
          const doc = data.doctor;
          const fullName = `${doc.nombre} ${doc.paterno} ${doc.materno || ''}`.trim();
          const title = (doc.genero === 'F') ? 'Dra.' : 'Dr.'; // Simple inference, can be adjusted

          document.getElementById('modalDoctorName').textContent = `${title} ${fullName}`;

          // Fallback specialty map if not in DB
          const specialties = {
            1: "Cirujano Dentista - Odontopediatría",
            2: "Cirujano Dentista - Rehabilitación Oral y Estética",
            3: "Cirujano Dentista - Odontología General Integral"
          };
          document.getElementById('modalDoctorSpecialty').textContent = doc.especialidad || "Odontología";

          document.getElementById('modalDoctorImage').src = `assets/img/health/${doc.id_medico}.jpg`;

          // Treatments
          let treatmentsHtml = '';
          if (data.treatments && data.treatments.length > 0) {
            treatmentsHtml = data.treatments.map(t => `
                            <div class="list-group-item border-0 bg-light mb-2 rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark">${t.nombre_tratamiento}</strong>
                                    <!-- <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Bs. ${t.costo || 'Consultar'}</span> -->
                                </div>
                                <small class="text-muted d-block">${t.descripcion || 'Sin descripción disponible.'}</small>
                            </div>
                        `).join('');
          } else {
            treatmentsHtml = '<p class="text-muted">No hay tratamientos registrados.</p>';
          }
          document.getElementById('modalTreatments').innerHTML = treatmentsHtml;

          // Schedule
          let scheduleHtml = '';
          if (data.schedule && data.schedule.length > 0) {
            scheduleHtml = data.schedule.map(s => {
              // Limpiar y separar las horas (manejo de strings tipo "{08:00,14:00}" o "08:00,14:00")
              const cleanTime = (t) => t ? t.replace(/[{}"\\]/g, '').split(',') : [];

              const inicios = cleanTime(s.hora_inicio_atencion);
              const fines = cleanTime(s.hora_maxima_atencion);

              let horariosTexto = '';

              // Combinar inicio - fin
              if (inicios.length > 0 && fines.length > 0) {
                const periodos = [];
                const minLen = Math.min(inicios.length, fines.length);
                for (let i = 0; i < minLen; i++) {
                  periodos.push(`${inicios[i].trim().slice(0, 5)} - ${fines[i].trim().slice(0, 5)}`);
                }
                horariosTexto = periodos.join(', ');
              } else {
                horariosTexto = 'Consultar';
              }

              return `
                        <div class="d-flex justify-content-between align-items-center bg-white border rounded-3 p-3">
                            <span class="fw-bold text-dark">${s.dia}</span>
                            <div class="badge bg-light text-dark border px-3 py-2">
                                <i class="bi bi-clock me-2"></i>${horariosTexto}
                            </div>
                        </div>
                        `;
            }).join('');
          } else {
            scheduleHtml = '<p class="text-muted">No hay horarios registrados.</p>';
          }
          document.getElementById('modalSchedule').innerHTML = scheduleHtml;

        } else {
          document.getElementById('modalDoctorName').textContent = 'Error';
          document.getElementById('modalTreatments').innerHTML = '<p class="text-danger">No se pudo cargar la información.</p>';
        }
      })
      .catch(error => {
        console.error('Error:', error);
        document.getElementById('modalTreatments').innerHTML = '<p class="text-danger">Error de conexión.</p>';
      });
  }
</script>

</html>