<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Farmovet - Planes Sanitarios</title>
    <link rel="stylesheet" href="public/icons/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="public/icons/font-awesome/css/all.min.css">
    <link href="public/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/datatables/datatables.min.css">
    <link rel="stylesheet" href="public/css/Dashboard.css">
    <style>
        /* Color morado acorde al Sidebar */
        .bg-purple-header {
            background-color: #673ab7 !important;
            color: #ffffff !important;
        }
        /* Resaltado de filas pendientes/vencidas */
        .tr-alerta-vencido {
            background-color: #ffebee !important;
        }
        /* Badge o círculo de alerta */
        .badge-notif-red {
            background-color: #dc3545;
            color: #fff;
            font-size: 0.75rem;
            padding: 0.25em 0.55em;
            border-radius: 50rem;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="d-flex">
    
    <button type="button" class="sidebar-backdrop" data-sidebar-close aria-label="Cerrar menú de navegación"></button>
    <nav class="sidebar d-flex flex-column" id="app-sidebar" aria-label="Navegación principal">
        <div class="sidebar-brand">
            <i class="bi bi-heart-pulse-fill me-2"></i>Farmovet
        </div>
        <div class="d-flex flex-column w-100 mb-auto">
            <a href="?url=Dashboard" class="nav-link-custom">
                <div><i class="bi bi-grid-1x2-fill me-2"></i> Inicio</div> 
            </a>
            
            <a href="#menuConsultas" data-bs-toggle="collapse" class="nav-link-custom" aria-expanded="false">
                <div><i class="bi bi-file-earmark-medical me-2"></i> Consultas</div>
                <i class="bi bi-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse" id="menuConsultas">
                <div class="submenu">
                    <?php if(in_array($_SESSION['usuario']['id_rol'],[1, 2], true)): ?>   
                    <a href="?url=NuevaConsulta" class="nav-link-sub">Nueva Consulta</a>
                    <?php endif; ?>
                    <a href="?url=Consulta" class="nav-link-sub">Historial Clinico</a>
                </div>
            </div>

            <a href="?url=Mascota" class="nav-link-custom">
                <div><i class="fa-solid fa-paw me-2"></i> Mascotas</div>
            </a>
            
            <a href="?url=Cliente" class="nav-link-custom">
                <div><i class="bi bi-people-fill me-2"></i> Clientes</div>
            </a>
            
            <a href="?url=PlanSanitario" class="nav-link-custom active d-flex justify-content-between align-items-center">
                <div><i class="bi bi-shield-plus me-2"></i> Planes Sanitarios</div>
                <!-- Círculo rojo / Badge indicador de alertas -->
                <span id="badge-alertas-sidebar" class="badge-notif-red d-none">0</span>
            </a>
            <?php if ((in_array($_SESSION['usuario']['id_rol'], [1, 2]))): ?>
            <a href="#menuConfiguracion" data-bs-toggle="collapse" class="nav-link-custom" aria-expanded="false">
                <div><i class="bi bi-gear-fill me-2"></i> Configuracion</div>
                <i class="bi bi-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse" id="menuConfiguracion">
                <div class="submenu">
                    <a href="?url=Razas" class="nav-link-sub">Razas</a>
                    <a href="?url=Especies" class="nav-link-sub">Especies</a>
                    <a href="?url=Medicamento" class="nav-link-sub">Medicamentos</a>
                    <a href="?url=TipoMedicamento" class="nav-link-sub">Tipos de Medicamento</a>
                    <a href="?url=Presentacion" class="nav-link-sub">Presentaciones</a>
                    <a href="?url=Alergia" class="nav-link-sub">Alergias</a>
                    <a href="?url=Cirugia" class="nav-link-sub">Cirugías</a>
                    <a href="?url=Patologia" class="nav-link-sub">Patologias</a>
                </div>
            </div>
            <?php endif; ?>
            <?php if ((in_array($_SESSION['usuario']['id_rol'], [1]))): ?>
            <a href="#menuSeguridad" data-bs-toggle="collapse" class="nav-link-custom" aria-expanded="false">
                <div><i class="bi bi-shield-lock-fill me-2"></i> Seguridad</div>
                <i class="bi bi-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse" id="menuSeguridad">
                <div class="submenu">
                    <a href="?url=Usuario" class="nav-link-sub">Usuarios</a>
                    <a href="?url=Rol" class="nav-link-sub">Roles</a>
                </div>
            </div>
              <?php endif; ?>

        </div>
    </nav>

    <main class="main-content">
        
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0" style="color: #673ab7;">Planes Sanitarios</h2> 
                <p class="text-muted mb-0">Gestión y control preventivo de aplicaciones médicas</p>
            </div>

            <?php require_once __DIR__ . '/componente/user.php'; ?>
        </header>

        <!-- Banner de aviso general si hay refuerzos pendientes o cumplidos -->
        <div id="banner-alerta" class="alert alert-danger d-none align-items-center shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <strong id="texto-alerta-titulo">¡Atención!</strong>
                <span id="texto-alerta-cuerpo"> Existen refuerzos de planes sanitarios que se cumplen hoy o están vencidos.</span>
            </div>
        </div>

        <!-- Tarjeta para Edición -->
        <div id="card-edicion" class="card shadow-sm border-0 mb-4 d-none" style="border-left: 4px solid #198754; border-radius: 10px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-success mb-0"><i class="bi bi-pencil-square me-2"></i>Modificar Plan Sanitario</h5>
                    <button type="button" class="btn-close" onclick="cancelarEdicion()" aria-label="Cerrar"></button>
                </div>
                <form id="form-edicion-plan">
                    <input type="hidden" name="action_form" value="actualizar">
                    <input type="hidden" name="id_plan" id="id_plan_edit" value="">
                    
                    <div class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label fw-semibold" style="color: #673ab7;">Mascota</label>
                            <select name="id_mascota" id="id_mascota_edit" class="form-control" required>
                                <option value="">Seleccione una mascota</option>
                            </select>
                            <div class="invalid-feedback">Seleccione una mascota válida.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #673ab7;">Medicamento</label>
                            <select name="id_medicamento" id="id_medicamento_edit" class="form-control" required>
                                <option value="">Seleccione un medicamento</option>
                            </select>
                            <div class="invalid-feedback">Seleccione un medicamento válido.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #673ab7;">Fecha Aplicación</label>
                            <input type="date" name="fecha_aplicacion" id="fecha_aplicacion_edit" class="form-control" required>
                            <div class="invalid-feedback">Ingrese una fecha válida.</div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold" style="color: #673ab7;">Próximo Refuerzo</label>
                            <input type="date" name="proximo_refuerzo" id="proximo_refuerzo_edit" class="form-control" required>
                            <div class="invalid-feedback">El refuerzo debe ser igual o posterior a la aplicación.</div>
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-success w-100 fw-semibold">
                                <i class="bi bi-save me-1"></i> Guardar
                            </button>
                            <button type="button" class="btn btn-secondary fw-semibold" onclick="cancelarEdicion()">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Barra de Controles: Filtrar + Agregar Plan -->
        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
            <div style="width: 250px;">
                <input type="text" id="input-filtrar" class="form-control" placeholder="Filtrar" style="border-color: #0d6efd;">
            </div>
            <?php if(in_array($_SESSION['usuario']['id_rol'],[1, 2], true)): ?>   
            <button type="button" class="btn btn-success text-white fw-semibold px-3 py-2" style="border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalRegistroPlan" onclick="prepararNuevoRegistro()">
                + Agregar Plan
            </button>
            <?php endif; ?>
        </div>

        <!-- Tabla con Encabezado Morado a juego con el Sidebar -->
        <div class="shadow-sm rounded">
            <table id="tabla-planes-sanitarios" class="table table-striped align-middle text-nowrap bg-white m-0">
                <thead>
                    <tr class="bg-purple-header">
                        <th class="bg-purple-header">ID Plan</th>
                        <th class="bg-purple-header">Mascota</th>
                        <th class="bg-purple-header">Medicamento</th>
                        <th class="bg-purple-header">Aplicación</th>
                        <th class="bg-purple-header">Próximo Refuerzo</th>
                        <?php if(in_array($_SESSION['usuario']['id_rol'],[1, 2], true)): ?>
                        <th class="bg-purple-header" id='acciones'>Acciones</th>
                        <?php endif;?>

                    </tr>
                </thead>
                <tbody id="tabla-planes-sanitarios">
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- Modal para Registrar Plan -->
<div class="modal fade" id="modalRegistroPlan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header text-white" style="background-color: #673ab7;">
        <h5 class="modal-title" id="modalLabel"><i class="bi bi-shield-plus me-2"></i>Registrar Plan Sanitario</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="form-modal-plan">
          <div class="modal-body">
                <input type="hidden" name="action_form" value="registrar">
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #673ab7;">Mascota</label>
                    <select class="form-control" name="id_mascota" required>
                        <option value="">Seleccione una mascota</option>
                    </select>
                    <div class="invalid-feedback">Ingrese una mascota válida.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #673ab7;">Medicamento</label>
                    <select class="form-control" name="id_medicamento" required>
                        <option value="">Seleccione un medicamento</option>
                    </select>
                    <div class="invalid-feedback">Ingrese un medicamento válido.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #673ab7;">Fecha Aplicación</label>
                    <input type="date" name="fecha_aplicacion" class="form-control" required>
                    <div class="invalid-feedback">Ingrese una fecha válida.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #673ab7;">Próximo Refuerzo</label>
                    <input type="date" name="proximo_refuerzo" class="form-control" required>
                    <div class="invalid-feedback">El refuerzo debe ser igual o posterior a la aplicación.</div>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-success fw-semibold">
                <i class="bi bi-save me-1"></i> Guardar Registro
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="public/jquery/jquery-3.7.1.min.js"></script>
<script src="public/jquery/jquery.validate.min.js"></script>
<script src="public/datatables/datatables.min.js"></script>
<script src="public/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
<script src="public/js/sweetalert2.min.js"></script>
<script src="public/js/ajax.js"></script>
<script src="public/js/Validate/PlanSanitarioValidation.js"></script>
<script src="public/js/responsive.js"></script>

<script>
    const tieneAcciones = document.getElementById('acciones') !== null;
    const tablaPlanes = $('#tabla-planes-sanitarios');

    function escaparHtml(valor) {
        return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[caracter]);
    }
    function obtenerCatalogos(){
        const datos = new FormData();
        datos.append('obtenerCatalogos', '1');
        return peticionAjax(datos, null, (xhr, status, error) => {
            console.error('Error en la petición AJAX:', error);
        }).then(respuesta => {
            if (
                respuesta.status !== 'success'
                || !Array.isArray(respuesta.data?.mascotas)
                || !Array.isArray(respuesta.data?.medicamentos)
            ) {
                throw new Error(respuesta.mensaje || 'El servidor devolvió catálogos inválidos.');
            }

            respuesta.data.mascotas.forEach(mascota => {
                $('select[name="id_mascota"]').each(function () {
                    this.add(new Option(mascota.nombre, mascota.id_mascota));
                });
            });

            respuesta.data.medicamentos.forEach(medicamento => {
                $('select[name="id_medicamento"]').each(function () {
                    this.add(new Option(medicamento.nombre_medicamento, medicamento.id_medicamento));
                });
            });

            return true;
        }).catch(error => {
            console.error('No se pudieron cargar los catálogos:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar mascotas y medicamentos.' });
            return false;
        });
    }
    const catalogosCargados = obtenerCatalogos();

    const columnasPlanes = [
        {
            data: 'id_plan',
            className: 'table-light',
            render: id => `<strong>#${escaparHtml(id)}</strong>`
        },
        {
            data: 'nombre_mascota',
            className: 'table-light',
            render: (nombre, tipo, plan) => tipo === 'display'
                ? `${escaparHtml(nombre || 'Mascota')} <span class="text-muted small">(ID: ${escaparHtml(plan.id_mascota)})</span>`
                : `${nombre || ''} ${plan.id_mascota || ''}`
        },
        {
            data: 'nombre_medicamento',
            className: 'table-light',
            render: (nombre, tipo, plan) => tipo === 'display'
                ? `${escaparHtml(nombre || 'Medicamento')} <span class="text-muted small">(ID: ${escaparHtml(plan.id_medicamento)})</span>`
                : `${nombre || ''} ${plan.id_medicamento || ''}`
        },
        { data: 'fecha_aplicacion', className: 'table-light' },
        {
            data: 'proximo_refuerzo',
            className: 'table-light',
            render: (fecha, tipo) => {
                if (tipo !== 'display') return fecha || '';
                const vencido = Boolean(fecha) && fecha <= new Date().toISOString().split('T')[0];
                const estado = vencido
                    ? '<span class="badge bg-danger ms-1"><i class="bi bi-bell-fill me-1"></i>¡Día de Refuerzo / Vencido!</span>'
                    : '<span class="badge bg-success ms-1"><i class="bi bi-check-circle me-1"></i>En regla</span>';
                return `<strong class="${vencido ? 'text-danger' : ''}">${escaparHtml(fecha)}</strong> ${estado}`;
            }
        }
    ];

    if (tieneAcciones) {
        columnasPlanes.push({
            data: 'id_plan',
            className: 'table-light text-center',
            orderable: false,
            searchable: false,
            render: id => `<button type="button" class="btn btn-sm btn-success me-1 btn-editar-plan" data-id="${escaparHtml(id)}">
                    <i class="bi bi-pencil-square me-1"></i> Actualizar
                </button>
                <button type="button" class="btn btn-sm btn-danger btn-eliminar-plan" data-id="${escaparHtml(id)}">
                    <i class="bi bi-trash me-1"></i> Eliminar
                </button>`
        });
    }

    const tabla = tablaPlanes.DataTable({
        serverSide: true,
        autoWidth: false,
        scrollX: true,
        searching: true,
        lengthChange: true,
        lengthMenu: [5, 10, 20],
        pageLength: 10,
        layout: { topStart: null, topEnd: null, bottomStart: 'pageLength', bottomEnd: 'paging' },
        columns: columnasPlanes,
        createdRow: (row, plan) => {
            const vencido = Boolean(plan.proximo_refuerzo)
                && plan.proximo_refuerzo <= new Date().toISOString().split('T')[0];
            row.classList.add(vencido ? 'tr-alerta-vencido' : 'table-light');
        },
        language: {
            lengthMenu: 'Mostrar _MENU_ registros',
            info: 'Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros',
            infoEmpty: 'Mostrando registros del 0 al 0 de un total de 0 registros',
            infoFiltered: '(filtrado de un total de _MAX_ registros)',
            loadingRecords: 'Cargando...',
            zeroRecords: 'No se encontraron resultados',
            emptyTable: 'Ningún plan sanitario registrado',
            paginate: { first: 'Primero', previous: 'Anterior', next: 'Siguiente', last: 'Último' }
        },
        ajax: function (request, callback) {
            const urlParams = new URLSearchParams(window.location.search);
            const moduloUrl = urlParams.get('url') || 'PlanSanitario';
            const formData = new FormData();
            formData.append('obtener', '1');
            formData.append('draw', request.draw);
            formData.append('start', request.start);
            formData.append('length', request.length);
            formData.append('search[value]', request.search.value);

            fetch(`?url=${moduloUrl}`, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    if (data.error || !Array.isArray(data.data)) {
                        throw new Error(data.error || 'El servidor devolvió un formato de respuesta inválido.');
                    }
                    actualizarNotificaciones(Number(data.pendingCount) || 0);
                    callback(data);
                })
                .catch(error => {
                    console.error('No se pudieron cargar los planes sanitarios:', error);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los planes sanitarios.' });
                    callback({ draw: request.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
                });
        }
    });

    document.getElementById('input-filtrar').addEventListener('input', function () {
        tabla.search(this.value).draw();
    });


    function actualizarNotificaciones(contador) {
        const badgeSidebar = document.getElementById('badge-alertas-sidebar');
        const bannerAlerta = document.getElementById('banner-alerta');
        const cuerpoAlerta = document.getElementById('texto-alerta-cuerpo');

        if (contador > 0) {
            badgeSidebar.innerText = contador;
            badgeSidebar.classList.remove('d-none');

            cuerpoAlerta.innerText = ` Hay ${contador} plan(es) sanitario(s) que requieren aplicación de refuerzo hoy o están pendientes.`;
            bannerAlerta.classList.remove('d-none');
            bannerAlerta.classList.add('d-flex');
        } else {
            badgeSidebar.classList.add('d-none');
            bannerAlerta.classList.add('d-none');
            bannerAlerta.classList.remove('d-flex');
        }
    }

    document.getElementById('form-modal-plan').addEventListener('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return;
        enviarFormulario(new FormData(this), true);
    });

    document.getElementById('form-edicion-plan').addEventListener('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return;
        enviarFormulario(new FormData(this), false);
    });

    function enviarFormulario(formData, esModal) {
        const urlParams = new URLSearchParams(window.location.search);
        const moduloUrl = urlParams.get('url') || 'PlanSanitario';

        fetch(`?url=${moduloUrl}`, { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({ icon: 'success', title: '¡Guardado!', text: 'El registro se procesó con éxito.', confirmButtonColor: '#198754' });
                
                if (esModal) {
                    const modalEl = document.getElementById('modalRegistroPlan');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    document.getElementById('form-modal-plan').reset();
                } else {
                    cancelarEdicion();
                }

                tabla.ajax.reload(null, esModal);
            } else {
                if (data.errors) {
                    Object.entries(data.errors).forEach(([campo, mensaje]) => {
                        const elemento = document.querySelector(
                            `#form-modal-plan [name="${campo}"], #form-edicion-plan [name="${campo}"]`
                        );
                        if (!elemento) return;
                        elemento.classList.add('is-invalid');
                        const feedback = elemento.parentElement.querySelector('.invalid-feedback');
                        if (feedback) feedback.textContent = mensaje;
                    });
                }
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Error de inserción', 
                    text: data.mensaje || 'Verifica los datos ingresados.' 
                });
            }
        })
        .catch(error => {
            console.error('No se pudo guardar el plan sanitario:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo procesar el plan sanitario.' });
        });
    }

    function prepararNuevoRegistro() {
        document.getElementById('form-modal-plan').reset();
    }

    function seleccionarCatalogo(select, id, nombre) {
        const valor = String(id);
        if (![...select.options].some(option => option.value === valor)) {
            select.add(new Option(`${nombre} (inactivo)`, valor));
        }
        select.value = valor;
    }

    async function prepararEdicion(id) {
        if (!await catalogosCargados) return;

        const urlParams = new URLSearchParams(window.location.search);
        const moduloUrl = urlParams.get('url') || 'PlanSanitario';
        const formData = new FormData();
        formData.append('obtenerPorId', '1');
        formData.append('id_plan', id);

        try {
            const response = await fetch(`?url=${moduloUrl}`, { method: 'POST', body: formData });
            const resultado = await response.json();
            if (!response.ok || resultado.status !== 'success' || !resultado.data) {
                throw new Error(resultado.mensaje || 'No se encontró el plan sanitario.');
            }

            const registro = resultado.data;
            document.getElementById('id_plan_edit').value = registro.id_plan;
            seleccionarCatalogo(
                document.getElementById('id_mascota_edit'),
                registro.id_mascota,
                registro.nombre_mascota || 'Mascota'
            );
            seleccionarCatalogo(
                document.getElementById('id_medicamento_edit'),
                registro.id_medicamento,
                registro.nombre_medicamento || 'Medicamento'
            );
            document.getElementById('fecha_aplicacion_edit').value = registro.fecha_aplicacion;
            document.getElementById('proximo_refuerzo_edit').value = registro.proximo_refuerzo;

            document.getElementById('card-edicion').classList.remove('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (error) {
            console.error('No se pudo cargar el plan para editar:', error);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cargar el plan sanitario para editar.' });
        }
    }

    function cancelarEdicion() {
        document.getElementById('form-edicion-plan').reset();
        document.getElementById('card-edicion').classList.add('d-none');
    }

    function eliminarRegistro(id) {
        const urlParams = new URLSearchParams(window.location.search);
        const moduloUrl = urlParams.get('url') || 'PlanSanitario';

        Swal.fire({
            title: "¿Seguro que deseas eliminar?",
            text: "El registro cambiará su estado a inactivo.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar"
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('eliminar', '1');
                formData.append('id_plan', id);

                fetch(`?url=${moduloUrl}`, { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({ icon: 'success', title: 'Eliminado', text: 'Registro dado de baja.', confirmButtonColor: '#dc3545' });
                        tabla.ajax.reload();
                    }
                });
            }
        });
    }

    tablaPlanes.on('click', '.btn-editar-plan', function () {
        prepararEdicion($(this).data('id'));
    });

    tablaPlanes.on('click', '.btn-eliminar-plan', function () {
        eliminarRegistro($(this).data('id'));
    });
</script>
</body>
</html>