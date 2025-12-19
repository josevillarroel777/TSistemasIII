@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>BOLETOS </h1>
<!-- este codigo es provicional de vista bus -->
@stop

@section('content')
<!-- Despues del controlador la vista del select del controller -->
<!-- card-body es el contenedor principal para el contenido de una tarjeta en el framework Bootstrap.
  Su función es proporcionar relleno (padding) y organizar el contenido dentro de la tarjeta, creando un espacio entre el texto y el borde del contenedor -->
<div class="card-body">
    <div class="table-responsive">
        <!-- Botón que abre el modal -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalBus">
            + Nuevo Bus
        </button>
        <table id="tbl_buses" class="table table-striped table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Matricula</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Cap_Asientos</th>
                    <th>Tipo de Bus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL (ventana desplegable) -->
<div class="modal fade" id="modalBus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Bus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formBus">
                @csrf {{-- 🔑 Laravel CSRF token --}}
                <!-- campo oculto para guardar el id -->
                <input type="hidden" id="bus_id" name="bus_id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="matricula" class="form-label">Matricula</label>
                        <input type="text" class="form-control" id="matricula" name="matricula" required>
                    </div>
                    <div class="mb-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" class="form-control" id="marca" name="marca" required>
                    </div>
                    <div class="mb-3">
                        <label for="modelo" class="form-label">Modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" required>
                    </div>
                    <div class="mb-3">
                        <label for="cap_asientos" class="form-label">Cap_Asientos</label>
                        <input type="number" class="form-control" id="cap_asientos" name="cap_asientos">
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Bus</label>
                        <input type="text" class="form-control" id="tipo" name="tipo" required>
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
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 (coloca notificaciones)-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Rutas CDN para usar DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

<!-- (document).ready(): Espera a que el documento HTML esté completamente cargado antes de ejecutar el código interno 
 ('#buses'): Selecciona el elemento HTML con el ID "buses"
DataTable(): Convierte la tabla HTML normal en una DataTable, que es un plugin de jQuery que añade:
Language establece el idioma español para todos los textos de la DataTable y Carga un archivo JSON externo con las traducciones:-->


<script>
    $(function() {
        $('#tbl_buses').DataTable({
            ajax: "{{ route('bus.data') }}",
            columns: [{
                    data: 'id'
                },
                {
                    data: 'matricula'
                },
                {
                    data: 'marca'
                },
                {
                    data: 'modelo'
                },
                {
                    data: 'cap_asientos'
                },
                {
                    data: 'tipo'
                },
                /* Trasformando blade a datatable, renderizando en la funcion un btn dinamico*/
                {
                    "data": "id",
                    "render": function(data, type, row, meta) {
                        var editarbus =
                            '<button type="button" class="btn btn-primary btn-sm" ' +
                            'onclick = "editarBus(' + data + ')" >' +
                            '<i class="fas fa-edit"></i>' + '</button>';

                        var eliminarbus =
                            '<button type="button" class="btn btn-danger btn-sm" ' +
                            'onclick = "eliminarBus(' + data + ')" >' +
                            '<i class="fas fa-trash-alt"></i>' + '</button>';
                        return editarbus + eliminarbus;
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
    function getBusRequestConfig(form) {
        let id = document.getElementById('bus_id').value;
        let url;
        let method;
        let formData = new FormData(form);
        if (id && id > 0) {
            // UPDATE - Usamos PUT y agregamos el campo _method para Laravel
            url = `/bus/${id}`; // usa la ruta POST /productos/{id}
            method = 'POST'; // Siempre POST para FormData
            formData.append('_method', 'PUT'); // Laravel necesita esto para PUT
        } else {
            // CREATE - POST normal
            url = "{{ route('bus.store') }}"; // crea producto
            method = 'POST';
        }

        return { url, method, formData }; } // 🔹 Submit del formulario

        $('#formBus').submit(function(e) {
            e.preventDefault(); // evitar recarga de página
        let config = getBusRequestConfig(this);
        fetch(config.url, {
            method: config.method,
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: config.formData
        }).then(r => r.json()).then(res => {
                Swal.fire({
                    position: "top-end",
                    icon: res.success ? "success" : "error",
                    title: res.message ?? 'Error inesperado',
                    showConfirmButton: false,
                    timer: 1500
                });
                 if (res.success) {
                     this.reset(); // limpia el formulario
                     $('#tbl_buses').DataTable().ajax.reload(); // recarga datatable
                     bootstrap.Modal.getInstance(document.getElementById('modalBus')).hide(); // cierra modal
                     } }) .catch(() => { Swal.fire('Error', 'No se pudo procesar la petición', 'error'); }); }); 
</script>

<!-- Eliminar conductor -->
<script>
    function eliminarBus(id) {
        Swal.fire({
            title: '¿Eliminar bus?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/bus/destroy/${id}`, { //cambio el destroy en la ruta
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), // cambio la coma
                    }, //cambio coma y el body
                    body: JSON.stringify({_method: 'DELETE'}) // 🔥 O usar DELETE directo
                })
                .then(res => res.json())
                .then(() => {
                    Swal.fire('Eliminado', 'El bus fue eliminado', 'success');
                    $('#tbl_buses').DataTable().ajax.reload(null, false); // recarga solo la tabla, cambio null y false
                })
                .catch(() => {
                    Swal.fire('Error', 'No se pudo eliminar', 'error');
                });
            }
        });
    }
</script>

<!-- Editar conductor (Helper + Función editar) -->
<script>
     function llenarFormularioBus(data) {
         document.getElementById('bus_id').value = data.id ?? '';
         document.getElementById('matricula').value = data.matricula ?? '';
         document.getElementById('marca').value = data.marca ?? '';
         document.getElementById('modelo').value = data.modelo ?? '';
         document.getElementById('cap_asientos').value = data.cap_asientos ?? '';
         document.getElementById('tipo').value = data.tipo ?? '';
     }
    // 🔹 Función: obtiene el producto y abre el modal para editar 
    function editarBus(id) {
        fetch(`/bus/show/${id}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Usar helper para llenar campos
                    llenarFormularioBus(data);
                    // Abrir modal
                    var modal = new bootstrap.Modal(document.getElementById('modalBus'));
                    modal.show();
                 } else {
                     Swal.fire('Error', 'No se encontró el bus', 'error');
                 }
             })
             .catch(() => {
                 Swal.fire('Error', 'No se pudo cargar el conductor', 'error');
             });
    }
</script>
@stop