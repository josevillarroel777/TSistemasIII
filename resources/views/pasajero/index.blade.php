@extends('adminlte::page')

@section('title', 'Pasajeros')

@section('content_header')
<h1>PASAJEROS </h1>
<!-- este codigo es provicional de vista bus -->
@stop

@section('content')
<!-- Despues del controlador la vista del select del controller -->
<!-- card-body es el contenedor principal para el contenido de una tarjeta en el framework Bootstrap.
  Su función es proporcionar relleno (padding) y organizar el contenido dentro de la tarjeta, creando un espacio entre el texto y el borde del contenedor -->
<div class="card-body">
    <div class="table-responsive">
        <!-- Botón que abre el modal -->
        <button class="btn btn-primary mb-3" onclick="nuevoPasajero()" data-bs-toggle="modal" data-bs-target="#modalPasajero">
            + Nuevo Pasajero
        </button>

        <table id="tbl_pasajeros" class="table table-striped table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>CI</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Celular</th>
                    <th>Correo Electronico</th>
                    <th>Fecha Nacimiento</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL (ventana desplegable) -->
<div class="modal fade" id="modalPasajero" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Agregar Pasajero</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formPasajero">
                <meta name="csrf-token" content="{{ csrf_token() }}">
                @csrf {{-- 🔑 Laravel CSRF token --}}
                <!-- campo oculto para guardar el id -->
                <input type="hidden" id="pasajero_id" name="pasajero_id" value="">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="ci_pasajero" class="form-label">CI</label>
                        <input type="text" class="form-control" id="ci_pasajero" name="ci_pasajero" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_pasajero" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre_pasajero" name="nombre_pasajero" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido_pasajero" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido_pasajero" name="apellido_pasajero" required>
                    </div>
                    <div class="mb-3">
                        <label for="celular_pasajero" class="form-label">Celular</label>
                        <input type="number" class="form-control" id="celular_pasajero" name="celular_pasajero" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo_pasajero" class="form-label">Correo Electronico</label>
                        <input type="email" class="form-control" id="correo_pasajero" name="correo_pasajero">
                    </div>
                    <div class="mb-3">
                        <label for="nacimiento" class="form-label">Fecha Nacimiento</label>
                        <input type="date" class="form-control" id="nacimiento" name="nacimiento" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
{{-- Add here extra stylesheets --}}

<!-- Rutas CDN para usar DataTables -->
<!-- El stylesheet especifica la relación entre un documento HTML y un archivo externo,
    indicando que el archivo es una hoja de estilos CSS que se aplicará al documento. -->
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
@stop

@section('js')
<!-- Rutas CDN para usar DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<!-- SweetAlert2 (coloca notificaciones)-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- (document).ready(): Espera a que el documento HTML esté completamente cargado antes de ejecutar el código interno 
 ('#buses'): Selecciona el elemento HTML con el ID "buses"
DataTable(): Convierte la tabla HTML normal en una DataTable, que es un plugin de jQuery que añade:
Language establece el idioma español para todos los textos de la DataTable y Carga un archivo JSON externo con las traducciones:-->

<script>
    // Fix global para el problema aria-hidden
    document.addEventListener('DOMContentLoaded', function() {
        // Función para cerrar modal correctamente
        window.cerrarModal = function() {
            const modal = document.getElementById('modalPasajero');
            if (modal) {
                // Remover clases de Bootstrap
                modal.classList.remove('show');
                modal.style.display = 'none';

                // Limpiar backdrop
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();

                // Restaurar body
                document.body.classList.remove('modal-open');
                document.body.style = '';
            }
        };

        // Observar cambios en el DOM para remover aria-hidden
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' &&
                    mutation.attributeName === 'aria-hidden') {
                    // Remover aria-hidden de cualquier elemento
                    if (mutation.target.getAttribute('aria-hidden') === 'true') {
                        mutation.target.removeAttribute('aria-hidden');
                    }
                }
            });
        });

        // Observar el wrapper y la modal
        const wrapper = document.querySelector('.wrapper');
        const modalElement = document.getElementById('modalPasajero');

        if (wrapper) {
            wrapper.removeAttribute('aria-hidden');
            observer.observe(wrapper, {
                attributes: true
            });
        }

        if (modalElement) {
            observer.observe(modalElement, {
                attributes: true
            });
        }

        // Override del comportamiento de Bootstrap
        if ($.fn.modal && $.fn.modal.Constructor) {
            const originalShow = $.fn.modal.Constructor.prototype.show;
            $.fn.modal.Constructor.prototype.show = function() {
                // Remover aria-hidden antes de mostrar
                $('.wrapper').removeAttr('aria-hidden');
                $('.modal').removeAttr('aria-hidden');
                return originalShow.apply(this, arguments);
            };
        }
    });
</script>

<!-- DATATABLE -->
<script>
let table; // Definir variable global
    $(function() {
        $('#tbl_pasajeros').DataTable({
            ajax: "{{ route('pasajero.data') }}",
            columns: [{
                    data: 'id'
                },
                {
                    data: 'dni'
                },
                {
                    data: 'nombre'
                },
                {
                    data: 'apellido'
                },
                {
                    data: 'celular'
                },
                {
                    data: 'correo_electronico'
                },
                {
                    data: 'fecha_nacimiento'
                },
                /* Trasformando blade a datatable, renderizando en la funcion un btn dinamico*/
                {
                    "data": "id",
                    "render": function(data, type, row, meta) {
                        var editarpasajero =
                            '<button type="button" class="btn btn-primary btn-sm" ' +
                            'onclick = "editarPasajero(' + data + ')" >' +
                            '<i class="fas fa-edit"></i>' + '</button>';

                        var eliminarpasajero =
                            '<button type="button" class="btn btn-danger btn-sm" ' +
                            'onclick = "eliminarPasajero(' + data + ')" >' +
                            '<i class="fas fa-trash-alt"></i>' + '</button>';
                        return editarpasajero + eliminarpasajero;
                    }
                }
            ],
            language: {
                url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            }
        });
    });

    // CREATE y UPDATE JSON Conductor
    // 🔹 Helper: decide si es CREATE o UPDATE
    function getPasajeroRequestConfig(form) { // recibe el form y slecciona el valor del campo de nombre pasajero_id

        const formData = new FormData(form);
        const id = formData.get('pasajero_id') || '';

         console.log('🔍 ID obtenido del formulario:', id);

        let url;
        let method;

        if (id && id !== '' && id !== '0') {
            // UPDATE - Usamos PUT y agregamos el campo _method para Laravel
            url = `/pasajero/${id}`; // usa la ruta POST /productos/{id}
            method = 'POST'; // Siempre POST para FormData
            formData.append('_method', 'PUT'); // Laravel necesita esto para PUT
            console.log('📝 Modo: UPDATE');
        } else {
            // CREATE - POST normal
            url = "{{ route('pasajero.store') }}"; // crea producto
            method = 'POST';
            console.log('📝 Modo: CREATE');
        }

        return {
            url,
            method,
            formData
        };
    } 
    // 🔹 Submit del formulario

    //Funcion que es escucha el envio del formulario
    $('#formPasajero').submit(function(e) {
        e.preventDefault(); // evitar recarga de página
        // 1. FIX: Remover aria-hidden del wrapper SIEMPRE
        document.querySelectorAll('[aria-hidden="true"]').forEach(el => {
            el.removeAttribute('aria-hidden');
            console.log('✅ Removido aria-hidden de:', el.className);
        });
        // 2. Obtener configuración
        const config = getPasajeroRequestConfig(this);

        //envia el form ala funcion
        fetch(config.url, {
                method: config.method,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: config.formData
            }).then(response => {
                console.log('📥 Status respuesta:', response.status);
                return response.json();
            })
            .then(res => {
                 console.log('Respuesta JSON:', res);

                Swal.fire({
                    position: "top-end",
                    icon: res.success ? "success" : "error",
                    title: res.message ?? 'Error inesperado',
                    showConfirmButton: false,
                    timer: 1500
                });
                // 🔥 LIMPIAR FORMULARIO
                if (res.success) {
                    const modalElement = document.getElementById('modalPasajero');

                    // Método 1: Usar Bootstrap nativo (más seguro)
            if (modalElement) {
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) {
                    modal.hide();
                    console.log('✅ Modal cerrado con Bootstrap');
                }
            }
// Método 2: Resetear después de cerrar
    setTimeout(() => {
        this.reset();
        // Recarga más robusta
        if ($.fn.DataTable.isDataTable('#tbl_pasajeros')) {
            $('#tbl_pasajeros').DataTable().ajax.reload(null, false);
        }
        console.log('✅ Tabla recargada');
    }, 300);
        }
    })
        .catch((error) => {
        Swal.fire('Error', 'No se pudo procesar la petición', 'error');
    })
        .finally(() => {
        console.log('=== FIN ENVÍO FORMULARIO ===');
        });
    });
</script>

<!-- Editar conductor (Helper + Función editar) -->
<script>
    function llenarFormularioPasajero(data) {
        document.getElementById('pasajero_id').value = data.id ?? '';
        document.getElementById('ci_pasajero').value = data.dni ?? '';
        document.getElementById('nombre_pasajero').value = data.nombre ?? '';
        document.getElementById('apellido_pasajero').value = data.apellido ?? '';
        document.getElementById('celular_pasajero').value = data.celular ?? '';
        document.getElementById('correo_pasajero').value = data.correo_electronico ?? '';
        document.getElementById('nacimiento').value = data.fecha_nacimiento ?? '';
    }
    // 🔹 Función: obtiene el producto y abre el modal para editar 
    function editarPasajero(id) {
        fetch(`/pasajero/show/${id}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Usar helper para llenar campos
                    llenarFormularioPasajero(data);
                    // Abrir modal usando Bootstrap 5 nativo
                const modalElement = document.getElementById('modalPasajero');
                let modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (!modalInstance) {
                    modalInstance = new bootstrap.Modal(modalElement);
                }
                modalInstance.show();
                } else {
                    Swal.fire('Error', 'No se encontró el pasajero', 'error');
                }
            })
            .catch((error) => {
                console.error(error);
                Swal.fire('Error', 'No se pudo cargar el pasajero', 'error');
            });
    }
</script>

<script>
/* ELIMINAR PASAJERO */
    function eliminarPasajero(id) {
        Swal.fire({
            title: '¿Eliminar pasajero?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/pasajero/destroy/${id}`, { //cambio el destroy en la ruta
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), // cambio la coma
                        }, //cambio coma y se añdio todo el body
                        body: JSON.stringify({_method: 'DELETE' }) // 🔥 O usar DELETE directo
                    })
                    .then(res => res.json())
                    .then(() => {
                        Swal.fire('Eliminado', 'El pasajero fue eliminado', 'success');
                        $('#tbl_pasajeros').DataTable().ajax.reload(null, false); // recarga solo la tabla, cambio null y false
                    })
                    .catch(() => {
                        Swal.fire('Error', 'No se pudo eliminar', 'error');
                    });
            }
        });
    }
</script>

<script>
    function nuevoPasajero() {
    document.getElementById('formPasajero').reset(); // Limpiar campos
    document.getElementById('pasajero_id').value = ''; // Limpiar ID explícitamente
    $(".modal-title").text("Agregar Pasajero"); // Restaurar título
    
    const modalElement = document.getElementById('modalPasajero');
    let modalInstance = bootstrap.Modal.getInstance(modalElement);
    if (!modalInstance) {
        modalInstance = new bootstrap.Modal(modalElement);
    }
    modalInstance.show();
}
</script>
@stop