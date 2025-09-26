<?php
// dashboard.php

// Incluir nuestro guardia de autenticación
require_once 'auth_check.php';

// Si el script llega hasta aquí, significa que el usuario tiene una sesión válida.
?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <!-- Metadatos --><!--Son palabras que ayudan a que sitio se posicione en primeros lugares cuando lo hacemos publico-->
    <meta charset="utf-8">
    <meta name="description" content="Pagina Web de ayuda a perros de la calle">
    <meta name="keywords" content="Ayuda, adopcion, rehabilitacion, donación">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Titulo -->
    <title>PuppyFeliz | Ayuda a perros de la calle</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="imagenes/icono.png">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <!-- Iconos de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!-- CSS -->
    <link href="style.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500&family=Rubik+Dirt&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Spray+Paint&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik+Bubbles&display=swap" rel="stylesheet">


  </head>
  <body>
  
<!-- Barra de navegacion -->
    <nav class="navbar navbar-expand-md navbar-light">
      <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-toggler" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-toggler">
          <a class="navbar-brand" href="#">
            <img src="imagenes/icono.png" width="50" alt="Logo de la página web">
          </a>
          <ul class="navbar-nav d-flex justify-content-center align-items-center">
           <li class="nav-item">
                <form action="logout.php" method="POST" class="d-flex">
                  <button type="submit" class="nav-link active btn btn-link">Cerrar Sesión</button>
                </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>


    <!-- Seccion Hero -->
    <section class="hero align-items-stretch">
      <div href="#" class="logotipo" id="logotipo">
        <h1 class="texto-animado" id="logo">Panel de administrador</h1>
        <p class="subtitulo">Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?>!</p>
      </div>
  
    <script src="./main.js"></script>
      
    </section>


<!-- SEECION DE ANIMALES DEL REFUGIO -->
    <main class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestión de Animales</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearAnimal">
            <i class="bi bi-plus-circle"></i> Registrar Nuevo Animal
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
        <tbody id="tabla-animales-body">
    <?php
        require_once 'Database.php';
        require_once 'Mascota.php';
        $db = Database::getInstance()->getConnection();
        $mascota_manager = new Mascota($db);
        $animales = $mascota_manager->obtenerParaAdminDashboard();

        foreach ($animales as $animal) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($animal['id_mascota']) . "</td>";
            echo "<td>" . htmlspecialchars($animal['nombre']) . "</td>";
            echo "<td>" . htmlspecialchars($animal['especie']) . "</td>";
            echo "<td><span class='badge bg-info'>" . htmlspecialchars($animal['estado']) . "</span></td>";
            echo "<td>
                    <button 
                        class='btn btn-warning btn-sm' 
                        onclick='editarAnimal(this)' 
                        data-animal='" . htmlspecialchars(json_encode($animal), ENT_QUOTES, 'UTF-8') . "'>
                        Editar
                    </button>
                    <button class='btn btn-danger btn-sm' onclick='eliminarAnimal(" . $animal['id_mascota'] . ")'>Eliminar</button>
                  </td>";
            echo "</tr>";
        }
    ?>
</tbody>
        </table>
    </div>
</main>





<!-- SECCION DE SOLICITUDES DE ADOPCION DE ANIMALES  -->
<main class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestión de Solicitudes de Adopción</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Adoptante</th>
                    <th>Mascota Solicitada</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tabla-solicitudes-body">
                <?php
                    // Reutilizamos la clase SolicitudAdopcion que ya debemos tener
                    require_once 'SolicitudAdopcion.php';
                    $solicitud_manager = new SolicitudAdopcion($db); // $db ya fue inicializado arriba
                    $solicitudes = $solicitud_manager->obtenerTodasConDetalles();

                    if (empty($solicitudes)):
                ?>
                    <tr>
                        <td colspan="6" class="text-center">No hay solicitudes de adopción por el momento.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($solicitudes as $solicitud): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($solicitud['id_solicitud']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($solicitud['nombre_usuario']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($solicitud['correo_usuario']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($solicitud['nombre_mascota']); ?></td>
                            <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($solicitud['fecha_solicitud']))); ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($solicitud['estado_solicitud']); ?></span>
                            </td>
                            <td style="min-width: 250px;">
                                <div class="input-group">
                                    <select class="form-select form-select-sm" id="estado-solicitud-<?php echo $solicitud['id_solicitud']; ?>">
                                        <option value="Pendiente" <?php echo $solicitud['estado_solicitud'] == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                        <option value="En Entrevista" <?php echo $solicitud['estado_solicitud'] == 'En Entrevista' ? 'selected' : ''; ?>>En Entrevista</option>
                                        <option value="Aprobada" <?php echo $solicitud['estado_solicitud'] == 'Aprobada' ? 'selected' : ''; ?>>Aprobada</option>
                                        <option value="Rechazada" <?php echo $solicitud['estado_solicitud'] == 'Rechazada' ? 'selected' : ''; ?>>Rechazada</option>
                                        <option value="Cancelada" <?php echo $solicitud['estado_solicitud'] == 'Cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                                    </select>
                                    <button class="btn btn-success btn-sm" onclick="actualizarEstadoSolicitud(this)" data-id-solicitud="<?php echo $solicitud['id_solicitud']; ?>">
                                        Guardar
                                    </button>
                                </div>
                                <button type="button" class="btn btn-info btn-sm mt-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalVerMotivacion"
                                        data-motivacion="<?php echo htmlspecialchars($solicitud['motivacion'], ENT_QUOTES); ?>"
                                        data-nombre-usuario="<?php echo htmlspecialchars($solicitud['nombre_usuario'], ENT_QUOTES); ?>"
                                        data-nombre-mascota="<?php echo htmlspecialchars($solicitud['nombre_mascota'], ENT_QUOTES); ?>">
                                    Ver Motivo
                                </button>
                                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="eliminarSolicitud(<?php echo $solicitud['id_solicitud']; ?>)">
                                        <i class="bi bi-trash"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>





<!-- SECCION DE MENSAJES  -->
<main class="container mt-5">
  
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Bandeja de Entrada de Mensajes</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>De</th>
                    <th>Asunto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    require_once 'MensajeContacto.php';
                    $mensaje_manager = new MensajeContacto($db); // $db ya está disponible de las secciones anteriores
                    $mensajes = $mensaje_manager->obtenerTodos();

                    if (empty($mensajes)):
                ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay mensajes en la bandeja de entrada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mensajes as $mensaje): ?>
                        <tr class="<?php echo !$mensaje['leido'] ? 'table-primary' : ''; ?>">
                            <td>
                                <?php echo htmlspecialchars($mensaje['nombre']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($mensaje['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($mensaje['asunto']); ?></td>
                            <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($mensaje['fecha_envio']))); ?></td>
                            <td>
                                <?php if (!$mensaje['leido']): ?>
                                    <span class="badge bg-success">Nuevo</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Leído</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalVerMensaje"
                                        data-nombre="<?php echo htmlspecialchars($mensaje['nombre'], ENT_QUOTES); ?>"
                                        data-email="<?php echo htmlspecialchars($mensaje['email'], ENT_QUOTES); ?>"
                                        data-asunto="<?php echo htmlspecialchars($mensaje['asunto'], ENT_QUOTES); ?>"
                                        data-mensaje="<?php echo htmlspecialchars($mensaje['mensaje'], ENT_QUOTES); ?>">
                                    <i class="bi bi-eye"></i> Ver Mensaje
                                </button>

                                <?php if (!$mensaje['leido']): ?>
                                    <button class="btn btn-secondary btn-sm" 
                                            onclick="marcarMensajeLeido(this)"
                                            data-id-mensaje="<?php echo $mensaje['id_mensaje']; ?>">
                                        <i class="bi bi-check-lg"></i> Marcar como Leído
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- VENTANA FLOTANTE DE MENSAJES  -->
<div class="modal fade" id="modalVerMensaje" tabindex="-1" aria-labelledby="modalVerMensajeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalVerMensajeLabel">Mensaje de: <span id="modal-mensaje-remitente"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Correo:</strong> <span id="modal-mensaje-email"></span></p>
        <p><strong>Asunto:</strong> <span id="modal-mensaje-asunto"></span></p>
        <hr>
        <p id="modal-mensaje-cuerpo"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<!-- VENTANA FLOTANTE PARA EDITAR ANIMALES -->
<div class="modal fade" id="modalCrearAnimal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Registrar Nuevo Animal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="form-animal" enctype="multipart/form-data">
    <input type="hidden" name="action" id="form-action" value="crear">
    <input type="hidden" name="id_mascota" id="form-id-mascota" value="">
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="raza" class="form-label">Raza</label>
            <input type="text" class="form-control" id="raza" name="raza">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="especie" class="form-label">Especie</label>
            <select class="form-select" id="especie" name="especie" required>
                <option value="" disabled selected>Selecciona una especie</option>
                <option value="Perro">Perro</option>
                <option value="Gato">Gato</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="edad" class="form-label">Edad (años)</label>
            <input type="number" class="form-control" id="edad" name="edad" min="0" placeholder="Ej: 3">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tamaño" class="form-label">Tamaño</label>
            <select class="form-select" id="tamaño" name="tamaño" required>
                <option value="Miniatura">Miniatura</option>
                <option value="Pequeño">Pequeño</option>
                <option value="Mediano" selected>Mediano</option>
                <option value="Grande">Grande</option>
                <option value="Gigante">Gigante</option>
            </select>
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="genero" class="form-label">Género</label>
            <select class="form-select" id="genero" name="genero" required>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
                <option value="Desconocido" selected>Desconocido</option>
            </select>
        </div>
    </div>
    
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Carácter, historia, necesidades especiales, etc."></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
            <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="foto" class="form-label">Fotografía Principal</label>
            <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
        </div>
    </div>
     
    <div class="mb-3" id="campo-estado" style="display:none;">
        <label for="estado" class="form-label">Estado de la Adopción</label>
        <select class="form-select" id="estado" name="estado">
            <option value="Disponible">Disponible</option>
            <option value="Adoptado">Adoptado</option>
            <option value="En Proceso">En Proceso</option>
            <option value="Reservado">Reservado</option>
            <option value="No Disponible">No Disponible</option>
        </select>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    </div>
</form>
      </div>
    </div>
  </div>
</div>



<!-- VENTANA FLOTANTE PARA VER MOTIVO DE ADOPCION -->
<div class="modal fade" id="modalVerMotivacion" tabindex="-1" aria-labelledby="modalVerMotivacionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalVerMotivacionLabel">Motivación para Adoptar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="lead" id="modal-motivacion-cuerpo"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div><br><br><br><br><br>
    

    <footer class="seccion-oscura d-flex flex-column align-items-center justify-content-center"> 
      <img class="footer-logo" src="imagenes/icono - copia.png" alt="Logo del portafolio">
      <div class="derechos-de-autor">PuppyFeliz (2025) &#169;</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>

        <script src="https://unpkg.com/typewriter-effect@latest/dist/core.js"></script>
        <script src="main.js"></script>



<script>
    const formAnimal = document.getElementById('form-animal');
    const modal = new bootstrap.Modal(document.getElementById('modalCrearAnimal'));
    const modalLabel = document.getElementById('modalLabel');
    const actionInput = document.getElementById('form-action');
    const idInput = document.getElementById('form-id-mascota');
    const campoEstado = document.getElementById('campo-estado');

    // Manejar el envío del formulario (Crear y Actualizar)
    formAnimal.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('crud_animales.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                modal.hide();
                location.reload(); // Recargamos la página para ver los cambios
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    });

   // Función para abrir el modal en modo EDICIÓN (CORREGIDA)
function editarAnimal(button) {
    // 1. Obtener el string JSON desde el atributo data-animal
    const animalJSON = button.getAttribute('data-animal');
    // 2. Convertir el string de vuelta a un objeto JavaScript
    const animal = JSON.parse(animalJSON);

    // 3. Llenar el formulario (con las correcciones)
    modalLabel.textContent = 'Editar Información de ' + animal.nombre;
    actionInput.value = 'actualizar';
    idInput.value = animal.id_mascota;

    // Llenar los campos asegurando que los valores NULL se muestren como vacíos
    document.getElementById('nombre').value = animal.nombre || '';
    document.getElementById('raza').value = animal.raza || '';
    document.getElementById('especie').value = animal.especie || '';
    document.getElementById('edad').value = animal.edad || '';
    document.getElementById('tamaño').value = animal.tamaño || '';
    document.getElementById('genero').value = animal.genero || '';
    document.getElementById('descripcion').value = animal.descripcion || '';
    
    // CORRECCIÓN IMPORTANTE: el ID del campo es 'fecha_ingreso', pero el dato viene de 'fecha_ingreso_refugio'
    document.getElementById('fecha_ingreso').value = animal.fecha_ingreso_refugio || '';
    
    document.getElementById('estado').value = animal.estado || '';
    campoEstado.style.display = 'block';
    
    modal.show();
}

    // Función para ELIMINAR un animal
    function eliminarAnimal(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.')) {
            const formData = new FormData();
            formData.append('action', 'eliminar');
            formData.append('id_mascota', id);

            fetch('crud_animales.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
    }

    // Limpiar el modal cuando se cierra para prepararlo para la próxima vez
    document.getElementById('modalCrearAnimal').addEventListener('hidden.bs.modal', function () {
        formAnimal.reset();
        modalLabel.textContent = 'Registrar Nuevo Animal';
        actionInput.value = 'crear';
        idInput.value = '';
        campoEstado.style.display = 'none';
    });




    // FUNCIONES PARA GESTION DE SOLICITUDES
    function actualizarEstadoSolicitud(button) {
    const idSolicitud = button.getAttribute('data-id-solicitud');
    const select = document.getElementById('estado-solicitud-' + idSolicitud);
    const nuevoEstado = select.value;

    if (!idSolicitud || !nuevoEstado) {
        alert('Error: No se pudo obtener la información necesaria.');
        return;
    }

    const formData = new FormData();
    formData.append('action', 'actualizar_estado');
    formData.append('id_solicitud', idSolicitud);
    formData.append('nuevo_estado', nuevoEstado);

    fetch('gestionar_solicitud.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            location.reload(); // Recargamos para ver el badge del estado actualizado
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error en la petición fetch:', error));
}



 // NUEVA FUNCIÓN PARA ELIMINAR SOLICITUDES
    function eliminarSolicitud(idSolicitud) {
        if (!confirm('¿Estás seguro de que deseas eliminar esta solicitud? Esta acción no se puede deshacer.')) {
            return;
        }

        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('id_solicitud', idSolicitud);

        fetch('gestionar_solicitud.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                location.reload(); // Recargamos para ver los cambios en la tabla
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error en la petición fetch:', error);
            alert('Ocurrió un error de conexión. Revisa la consola para más detalles.');
        });
    }

    

const modalVerMotivacion = document.getElementById('modalVerMotivacion');

if (modalVerMotivacion) { // Buena práctica: asegurar que el elemento exista
    modalVerMotivacion.addEventListener('show.bs.modal', function (event) {
        // Identifica el botón que activó el modal
        const button = event.relatedTarget;

        // Extrae la información de los atributos data-*
        const motivacion = button.getAttribute('data-motivacion');
        const nombreUsuario = button.getAttribute('data-nombre-usuario');
        const nombreMascota = button.getAttribute('data-nombre-mascota');
        
        // Encuentra los elementos dentro del modal
        const modalTitulo = modalVerMotivacion.querySelector('.modal-title');
        const modalCuerpo = modalVerMotivacion.querySelector('#modal-motivacion-cuerpo');

        // Actualiza el contenido del modal
        modalTitulo.textContent = `Motivación de ${nombreUsuario} para adoptar a ${nombreMascota}`;
        modalCuerpo.textContent = motivacion;
    });
}



// FUNCIONES PARA GESTIONAR LAS DUDAS DE LOS USUARIOS 
const modalVerMensaje = document.getElementById('modalVerMensaje');

modalVerMensaje.addEventListener('show.bs.modal', function (event) {
    // 1. Identifica el botón que activó el modal
    const button = event.relatedTarget;

    // 2. Extrae la información de los atributos data-* del botón
    const nombre = button.getAttribute('data-nombre');
    const email = button.getAttribute('data-email');
    const asunto = button.getAttribute('data-asunto');
    const mensaje = button.getAttribute('data-mensaje');

    // 3. Encuentra los elementos dentro del modal por su ID
    const modalRemitente = modalVerMensaje.querySelector('#modal-mensaje-remitente');
    const modalEmail = modalVerMensaje.querySelector('#modal-mensaje-email');
    const modalAsunto = modalVerMensaje.querySelector('#modal-mensaje-asunto');
    const modalCuerpo = modalVerMensaje.querySelector('#modal-mensaje-cuerpo');

    // 4. Actualiza el contenido del modal con la información extraída
    modalRemitente.textContent = nombre;
    modalEmail.textContent = email;
    modalAsunto.textContent = asunto || 'N/A'; // Muestra 'N/A' si no hay asunto
    modalCuerpo.textContent = mensaje;
});

function marcarMensajeLeido(button) {
    const idMensaje = button.getAttribute('data-id-mensaje');

    if (!confirm('¿Marcar este mensaje como leído?')) {
        return;
    }

    const formData = new FormData();
    formData.append('action', 'marcar_leido');
    formData.append('id_mensaje', idMensaje);

    fetch('gestionar_mensaje.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert(data.message);
            location.reload(); // Recargamos la página para actualizar la tabla
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error en la petición fetch:', error));
}

</script>

  </body>
  

