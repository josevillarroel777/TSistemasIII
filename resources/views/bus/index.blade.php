@extends('adminlte::page')

@section('title', 'Buses')

@section('content_header')
<h1>BUSES</h1>
@stop

@section('content')
<div class="card-body">
    <div class="table-responsive">
        <!-- Botón que abre el modal -->
        <button class="btn btn-primary mb-3" onclick="nuevoBus()" data-bs-toggle="modal" data-bs-target="#modalBus">
            + Nuevo Bus
        </button>
        <table id="tbl_buses" class="table table-striped table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Numero Bus</th>
                    <th>Matricula</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Capasidad Asientos</th>
                    <th>Categoria</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalBus" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered"> <!-- modal-dialog-centered añadido por errro aria hiden -->
        <div class="modal-content">
            <div class="modal-header bg-primary text-white"> <!-- bg-primary text-white añadido aria hiden -->
                <h5 class="modal-title" >Agregar Bus</h5> <!-- id añadido aria headen -->
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formBus">
                <meta name="csrf-token" content="{{ csrf_token() }}">
                @csrf {{-- 🔑 Laravel CSRF token --}}
                <!-- campo oculto para guardar el id -->
                <input type="hidden" id="bus_id" name="bus_id" value="">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="numero_bus" class="form-label">Numero Bus</label>
                        <input type="number" class="form-control" id="numero_bus" name="numero_bus" required>
                    </div>
                    <div class="mb-3">
                        <label for="matricula" class="form-label">Matricula</label>
                        <input type="text" class="form-control" id="matricula" name="matricula" required>
                    </div>
                    <div class="mb-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" class="form-control" id="marca" name="marca" required>
                    </div>
                    <div class="mb-3">
                        <label for="modelo" class="form-label">modelo</label>
                        <input type="text" class="form-control" id="modelo" name="modelo" required>
                    </div>
                    <div class="mb-3">
                        <label for="cantidad_asientos" class="form-label">cap_asientos</label>
                        <input type="number" class="form-control" id="cantidad_asientos" name="cantidad_asientos" required>
                    </div>
                    <div class="mb-3">
                        <label for="categoria" class="form-label">categoria</label>
                        <input type="text" class="form-control" id="categoria" name="categoria" required>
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
<!-- jQuery DEBE ir PRIMERO -->
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<!-- Bootstrap JS Bundle (incluye Popper)-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<!-- SweetAlert2 (coloca notificaciones)-->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Fix global para el problema aria-hidden
document.addEventListener('DOMContentLoaded', function() {
    // Función para cerrar modal correctamente
    window.cerrarModal = function() {
        const modal = document.getElementById('modalBus');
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
    const modalElement = document.getElementById('modalBus');
    
    if (wrapper) {
        wrapper.removeAttribute('aria-hidden');
        observer.observe(wrapper, {
            attributes: true });
    }
    
    if (modalElement) {
        observer.observe(modalElement, { attributes: true });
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

<script>
/* DATATABLE */
let table; // Definir variable global
    $(function() {
        $('#tbl_buses').DataTable({
            ajax: "{{ route('bus.data') }}", //obtiene datos del servidor mediante ajax
            columns: [ 
                { data: 'id' },
                { data: 'num_bus' },
                { data: 'matricula' },
                { data: 'marca' },
                { data: 'modelo' },
                { data: 'cap_asientos' },
                { data: 'categoria' },
                //Campos == DB del select en funcion data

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
            language: { // Traduce la tabla al español
                url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            }
        });
    });

// CREATE y UPDATE JSON Conductor
    // 🔹 Helper: funcion que decide si es CREATE o UPDATE
    function getBusRequestConfig(form) {
        // Usar FormData directamente para obtener el ID
    const formData = new FormData(form);
    const id = formData.get('bus_id') || ''; // Mejor que document.getElementById
    
    console.log('🔍 ID obtenido del formulario:', id);

        /* let id = document.getElementById('terminal_id').value; */
        let url;
        let method;
       /*  let formData = new FormData(form); */ // objeto de JavaScript que permite construir pares clave-valor para enviar todos los datos de form html al servidor

        /* ---- Mostrar contenido del FormData para debug ----
        console.log('Contenido del FormData:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        } */
        
        if (id && id !== '' && id !== '0') {
            // UPDATE - Usamos PUT y agregamos el campo _method para Laravel
            url = `/bus/${id}`; 
            method = 'POST'; // Siempre POST para FormData por limitaciones HTML
            formData.append('_method', 'PUT'); // Laravel necesita esto para tratar el post como PUT y usar la ruta update, Agrega un nuevo campo al FormData.
            console.log('📝 Modo: UPDATE');
        } else {
            // CREATE - POST normal
            url = "{{ route('bus.store') }}";
            method = 'POST';
            console.log('📝 Modo: CREATE');
        }
 
        return { url, method, formData }; // A dónde enviar|Cómo enviar|Qué enviar
    }
    
    // 🔹 Submit (envio) del formulario
    $('#formBus').submit(function(e) {
        e.preventDefault(); // evitar recarga de página

        // 1. FIX: Remover aria-hidden del wrapper SIEMPRE
    document.querySelectorAll('[aria-hidden="true"]').forEach(el => {
        el.removeAttribute('aria-hidden');
        console.log('✅ Removido aria-hidden de:', el.className);
    });
    // 2. Obtener configuración
    const config = getBusRequestConfig(this);
        /* let config = getTerminalRequestConfig(this);  *///Llama a una función que devuelve un objeto con la configuración para la petición. {url: 'http://localhost:8000/terminal', method: 'POST', formData: FormData}
     /* fetch es Una función de JavaScript para hacer peticiones HTTP (como AJAX).Envía una petición al servidor y devuelve una promesa.
     como decir: "Oye servidor, toma estos datos y respóndeme" con el then Es como: "Haz esto, Y LUEGO haz esto otro */   

    console.log('📤 Enviando a:', config.url);
    console.log('📤 Método:', config.method);

  

        fetch(config.url, {
            method: config.method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,  //token de proteccion de laravel
                'Accept': 'application/json'
                } ,
            body: config.formData
        })
        //.then(r => r.json()) //respuesta con los datos DESPUÉS: Cuando responda el servidor convierte respuesta a JSON
        .then(response => {
        console.log('📥 Status respuesta:', response.status);
        return response.json();
        })
        .then(res => { // DESPUÉS: Cuando se convierta a JSON (DEBUG console.log('Datos completos:', data);)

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
                // 4. Cerrar modal ANTES de resetear
            const modalElement = document.getElementById('modalBus');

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
        if ($.fn.DataTable.isDataTable('#tbl_buses')) {
            $('#tbl_buses').DataTable().ajax.reload(null, false);
        }
        console.log('✅ Tabla recargada');
    }, 300);
        }
    })
        .catch((error) => {
        console.error('❌ Error en fetch:', error);
        Swal.fire('Error', 'No se pudo procesar la petición: ' + error.message, 'error');
    })
    .finally(() => {
        console.log('=== FIN ENVÍO FORMULARIO ===');
    });
});
</script>


<script>
/* Editar conductor (Helper + Función editar) */

     function llenarFormularioBus(data) {
         document.getElementById('bus_id').value = data.id ?? '';
         document.getElementById('numero_bus').value = data.num_bus ?? '';
         document.getElementById('matricula').value = data.matricula ?? '';
         document.getElementById('marca').value = data.marca ?? '';
         document.getElementById('modelo').value = data.modelo ?? '';
         document.getElementById('cantidad_asientos').value = data.cap_asientos ?? '';
         document.getElementById('categoria').value = data.categoria ?? '';
         console.log('📝 Formulario llenado. ID:', data.id, 'Nombre:', data.nombre);
     }
    // 🔹 Función: obtiene el id de DB del datatable y abre el modal para editar 
    function editarBus(id) {
        fetch(`/bus/show/${id}`) //funcion show hace un select obtiene un json fomato data.db
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Usar helper para llenar campos
                    llenarFormularioBus(data); //envia la data.db al helper

                    // Abrir modal usando Bootstrap 5 nativo
                const modalElement = document.getElementById('modalBus');
                let modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (!modalInstance) {
                    modalInstance = new bootstrap.Modal(modalElement);
                }
                modalInstance.show();

                 } else {
                Swal.fire('Error', 'No se encontró el bus', 'error');
            }
        })
        .catch((error) => {
            console.error(error);
            Swal.fire('Error', 'No se pudo cargar el bus', 'error');
        });
    }
</script>

<script>
/* ELIMINAR TERMINAL */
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
                    Swal.fire('Eliminado', 'El bus fue eliminada', 'success');
                    $('#tbl_buses').DataTable().ajax.reload(null, false); // recarga solo la tabla, cambio null y false
                })
                .catch(() => {
                    Swal.fire('Error', 'No se pudo eliminar', 'error');
                });
            }
        });
    }
</script>

<script>
    function nuevoBus() {
    document.getElementById('formBus').reset(); // Limpiar campos
    document.getElementById('bus_id').value = ''; // Limpiar ID explícitamente
    $(".modal-title").text("Agregar Bus"); // Restaurar título
    
    const modalElement = document.getElementById('modalBus');
    let modalInstance = bootstrap.Modal.getInstance(modalElement);
    if (!modalInstance) {
        modalInstance = new bootstrap.Modal(modalElement);
    }
    modalInstance.show();
}
</script>
@stop