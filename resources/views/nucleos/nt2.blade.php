@extends('layouts.app')

@section('title', 'NT2 - Rutas y Controladores')

@section('content')
    <div>
        <h2>Núcleo Temático 2: Rutas y Controladores</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>1. Tipos de Rutas HTTP</h3>
            <p>En Laravel, el archivo <code>web.php</code> actúa como el enrutador principal de la aplicación. Define qué debe responder el servidor ante diferentes verbos HTTP:</p>
            <pre>
// GET: Solicita datos (ej. cargar una vista)
Route::get('/usuarios', [UserController::class, 'index']);

// POST: Envia datos nuevos al servidor (ej. guardar un formulario)
Route::post('/usuarios', [UserController::class, 'store']);

// PUT/PATCH: Actualiza un registro existente
Route::put('/usuarios/{id}', [UserController::class, 'update']);

// DELETE: Elimina un registro
Route::delete('/usuarios/{id}', [UserController::class, 'destroy']);
            </pre>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>2. Rutas con Parámetros</h3>
            <p>Podemos capturar fragmentos de la URL pasando parámetros entre llaves. También pueden ser opcionales agregando un signo de interrogación.</p>
            <pre>
// Ruta con parametro obligatorio
Route::get('/post/{id}', function ($id) { ... });

// Ruta con parametro opcional (requiere un valor por defecto)
Route::get('/filtro/{categoria?}', function ($categoria = 'todas') { ... });
            </pre>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>3. Controladores y Middlewares</h3>
            <p><strong>Controladores:</strong> Agrupan la lógica de procesamiento de peticiones. Un controlador "RESTful" es aquel que contiene los métodos estándar para un CRUD completo (index, create, store, show, edit, update, destroy).</p>
            <p><strong>Middleware:</strong> Son capas intermedias que filtran las peticiones HTTP antes de que lleguen a la aplicación. Se usan comúnmente para verificar autenticación o permisos.</p>
        </div>

        <div style="background-color: #fff; padding: 20px; border-radius: 10px; border: 3px solid var(--blue);">
            <h3 style="margin-top: 0;">Ejemplo Práctico: Simulador de Filtro Middleware</h3>
            <p>Envía una petición POST. El controlador evaluará la palabra y decidirá si la petición es aceptada o rechazada.</p>
            <p><strong>Pista:</strong> La palabra clave es <code>laravel</code>.</p>

            @if(session('mensaje_exito'))
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold;">
                    {{ session('mensaje_exito') }}
                </div>
            @endif

            @if(session('mensaje_error'))
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold;">
                    {{ session('mensaje_error') }}
                </div>
            @endif

            <form action="{{ route('nt2.procesar') }}" method="POST" style="margin-top: 15px;">
                @csrf <input type="text" name="palabra_clave" placeholder="Ingresa la palabra clave..." required style="padding: 10px; border-radius: 5px; border: 1px solid #ccc; width: 60%; font-family: 'Outfit', sans-serif;">
                
                <button type="submit" style="background-color: var(--blue); color: #fff; padding: 10px 20px; border: none; border-radius: 5px; font-family: 'Titan One', cursive; cursor: pointer; margin-left: 10px;">
                    Verificar Acceso
                </button>
            </form>
        </div>
    </div>
@endsection