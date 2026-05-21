@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <style>
        /* Encabezado principal del Home */
        .home-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 20px;
        }

        .home-header p {
            font-size: 1.2rem;
            color: #555;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Contenedor Grid para las tarjetas */
        .nt-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px 0;
        }

        /* Estilo base de la tarjeta inspirada en la referencia */
        .nt-card {
            border: 3px solid var(--dark);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        /* Efecto hover: la tarjeta se eleva ligeramente */
        .nt-card:hover {
            transform: translateY(-8px);
        }

        /* Variaciones de color para cada tarjeta */
        .card-yellow {
            background-color: #fffbf0;
            box-shadow: 8px 8px 0px var(--blue);
        }
        
        .card-blue {
            background-color: #e6f7ff;
            box-shadow: 8px 8px 0px var(--pink);
        }

        .card-pink {
            background-color: #fff0f3;
            box-shadow: 8px 8px 0px var(--red);
        }

        /* Elementos internos de la tarjeta */
        .nt-number {
            font-family: 'Titan One', cursive;
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 10px;
            background-color: #fff;
            border: 3px solid var(--dark);
            border-radius: 50%;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nt-title {
            font-family: 'Titan One', cursive;
            color: var(--dark);
            font-size: 1.4rem;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .nt-desc {
            font-family: 'Outfit', sans-serif;
            color: #444;
            font-size: 1rem;
            margin-bottom: 25px;
            flex-grow: 1; /* Permite que el boton siempre quede al fondo */
        }

        /* Boton estilo pildora de la imagen de referencia */
        .nt-btn {
            display: inline-block;
            background-color: var(--red);
            color: #fff;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            border: 2px solid var(--dark);
            transition: background-color 0.2s, color 0.2s;
            width: max-content;
        }

        .nt-btn:hover {
            background-color: var(--dark);
            color: var(--yellow);
        }
    </style>

    <div class="home-header">
        <h1>Guía de Estudio: Laravel</h1>
        <p>Explora los cinco núcleos fundamentales del desarrollo web backend. Selecciona un módulo para acceder a la teoría detallada y los ejemplos interactivos.</p>
    </div>

    <div class="nt-grid">
        
        <div class="nt-card card-yellow">
            <div class="nt-number">01</div>
            <div class="nt-title">Fundamentos y Arquitectura</div>
            <div class="nt-desc">Descubre la historia de Laravel, el patrón MVC, la estructura de directorios y domina la consola Artisan.</div>
            <a href="{{ route('nt1') }}" class="nt-btn">Explorar Módulo</a>
        </div>

        <div class="nt-card card-blue">
            <div class="nt-number">02</div>
            <div class="nt-title">Rutas y Controladores</div>
            <div class="nt-desc">Aprende a gestionar peticiones HTTP, capturar parámetros y proteger accesos utilizando Middlewares.</div>
            <a href="{{ route('nt2') }}" class="nt-btn">Explorar Módulo</a>
        </div>

        <div class="nt-card card-pink">
            <div class="nt-number">03</div>
            <div class="nt-title">Vistas y Motor Blade</div>
            <div class="nt-desc">Domina el motor de plantillas de Laravel para crear interfaces dinámicas, heredar layouts y usar directivas.</div>
            <a href="{{ route('nt3') }}" class="nt-btn">Explorar Módulo</a>
        </div>

        <div class="nt-card card-blue">
            <div class="nt-number">04</div>
            <div class="nt-title">Bases de Datos y Eloquent</div>
            <div class="nt-desc">Conecta tu aplicación a SQLite, crea tablas con migraciones y manipula datos usando el ORM Eloquent.</div>
            <a href="{{ route('nt4') }}" class="nt-btn">Explorar Módulo</a>
        </div>

        <div class="nt-card card-yellow">
            <div class="nt-number">05</div>
            <div class="nt-title">Formularios y Validaciones</div>
            <div class="nt-desc">Asegura tu aplicación auditando la entrada de usuarios mediante Form Requests y protección CSRF.</div>
            <a href="{{ route('nt5') }}" class="nt-btn">Explorar Módulo</a>
        </div>

    </div>
@endsection