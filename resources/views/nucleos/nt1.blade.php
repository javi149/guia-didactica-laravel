@extends('layouts.app')

@section('title', 'NT1 - Fundamentos')

@section('content')
    <style>
        /* Estilos especificos para el rediseño del NT1 */
        .cmd-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .cmd-btn {
            background-color: #fff;
            color: var(--blue);
            border: 2px solid var(--blue);
            padding: 10px 15px;
            border-radius: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 3px 3px 0px var(--blue);
        }

        .cmd-btn:hover, .cmd-btn.activo {
            background-color: var(--blue);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 5px 5px 0px var(--dark);
        }

        .retro-terminal {
            background-color: #1e1e1e;
            border: 3px solid var(--dark);
            border-radius: 10px;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
            min-height: 120px;
            box-shadow: inset 0px 0px 10px rgba(0,0,0,0.8);
            position: relative;
        }

        /* Simulacion de los botones de la ventana de terminal (estilo Mac viejo) */
        .terminal-header {
            position: absolute;
            top: 10px;
            left: 15px;
            display: flex;
            gap: 6px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .dot.red { background-color: #ff5f56; }
        .dot.yellow { background-color: #ffbd2e; }
        .dot.green { background-color: #27c93f; }

        .terminal-output {
            margin-top: 20px;
            color: #a6e22e; /* Verde fosforescente tipico de terminal */
            line-height: 1.5;
        }

        .output-comment {
            color: #888;
            font-style: italic;
            display: block;
            margin-top: 10px;
        }
    </style>

    <div>
        <h2>Núcleo Temático 1: Introducción a Laravel</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>Historia y Arquitectura</h3>
            <p><strong>Laravel</strong> fue creado por Taylor Otwell y lanzado en 2011. Nació para proporcionar una alternativa avanzada, incorporando características como autenticación y autorización integradas de forma nativa.</p>
            <p>Utiliza la arquitectura <strong>MVC (Modelo-Vista-Controlador)</strong>:</p>
            <ul>
                <li><strong>Modelo:</strong> Representa las estructuras de datos y la lógica de negocio.</li>
                <li><strong>Vista:</strong> Es la interfaz de usuario, procesada mediante plantillas Blade.</li>
                <li><strong>Controlador:</strong> Es el intermediario que procesa la petición del usuario.</li>
            </ul>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>Estructura de Directorios Principal</h3>
            <ul>
                <li><code>app/</code>: Contiene el código central de la aplicación.</li>
                <li><code>routes/</code>: Contiene las definiciones de rutas web y de API.</li>
                <li><code>resources/</code>: Contiene las vistas estáticas y recursos no compilados.</li>
            </ul>
        </div>

        <div style="background-color: var(--light-yellow); padding: 25px; border-radius: 15px; border: 3px solid var(--blue);">
            <h3 style="margin-top: 0; color: var(--blue);">Ejemplo Práctico: Consola Virtual Artisan</h3>
            <p>Presiona los botones para ejecutar comandos Artisan en esta máquina virtual y observa su comportamiento arquitectónico.</p>
            
            <div class="cmd-container" id="botonera">
                <button class="cmd-btn" onclick="ejecutarComando('serve', this)">php artisan serve</button>
                <button class="cmd-btn" onclick="ejecutarComando('controller', this)">make:controller</button>
                <button class="cmd-btn" onclick="ejecutarComando('migrate', this)">php artisan migrate</button>
                <button class="cmd-btn" onclick="ejecutarComando('model', this)">make:model</button>
            </div>

            <div class="retro-terminal">
                <div class="terminal-header">
                    <div class="dot red"></div>
                    <div class="dot yellow"></div>
                    <div class="dot green"></div>
                </div>
                <div id="consolaVirtual" class="terminal-output">
                    admin@laravel-guide:~$ Esperando orden...
                </div>
            </div>
        </div>
    </div>

    <script>
        function ejecutarComando(comando, elementoBoton) {
            // Remover la clase 'activo' de todos los botones
            const botones = document.querySelectorAll('.cmd-btn');
            botones.forEach(btn => btn.classList.remove('activo'));
            
            // Añadir la clase 'activo' al boton que se clickeó
            elementoBoton.classList.add('activo');

            const consola = document.getElementById('consolaVirtual');
            
            // Simulador de escritura y respuesta de consola
            if (comando === 'serve') {
                consola.innerHTML = `admin@laravel-guide:~$ php artisan serve<br>
                                     <span style="color: #66d9ef;">INFO</span> Server running on [http://127.0.0.1:8000].<br>
                                     <span class="output-comment"># Levanta el servidor de desarrollo local de PHP.</span>`;
            } else if (comando === 'controller') {
                consola.innerHTML = `admin@laravel-guide:~$ php artisan make:controller MiControlador<br>
                                     <span style="color: #66d9ef;">INFO</span> Controller [app/Http/Controllers/MiControlador.php] created successfully.<br>
                                     <span class="output-comment"># Genera un archivo con la clase controladora respetando el patron MVC.</span>`;
            } else if (comando === 'migrate') {
                consola.innerHTML = `admin@laravel-guide:~$ php artisan migrate<br>
                                     <span style="color: #66d9ef;">INFO</span> Running migrations.<br>
                                     2026_01_01_000000_create_users_table ........... <span style="color: #27c93f;">15ms DONE</span><br>
                                     <span class="output-comment"># Lee la carpeta /migrations y construye las tablas fisicas en la base de datos.</span>`;
            } else if (comando === 'model') {
                consola.innerHTML = `admin@laravel-guide:~$ php artisan make:model Producto -m<br>
                                     <span style="color: #66d9ef;">INFO</span> Model [app/Models/Producto.php] created successfully.<br>
                                     <span style="color: #66d9ef;">INFO</span> Migration [database/migrations/xxxx_create_productos_table.php] created successfully.<br>
                                     <span class="output-comment"># Crea la capa de logica de datos (ORM Eloquent) y su respectiva tabla.</span>`;
            }
        }
    </script>
@endsection