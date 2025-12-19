@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>CONDUCTORES</h1>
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
                    <th>Numero Licencia</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Celular</th>
                    <th>Domicilio</th>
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
                    <!-- RADIO BUTTONS PARA LOS DOS CASOS -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo_registro"
                                id="asignar_bus" value="asignar" checked>
                            <label class="form-check-label" for="asignar_bus">
                                🚌 Conductor nuevo a bus existente
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="tipo_registro"
                                id="nuevo_bus" value="nuevo">
                            <label class="form-check-label" for="nuevo_bus">
                                🚗 Conductor con su propio bus
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="ci_conductor" class="form-label">CI</label>
                        <input type="text" class="form-control" id="ci_conductor" name="ci_conductor" required>
                    </div>
                    <div class="mb-3">
                        <label for="num_licencia" class="form-label">Numero Licencia</label>
                        <input type="text" class="form-control" id="num_licencia" name="num_licencia" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_conductor" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre_conductor" name="nombre_conductor" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido_conductor" class="form-label">Apellido</label>
                        <input type="text" class="form-control" id="apellido_conductor" name="apellido_conductor" required>
                    </div>
                    <div class="mb-3">
                        <label for="celular_conductor" class="form-label">Celular</label>
                        <input type="number" class="form-control" id="celular_conductor" name="celular_conductor">
                    </div>
                    <div class="mb-3">
                        <label for="domicilio" class="form-label">Domicilio</label>
                        <input type="text" class="form-control" id="domicilio" name="domicilio" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo_conductor" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo_conductor" name="correo_conductor"
                            required>
                    </div>

                    <!-- SELECT BUS EXISTENTE (solo para Caso A) -->
                    <div id="select_bus_existente">
                        <label for="bus_id_existente" class="form-label">Seleccionar Bus (sin conductor)</label>
                        <select class="form-control" id="bus_id_existente" name="bus_id_existente">
                            <option value="">Cargando buses disponibles...</option>
                        </select>
                        <small class="text-muted">Buses de la empresa sin conductor asignado</small>
                    </div>
                    <!-- FORMULARIO BUS NUEVO (solo para Caso B) -->
                    <div id="form_bus_nuevo" style="display: none;">
                        <hr>
                        <h6>Datos del Bus (Propiedad del conductor)</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="num_bus" class="form-label">Número Bus *</label>
                                <input type="number" class="form-control" id="num_bus" name="num_bus">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="matricula" class="form-label">Matrícula *</label>
                                <input type="text" class="form-control" id="matricula" name="matricula">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="marca" class="form-label">Marca *</label>
                                <input type="text" class="form-control" id="marca" name="marca">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modelo" class="form-label">Modelo</label>
                                <input type="text" class="form-control" id="modelo" name="modelo">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cap_asientos" class="form-label">Capacidad *</label>
                                <input type="number" class="form-control" id="cap_asientos" name="cap_asientos">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="categoria" class="form-label">Categoría *</label>
                                <select class="form-control" id="categoria" name="categoria">
                                    <option value="Turismo">Turismo</option>
                                    <option value="Ejecutivo">Ejecutivo</option>
                                    <option value="VIP">VIP</option>
                                </select>
                            </div>
                        </div>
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

<!-- DATATABLE -->
<script>
    $(function() {
        // Inicio Cargar conductores disponibles cuando se abre la modal
        $('#modalBus').on('show.bs.modal', function() {
            cargarConductoresDisponibles();
        });

        // Alternar entre conductor existente y nuevo
        // Alternar entre los dos casos
        //Inicio funcion de botones check
        $('input[name="tipo_registro"]').change(function() {
            if ($(this).val() === 'asignar') {
                // Caso A: Asignar a bus existente
                $('#select_bus_existente').show();
                $('#form_bus_nuevo').hide();
                // Hacer required el select de bus
                $('#bus_id_existente').prop('required', true);
                // Quitar required de los campos de bus nuevo
                $('#num_bus, #matricula, #marca, #cap_asientos, #categoria').prop('required', false);
            } else {
                // Caso B: Nuevo bus
                $('#select_bus_existente').hide();
                $('#form_bus_nuevo').show();
                // Quitar required del select
                $('#bus_id_existente').prop('required', false);
                // Hacer required los campos de bus nuevo
                $('#num_bus, #matricula, #marca, #cap_asientos, #categoria').prop('required', true);
            }
        });
        // Fin funcion botones check
        // Fin Cargar conductores disponibles

        //DATATABLE registros de la db
        $('#tbl_conductores').DataTable({
            ajax: "{{ route('conductor.data') }}", //obtiene datos del servidor mediante ajax
            columns: [{
                    data: 'id'
                },
                {
                    data: 'dni'
                },
                {
                    data: 'num_licencia'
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
                    data: 'domicilio'
                },
                {
                    data: 'correo_electronico'
                },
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
            language: { // Traduce la tabla al español
                url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            }
        });
    });

     //MODIFICACION INICIO Cuando se abre la modal
    $('#modalBus').on('show.bs.modal', function() {
        cargarBusesDisponibles();
    });//MODIFICACION FIN

    // Inicio Cargar buses disponibles (sin conductor)
    function cargarBusesDisponibles() {
        fetch("{{ route('buses.disponibles') }}")
            .then(res => res.json())
            .then(data => {
                let select = $('#bus_id_existente');
                select.empty().append('<option value="">Seleccione un bus</option>');
                
                if (data.length > 0) {
                    data.forEach(bus => {
                        select.append(
                            `<option value="${bus.id}">
                                Bus #${bus.num_bus} - ${bus.matricula} (${bus.categoria})
                            </option>`
                        );
                    });
                } else {
                    select.append('<option value="">No hay buses disponibles</option>');
                }
            });
    }
    //Fin Cargar buses disponibles

    // INICIO FUNCIÓN PARA CARGAR CONDUCTORES DISPONIBLES
    function cargarConductoresDisponibles() {
        fetch("{{ route('conductores.disponibles') }}")
            .then(res => res.json())
            .then(data => {
                let select = document.getElementById('fkid_conductor');
                select.innerHTML = '<option value="">Seleccione un conductor</option>';

                if (data.length > 0) {
                    data.forEach(conductor => {
                        let option = document.createElement('option');
                        option.value = conductor.id;
                        option.textContent = `${conductor.nombre} ${conductor.apellido} (${conductor.dni}) - Lic: ${conductor.num_licencia}`;
                        select.appendChild(option);
                    });
                } else {
                    select.innerHTML = '<option value="">No hay conductores disponibles</option>';
                }
            })
            .catch(error => {
                console.error('Error cargando conductores:', error);
            });
    }
    //Fin de funcion cargarConductoresDisponibles

    // CREATE y UPDATE JSON Conductor
    // Helper: funcion que decide si es CREATE o UPDATE
    function getConductorRequestConfig(form) {
        let id = document.getElementById('conductor_id').value;
        let url;
        let method;
        let formData = new FormData(form); // objeto de JavaScript que permite construir pares clave-valor para enviar todos los datos de form html al servidor

        /* ---- Mostrar contenido del FormData para debug ----
        console.log('Contenido del FormData:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        } */
       //INICIO PARTE IA CREAR UN CONDUCTOR
       // Si es conductor nuevo, agregamos todos los datos del conductor al formData
        if (document.getElementById('conductor_nuevo').checked) {
            // Quitamos el fkid_conductor si estamos creando uno nuevo
            formData.delete('fkid_conductor');
        }
        //FIn PARTE IA CREAR UN CONDUCTOR

        if (id && id > 0) {
            // UPDATE - Usamos PUT y agregamos el campo _method para Laravel
            url = `/conductor/${id}`;
            method = 'POST'; // Siempre POST para FormData por limitaciones HTML
            formData.append('_method', 'PUT'); // Laravel necesita esto para tratar el post como PUT y usar la ruta update, Agrega un nuevo campo al FormData.
        } else {
            // CREATE - POST normal
            url = "{{ route('conductor.store') }}";
            method = 'POST';
        }

        return {
            url,
            method,
            formData
        }; // A dónde enviar|Cómo enviar|Qué enviar
    }

    // Submit (envio) del formulario
    $('#formConductor').submit(function(e) {
        e.preventDefault(); // evitar recarga de página
        let config = getConductorRequestConfig(this); //Llama a una función que devuelve un objeto con la configuración para la petición.
        /* fetch es Una función de JavaScript para hacer peticiones HTTP (como AJAX).Envía una petición al servidor y devuelve una promesa.
        como decir: "Oye servidor, toma estos datos y respóndeme" con el then Es como: "Haz esto, Y LUEGO haz esto otro */
        fetch(config.url, {
                method: config.method,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }, //token de proteccion de laravel
                body: config.formData
            })
            .then(r => r.json()) //respuesta con los datos DESPUÉS: Cuando responda el servidor convierte respuesta a JSON
            .then(res => { // DESPUÉS: Cuando se convierta a JSON (DEBUG console.log('Datos completos:', data);)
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
                    $('#tbl_conductores').DataTable().ajax.reload(); // recarga datatable de nombre tbl_conductores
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
                        body: JSON.stringify({
                            _method: 'DELETE'
                        }) // 🔥 O usar DELETE directo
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
        document.getElementById('ci_conductor').value = data.ci_conductor ?? '';
        document.getElementById('num_licencia').value = data.num_licencia ?? '';
        document.getElementById('nombre_conductor').value = data.nombre_conductor ?? '';
        document.getElementById('apellido_conductor').value = data.apellido_conductor ?? '';
        document.getElementById('celular_conductor').value = data.celular_conductor ?? '';
        document.getElementById('domicilio').value = data.domicilio ?? '';
        document.getElementById('correo_conductor').value = data.correo_conductor ?? '';

        //INICIO MODIFICACION DEL HELPER Manejar conductor existente
        document.getElementById('conductor_existente').checked = true;
        $('#select_conductor_existente').show();
        $('#form_nuevo_conductor').hide();

        // Si hay conductor asignado, seleccionarlo en el select
        if (data.fkid_conductor) {
            // Esperar a que se carguen los conductores
            setTimeout(() => {
                document.getElementById('fkid_conductor').value = data.fkid_conductor;
            }, 500);
        }
        //FIN MODIFICACION DEL HELPER 
    }
    // Función: obtiene el producto y abre el modal para editar 
    function editarConductor(id) {
        fetch(`/conductor/show/${id}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Usar helper para llenar campos
                    llenarFormularioConductor(data);
                    // Abrir modal
                    // Cargar conductores antes de mostrar la modal
                    cargarConductoresDisponibles().then(() => { // LINEA MODIFICADA
                    var modal = new bootstrap.Modal(document.getElementById('modalConductor'));
                    modal.show();
                    // Cambiar título
                        document.getElementById('modalTitle').textContent = 'Editar Bus';}); //LINEA MODIFICADA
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