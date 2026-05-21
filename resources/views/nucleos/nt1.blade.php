@extends('layouts.app')

@section('title', 'NT1 - Fundamentos')

@section('content')
    <div>
        <h2>Núcleo Temático 1: Introducción a Laravel</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>Historia y Arquitectura</h3>
            <p><strong>Laravel</strong> fue creado por Taylor Otwell y su primera versión se lanzó en 2011. Nació con el objetivo de proporcionar una alternativa más avanzada a otros frameworks de la época, incorporando características como autenticación y autorización integradas.</p>
            <p>Utiliza la arquitectura <strong>MVC (Modelo-Vista-Controlador)</strong>:</p>
            <ul>
                <li><strong>Modelo:</strong> Representa las estructuras de datos y la lógica de negocio (interactúa con la Base de Datos).</li>
                <li><strong>Vista:</strong> Es la interfaz de usuario (el HTML que ve el cliente).</li>
                <li><strong>Controlador:</strong> Es el intermediario que procesa la petición del usuario, pide datos al Modelo y se los entrega a la Vista.</li>
            </ul>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>Estructura de Directorios Principal</h3>
            <ul>
                <li><code>app/</code>: Contiene el código central de la aplicación (Modelos, Controladores).</li>
                <li><code>routes/</code>: Contiene todas las definiciones de rutas (web.php).</li>
                <li><code>resources/</code>: Contiene las vistas (Blade) y los recursos no compilados (CSS, JS).</li>
            </ul>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>Comandos Artisan y Composer</h3>
            <p><strong>Composer</strong> es el gestor de dependencias de PHP, esencial para instalar Laravel y sus paquetes. <strong>Artisan</strong> es la interfaz de línea de comandos incluida con Laravel.</p>
            <pre>
// Iniciar el servidor local
php artisan serve

// Crear un nuevo controlador
php artisan make:controller NombreControlador
            </pre>
        </div>

        <div style="background-color: var(--pink); padding: 20px; border-radius: 10px; border: 3px solid var(--blue);">
            <h3 style="color: white; margin-top: 0;">Ejemplo Práctico: Visualizador de Artisan</h3>
            <p style="color: white;">Selecciona un comando para ver qué hace en la consola virtual.</p>
            
            <select id="artisanSelect" onchange="mostrarComando()" style="padding: 10px; width: 100%; border-radius: 5px; font-family: 'Outfit', sans-serif;">
                <option value="">-- Elige un comando --</option>
                <option value="serve">php artisan serve</option>
                <option value="controller">php artisan make:controller</option>
                <option value="migrate">php artisan migrate</option>
            </select>

            <div id="consolaVirtual" style="background-color: var(--dark); color: #a6e22e; padding: 15px; margin-top: 15px; border-radius: 5px; font-family: monospace; min-height: 50px;">
                > Esperando ejecución...
            </div>
        </div>
    </div>

    <script>
        function mostrarComando() {
            const selector = document.getElementById('artisanSelect');
            const consola = document.getElementById('consolaVirtual');
            
            if (selector.value === 'serve') {
                consola.innerHTML = "> INFO  Server running on [http://127.0.0.1:8000].<br><span style='color: #fff;'>Levanta el servidor de desarrollo local.</span>";
            } else if (selector.value === 'controller') {
                consola.innerHTML = "> INFO  Controller created successfully.<br><span style='color: #fff;'>Genera un archivo base para un nuevo controlador.</span>";
            } else if (selector.value === 'migrate') {
                consola.innerHTML = "> INFO  Running migrations.<br><span style='color: #fff;'>Ejecuta los scripts que crean las tablas en la base de datos.</span>";
            } else {
                consola.innerHTML = "> Esperando ejecución...";
            }
        }
    </script>
@endsection