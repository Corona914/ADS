<?php
// dashboard.php

// 1. Lógica de Backend al principio (MVC básico)
require_once 'auth_check.php';
require_once 'Database.php';
require_once 'Mascota.php';
require_once 'SolicitudAdopcion.php';
require_once 'MensajeContacto.php';

// Inicializar conexión
$db = Database::getInstance()->getConnection();

// Obtener datos para las vistas
$mascota_manager = new Mascota($db);
$animales = $mascota_manager->obtenerParaAdminDashboard();

$solicitud_manager = new SolicitudAdopcion($db);
$solicitudes = $solicitud_manager->obtenerTodasConDetalles();

$mensaje_manager = new MensajeContacto($db);
$mensajes = $mensaje_manager->obtenerTodos();

// Contadores para el resumen
$total_animales = count($animales);
$total_solicitudes = count($solicitudes);
$total_mensajes = count($mensajes);
$mensajes_nuevos = 0;
foreach($mensajes as $m) { if(!$m['leido']) $mensajes_nuevos++; }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin | PuppyFeliz</title>
    <link rel="icon" type="image/x-icon" href="imagenes/icono.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&family=Lobster&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-principal: #ff8c00; /* Naranja PuppyFeliz */
            --color-secundario: #fff8f0;
            --color-dark: #2c2c2c;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background-color: #f4f6f9;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Lobster', cursive;
        }

        /* Navbar estilo Admin */
        .navbar-admin {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            color: var(--color-principal) !important;
            font-size: 1.5rem;
        }

        /* Tarjetas de Resumen (Stats) */
        .card-stat {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-5px);
        }
        .icon-stat {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        .bg-orange { background-color: var(--color-principal); color: white; }
        .bg-purple { background-color: #6f42c1; color: white; }
        .bg-teal { background-color: #20c997; color: white; }

        /* Pestañas */
        .nav-tabs .nav-link {
            color: var(--color-dark);
            font-weight: 600;
            border: none;
            padding: 12px 20px;
        }
        .nav-tabs .nav-link.active {
            color: var(--color-principal);
            border-bottom: 3px solid var(--color-principal);
            background: transparent;
        }
        .tab-content {
            background: white;
            padding: 20px;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        /* Tablas */
        .table thead {
            background-color: var(--color-dark);
            color: white;
        }
        .badge-status {
            font-size: 0.85em;
            padding: 6px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin sticky-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="imagenes/icono.png" width="35" height="35" class="me-2" alt="Logo">
            Panel de Administrador
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <span class="text-muted">Hola, <strong><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></strong></span>
                </li>
                <li class="nav-item">
                    <form action="logout.php" method="POST" class="m-0">
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </button>
                    </form>
                </li>
            </ul>
        </div>
      </div>
    </nav>

    <div class="container py-5">
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-stat bg-orange p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Animales Registrados</h6>
                            <h2 class="fw-bold mb-0"><?php echo $total_animales; ?></h2>
                        </div>
                        <i class="bi bi-paw icon-stat"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat bg-purple p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Solicitudes Totales</h6>
                            <h2 class="fw-bold mb-0"><?php echo $total_solicitudes; ?></h2>
                        </div>
                        <i class="bi bi-file-earmark-person icon-stat"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat bg-teal p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Mensajes Nuevos</h6>
                            <h2 class="fw-bold mb-0"><?php echo $mensajes_nuevos; ?></h2>
                        </div>
                        <i class="bi bi-envelope icon-stat"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <ul class="nav nav-tabs" id="adminTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="animales-tab" data-bs-toggle="tab" data-bs-target="#animales" type="button" role="tab"><i class="bi bi-grid me-2"></i>Gestión de Animales</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="solicitudes-tab" data-bs-toggle="tab" data-bs-target="#solicitudes" type="button" role="tab"><i class="bi bi-ui-checks me-2"></i>Adopciones</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mensajes-tab" data-bs-toggle="tab" data-bs-target="#mensajes" type="button" role="tab"><i class="bi bi-chat-dots me-2"></i>Mensajes</button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-0">
                <div class="tab-content" id="adminTabsContent">
                    
                    <div class="tab-pane fade show active p-4" id="animales" role="tabpanel">
                        <div class="d-flex justify-content-end mb-3">
                            <button type="button" class="btn btn-warning text-white rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalCrearAnimal">
                                <i class="bi bi-plus-lg"></i> Nuevo Registro
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light rounded">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Especie</th>
                                        <th>Estado</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($animales as $animal): ?>
                                    <tr>
                                        <td>#<?php echo $animal['id_mascota']; ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($animal['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($animal['especie']); ?></td>
                                        <td>
                                            <?php 
                                                $clase = 'bg-secondary';
                                                if($animal['estado'] == 'Disponible') $clase = 'bg-success';
                                                if($animal['estado'] == 'Adoptado') $clase = 'bg-primary';
                                            ?>
                                            <span class="badge badge-status <?php echo $clase; ?>"><?php echo htmlspecialchars($animal['estado']); ?></span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary me-1" onclick='editarAnimal(this)' data-animal='<?php echo htmlspecialchars(json_encode($animal), ENT_QUOTES, 'UTF-8'); ?>'>
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarAnimal(<?php echo $animal['id_mascota']; ?>)">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade p-4" id="solicitudes" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Folio</th>
                                        <th>Solicitante</th>
                                        <th>Mascota</th>
                                        <th>Estado Actual</th>
                                        <th>Gestión</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($solicitudes)): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted">No hay solicitudes pendientes.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($solicitudes as $solicitud): ?>
                                    <tr>
                                        <td><?php echo $solicitud['id_solicitud']; ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($solicitud['nombre_usuario']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($solicitud['correo_usuario']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($solicitud['nombre_mascota']); ?></td>
                                        <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($solicitud['estado_solicitud']); ?></span></td>
                                        <td>
                                            <div class="input-group input-group-sm" style="max-width: 200px;">
                                                <select class="form-select" id="estado-solicitud-<?php echo $solicitud['id_solicitud']; ?>">
                                                    <option value="Pendiente" <?php echo $solicitud['estado_solicitud'] == 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                                    <option value="Aprobada" <?php echo $solicitud['estado_solicitud'] == 'Aprobada' ? 'selected' : ''; ?>>Aprobada</option>
                                                    <option value="Rechazada" <?php echo $solicitud['estado_solicitud'] == 'Rechazada' ? 'selected' : ''; ?>>Rechazada</option>
                                                </select>
                                                <button class="btn btn-success" onclick="actualizarEstadoSolicitud(this)" data-id-solicitud="<?php echo $solicitud['id_solicitud']; ?>"><i class="bi bi-check"></i></button>
                                            </div>
                                            <div class="mt-1">
                                                <small><a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalVerMotivacion" data-motivacion="<?php echo htmlspecialchars($solicitud['motivacion'], ENT_QUOTES); ?>" data-nombre-usuario="<?php echo htmlspecialchars($solicitud['nombre_usuario'], ENT_QUOTES); ?>" data-nombre-mascota="<?php echo htmlspecialchars($solicitud['nombre_mascota'], ENT_QUOTES); ?>">Ver motivo</a></small>
                                                <span class="mx-1">|</span>
                                                <small><a href="#" class="text-danger text-decoration-none" onclick="eliminarSolicitud(<?php echo $solicitud['id_solicitud']; ?>)">Eliminar</a></small>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade p-4" id="mensajes" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Remitente</th>
                                        <th>Asunto</th>
                                        <th>Fecha</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($mensajes)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Bandeja de entrada vacía.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($mensajes as $mensaje): ?>
                                    <tr class="<?php echo !$mensaje['leido'] ? 'fw-bold bg-light' : ''; ?>">
                                        <td>
                                            <?php echo htmlspecialchars($mensaje['nombre']); ?>
                                            <?php if(!$mensaje['leido']): ?><span class="badge bg-warning text-dark ms-2">Nuevo</span><?php endif; ?>
                                            <br><small class="fw-normal text-muted"><?php echo htmlspecialchars($mensaje['email']); ?></small>
                                        </td>
                                        <td><?php echo htmlspecialchars($mensaje['asunto']); ?></td>
                                        <td><?php echo date('d M', strtotime($mensaje['fecha_envio'])); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalVerMensaje" 
                                                data-nombre="<?php echo htmlspecialchars($mensaje['nombre'], ENT_QUOTES); ?>"
                                                data-email="<?php echo htmlspecialchars($mensaje['email'], ENT_QUOTES); ?>"
                                                data-asunto="<?php echo htmlspecialchars($mensaje['asunto'], ENT_QUOTES); ?>"
                                                data-mensaje="<?php echo htmlspecialchars($mensaje['mensaje'], ENT_QUOTES); ?>">
                                                Leer
                                            </button>
                                            <?php if (!$mensaje['leido']): ?>
                                                <button class="btn btn-sm btn-outline-secondary" onclick="marcarMensajeLeido(this)" data-id-mensaje="<?php echo $mensaje['id_mensaje']; ?>"><i class="bi bi-check-all"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div> </div>
        </div>
    </div>

    <div class="modal fade" id="modalVerMensaje" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Mensaje de Contacto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 id="modal-mensaje-remitente" class="fw-bold text-primary"></h6>
                    <p class="text-muted small mb-3"><span id="modal-mensaje-email"></span> | <span id="modal-mensaje-asunto"></span></p>
                    <div class="p-3 bg-light rounded" id="modal-mensaje-cuerpo"></div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalVerMotivacion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title font-lobster">Motivo de Adopción</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body fst-italic text-center p-4">
                    <i class="bi bi-quote fs-1 text-muted opacity-25"></i>
                    <p id="modal-motivacion-cuerpo" class="lead mb-0"></p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalCrearAnimal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header bg-warning text-white">
            <h5 class="modal-title fw-bold" id="modalLabel">Gestión de Mascota</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="form-animal" enctype="multipart/form-data">
                <input type="hidden" name="action" id="form-action" value="crear">
                <input type="hidden" name="id_mascota" id="form-id-mascota" value="">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Raza</label>
                        <input type="text" class="form-control" id="raza" name="raza">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Especie</label>
                        <select class="form-select" id="especie" name="especie" required>
                            <option value="Perro">Perro</option>
                            <option value="Gato">Gato</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Edad</label>
                        <input type="number" class="form-control" id="edad" name="edad">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tamaño</label>
                        <select class="form-select" id="tamaño" name="tamaño">
                            <option value="Pequeño">Pequeño</option>
                            <option value="Mediano">Mediano</option>
                            <option value="Grande">Grande</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Género</label>
                        <select class="form-select" id="genero" name="genero">
                            <option value="Macho">Macho</option>
                            <option value="Hembra">Hembra</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fecha Ingreso</label>
                        <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Foto</label>
                        <input class="form-control" type="file" id="foto" name="foto">
                    </div>
                    <div class="col-12" id="campo-estado" style="display:none;">
                        <label class="form-label fw-bold">Estado Actual</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="Disponible">Disponible</option>
                            <option value="Adoptado">Adoptado</option>
                            <option value="En Proceso">En Proceso</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer mt-4 pb-0 px-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning text-white fw-bold">Guardar Datos</button>
                </div>
            </form>
          </div>
        </div>
      </div>
    </div>


    <footer class="text-center py-4 text-muted small mt-auto"> 
      PuppyFeliz (2025) © Panel Administrativo
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 1. GESTIÓN DE ANIMALES
        const formAnimal = document.getElementById('form-animal');
        const modalAnimal = new bootstrap.Modal(document.getElementById('modalCrearAnimal'));
        const modalLabel = document.getElementById('modalLabel');
        const actionInput = document.getElementById('form-action');
        const idInput = document.getElementById('form-id-mascota');
        const campoEstado = document.getElementById('campo-estado');

        formAnimal.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('crud_animales.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') { alert(data.message); location.reload(); }
                else { alert('Error: ' + data.message); }
            });
        });

        function editarAnimal(button) {
            const animal = JSON.parse(button.getAttribute('data-animal'));
            modalLabel.textContent = 'Editar: ' + animal.nombre;
            actionInput.value = 'actualizar';
            idInput.value = animal.id_mascota;
            
            // Llenar campos
            document.getElementById('nombre').value = animal.nombre || '';
            document.getElementById('raza').value = animal.raza || '';
            document.getElementById('especie').value = animal.especie || '';
            document.getElementById('edad').value = animal.edad || '';
            document.getElementById('tamaño').value = animal.tamaño || '';
            document.getElementById('genero').value = animal.genero || '';
            document.getElementById('descripcion').value = animal.descripcion || '';
            document.getElementById('fecha_ingreso').value = animal.fecha_ingreso_refugio || '';
            document.getElementById('estado').value = animal.estado || 'Disponible';
            
            campoEstado.style.display = 'block';
            modalAnimal.show();
        }

        function eliminarAnimal(id) {
            if(confirm('¿Borrar mascota? Irreversible.')) {
                const fd = new FormData(); fd.append('action','eliminar'); fd.append('id_mascota', id);
                fetch('crud_animales.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                    if(d.status==='success') location.reload();
                    else alert(d.message);
                });
            }
        }
        
        // Resetear modal al cerrar
        document.getElementById('modalCrearAnimal').addEventListener('hidden.bs.modal', function () {
            formAnimal.reset();
            modalLabel.textContent = 'Registrar Nuevo Animal';
            actionInput.value = 'crear';
            campoEstado.style.display = 'none';
        });

        // 2. GESTIÓN SOLICITUDES
        function actualizarEstadoSolicitud(btn) {
            const id = btn.getAttribute('data-id-solicitud');
            const estado = document.getElementById('estado-solicitud-'+id).value;
            const fd = new FormData(); fd.append('action','actualizar_estado'); fd.append('id_solicitud', id); fd.append('nuevo_estado', estado);
            fetch('gestionar_solicitud.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                if(d.status==='success') { alert('Actualizado'); location.reload(); }
            });
        }

        function eliminarSolicitud(id) {
            if(confirm('¿Eliminar solicitud?')) {
                const fd = new FormData(); fd.append('action','eliminar'); fd.append('id_solicitud', id);
                fetch('gestionar_solicitud.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                    if(d.status==='success') location.reload();
                });
            }
        }

        // Modales de visualización
        const modalMotivacion = document.getElementById('modalVerMotivacion');
        modalMotivacion.addEventListener('show.bs.modal', evt => {
            const btn = evt.relatedTarget;
            modalMotivacion.querySelector('#modal-motivacion-cuerpo').textContent = btn.getAttribute('data-motivacion');
        });

        const modalMensaje = document.getElementById('modalVerMensaje');
        modalMensaje.addEventListener('show.bs.modal', evt => {
            const btn = evt.relatedTarget;
            modalMensaje.querySelector('#modal-mensaje-remitente').textContent = btn.getAttribute('data-nombre');
            modalMensaje.querySelector('#modal-mensaje-email').textContent = btn.getAttribute('data-email');
            modalMensaje.querySelector('#modal-mensaje-asunto').textContent = btn.getAttribute('data-asunto');
            modalMensaje.querySelector('#modal-mensaje-cuerpo').textContent = btn.getAttribute('data-mensaje');
        });

        function marcarMensajeLeido(btn) {
            const id = btn.getAttribute('data-id-mensaje');
            const fd = new FormData(); fd.append('action','marcar_leido'); fd.append('id_mensaje', id);
            fetch('gestionar_mensaje.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                 if(d.status==='success') location.reload();
            });
        }
    </script>
</body>
</html>