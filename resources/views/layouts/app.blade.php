<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía Laravel - @yield('title', 'Inicio')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700&family=Titan+One&display=swap" rel="stylesheet">

    <style>
        /* Variables CSS extraidas de la paleta retro que proporcionaste */
        :root {
            --blue: #00a0d6;
            --yellow: #ffe77e;
            --light-yellow: #fdf5b5;
            --pink: #fc8da1;
            --red: #e5362b;
            --dark: #2d2d2d;
        }

        body {
            background-color: var(--light-yellow);
            font-family: 'Outfit', sans-serif;
            color: var(--dark);
            margin: 0;
            padding: 0;
            /* Cuadricula de fondo para simular la textura retro */
            background-image: linear-gradient(var(--yellow) 1px, transparent 1px),
                              linear-gradient(90deg, var(--yellow) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        h1, h2, h3, .brand {
            font-family: 'Titan One', cursive;
            color: var(--red);
            font-weight: normal;
        }

        /* Contenedor para centrar la barra de navegacion flotante */
        .nav-wrapper {
            display: flex;
            justify-content: center;
            padding: 20px;
            margin-bottom: 10px;
        }

        /* Estilo pildora exterior (fondo rosado claro) */
        .navbar {
            background-color: #ffc4d1; 
            padding: 8px;
            display: flex;
            align-items: center;
            border-radius: 50px; 
            box-shadow: 4px 4px 0px var(--blue);
            border: 2px solid var(--red);
        }

        /* Enlaces interiores */
        .navbar a {
            color: var(--red); 
            text-decoration: none;
            font-weight: 700;
            padding: 10px 25px;
            border-radius: 40px; 
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        /* Estado activo o al pasar el mouse (fondo rojo, texto blanco) */
        .navbar a:hover, .navbar a.active-link {
            background-color: var(--red);
            color: #fff;
        }

        .navbar a:hover {
            color: var(--yellow);
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 8px 8px 0px var(--blue);
            border: 3px solid var(--blue);
        }

        /* Formateo global para el codigo que exige la rubrica */
        pre {
            background-color: var(--dark);
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            font-family: monospace;
        }
    </style>
</head>
<body>

    <div class="nav-wrapper">
        <nav class="navbar">
            <a href="/" class="{{ request()->is('/') ? 'active-link' : '' }}">Inicio</a>
            <a href="/nt1" class="{{ request()->is('nt1') ? 'active-link' : '' }}">NT1</a>
            <a href="/nt2" class="{{ request()->is('nt2') ? 'active-link' : '' }}">NT2</a>
            <a href="/nt3" class="{{ request()->is('nt3') ? 'active-link' : '' }}">NT3</a>
            <a href="/nt4" class="{{ request()->is('nt4') ? 'active-link' : '' }}">NT4</a>
            <a href="/nt5" class="{{ request()->is('nt5') ? 'active-link' : '' }}">NT5</a>
        </nav>
    </div>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>