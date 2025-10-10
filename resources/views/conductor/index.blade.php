@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>INDEX DEL CONDUCTOR</h1>
@stop

@section('content')
<div class="card-body">
    <div class="table-responsive">
        <!-- Botón que abre el modal -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalConductor">
            + Nuevo Conductor
        </button>
        <table id="tbl_conductores" class="table table-striped table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>CI</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Celular</th>
                    <th>Dirección</th>
                    <th>Correo Electrónico</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalConductor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Conductor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formConductor">
                @csrf {{-- 🔑 Laravel CSRF token --}}
                <!-- campo oculto para guardar el id -->
                <input type="hidden" id="conductor_id" name="conductor_id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="dni" class="form-label">CI</label>
                        <input type="text" class="form-control" id="dni" name="dni" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido" name="apellido" required>
                    </div>
                    <div class="mb-3">
                        <label for="celular" class="form-label">Celular</label>
                        <input type="number" class="form-control" id="celular" name="celular">
                    </div>
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo_electronico" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo_electronico" name="correo_electronico"
                            required>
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
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
@stop

@section('js')
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 (coloca notificaciones)-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>

<script>

    $(function() {
        $('#tbl_conductores').DataTable({
            ajax: "{{ route('conductor.data') }}",
            columns: [
                { data: 'id' },
                { data: 'dni' },
                { data: 'nombre' },
                { data: 'apellido' },
                { data: 'celular' },
                { data: 'direccion' },
                { data: 'correo_electronico' },
                /* Trasformando blade a datatable, renderizando en la funcion un btn dinamico*/
                {
                    "data": "id",
                    "render": function(data, type, row, meta) {
                        var editarconductor =
                            '<button type="button" class="btn btn-primary btn-sm" ' +
                            'onclick = "editarConductor(' + data + ')" >' +
                            '<i class="fas fa-edit"></i>' + '</button>';

                        var eliminarconductor =
                            '<button type="button" class="btn btn-danger btn-sm" ' +
                            'onclick = "eliminarConductor(' + data + ')" >' +
                            '<i class="fas fa-trash-alt"></i>' + '</button>';
                        return editarconductor + eliminarconductor;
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
    function getConductorRequestConfig(form) {
        let id = document.getElementById('conductor_id').value;
        let url;
        let method;
        let formData = new FormData(form);

        // Mostrar contenido del FormData para debug
        console.log('Contenido del FormData:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }
        
        if (id && id > 0) {
            // UPDATE - Usamos PUT y agregamos el campo _method para Laravel
            url = `/conductor/${id}`; // usa la ruta POST /productos/{id}
            method = 'POST'; // Siempre POST para FormData
            formData.append('_method', 'PUT'); // Laravel necesita esto para PUT
        } else {
            // CREATE - POST normal
            url = "{{ route('conductor.store') }}";
            method = 'POST';
        }
 
        return { url, method, formData };
    }
    
    // 🔹 Submit del formulario
    $('#formConductor').submit(function(e) {
        e.preventDefault(); // evitar recarga de página
        
        let config = getConductorRequestConfig(this);
        
        fetch(config.url, {
            method: config.method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: config.formData
        })
        .then(r => r.json()) //respuesta con los datos
        .then(res => { // 🔥 DEBUG console.log('Datos completos:', data);
                Swal.fire({
                position: "top-end",
                icon: res.success ? "success" : "error",
                title: res.message ?? 'Error inesperado',
                showConfirmButton: false,
                timer: 1500
            });

            // 🔥 LIMPIAR FORMULARIO
            if (res.success) {
                this.reset(); //limpia
                $('#tbl_conductores').DataTable().ajax.reload(); // recarga datatable
                bootstrap.Modal.getInstance(document.getElementById('modalConductor')).hide(); // cierra modal
            }
        })
        .catch((error) => {
            Swal.fire('Error', 'No se pudo procesar la petición', 'error');
        });
    }); 
</script>

<!-- Eliminar conductor -->
<script>
    function eliminarConductor(id) {
        Swal.fire({
            title: '¿Eliminar conductor?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/conductor/destroy/${id}`, { //cambio el destroy en la ruta
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), // cambio la coma
                    }, //cambio coma y el body
                    body: JSON.stringify({_method: 'DELETE'}) // 🔥 O usar DELETE directo
                })
                .then(res => res.json())
                .then(() => {
                    Swal.fire('Eliminado', 'El conductor fue eliminado', 'success');
                    $('#tbl_conductores').DataTable().ajax.reload(null, false); // recarga solo la tabla, cambio null y false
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
     function llenarFormularioConductor(data) {
         document.getElementById('conductor_id').value = data.id ?? '';
         document.getElementById('dni').value = data.dni ?? '';
         document.getElementById('nombre').value = data.nombre ?? '';
         document.getElementById('apellido').value = data.apellido ?? '';
         document.getElementById('celular').value = data.celular ?? '';
         document.getElementById('direccion').value = data.direccion ?? '';
         document.getElementById('correo_electronico').value = data.correo_electronico ?? '';
     }
    // 🔹 Función: obtiene el producto y abre el modal para editar 
    function editarConductor(id) {
        fetch(`/conductor/show/${id}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Usar helper para llenar campos
                    llenarFormularioConductor(data);
                    // Abrir modal
                    var modal = new bootstrap.Modal(document.getElementById('modalConductor'));
                    modal.show();
                 } else {
                     Swal.fire('Error', 'No se encontró el conductor', 'error');
                 }
             })
             .catch(() => {
                 Swal.fire('Error', 'No se pudo cargar el conductor', 'error');
             });
    }
</script>
@stop