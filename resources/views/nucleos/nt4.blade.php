@extends('layouts.app')

@section('title', 'NT4 - Base de Datos y Eloquent')

@section('content')
    <div>
        <h2>Núcleo Temático 4: Modelos y Bases de Datos (Eloquent ORM)</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>1. Configuración y Migraciones</h3>
            <p>La conexión a la base de datos se configura en el archivo de entorno <code>.env</code>. Laravel soporta múltiples motores como MySQL, PostgreSQL o SQLite.</p>
            <p>Las <strong>Migraciones</strong> son un sistema de control de versiones para la base de datos. Nos permiten definir la estructura de las tablas mediante código PHP en lugar de sentencias SQL, facilitando el trabajo en equipo.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>2. Modelos Eloquent y Seguridad</h3>
            <p>Eloquent es el ORM (Object-Relational Mapper) por defecto de Laravel. Cada tabla de la base de datos tiene su correspondiente "Modelo" en PHP. Para proteger la base de datos de asignaciones masivas de datos malintencionadas, debemos declarar la propiedad <code>$fillable</code> en el modelo, especificando qué columnas pueden recibir datos desde un formulario.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>3. Relaciones, Seeders y Consultas</h3>
            <p><strong>Relaciones:</strong> Eloquent permite vincular tablas fácilmente usando métodos semánticos como <code>hasOne()</code> (uno a uno), <code>hasMany()</code> (uno a muchos) o <code>belongsTo()</code> (pertenece a).</p>
            <p><strong>Seeders y Factories:</strong> Son clases que nos permiten poblar automáticamente la base de datos con datos de prueba ficticios para acelerar el desarrollo.</p>
        </div>

        <div style="background-color: #fff; padding: 20px; border-radius: 10px; border: 3px solid var(--blue);">
            <h3 style="margin-top: 0; color: var(--blue);">Ejemplo Práctico: CRUD Simple con SQLite</h3>
            <p>Agrega un producto. Este formulario está conectado directamente a la base de datos que acabamos de migrar.</p>

            @if(session('exito_bd'))
                <div style="background-color: var(--yellow); color: var(--dark); padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; border: 2px solid var(--red);">
                    {{ session('exito_bd') }}
                </div>
            @endif

            <form action="{{ route('nt4.guardar') }}" method="POST" style="margin-bottom: 30px; border-bottom: 2px dashed #ccc; padding-bottom: 20px;">
                @csrf
                <div style="margin-bottom: 10px;">
                    <input type="text" name="nombre" placeholder="Nombre del objeto (ej. Sillón Luma)" required style="padding: 10px; width: 40%; font-family: 'Outfit', sans-serif;">
                    <input type="number" name="precio" placeholder="Precio en $" required style="padding: 10px; width: 20%; font-family: 'Outfit', sans-serif;">
                </div>
                <div style="margin-bottom: 10px;">
                    <textarea name="descripcion" placeholder="Breve descripción..." style="padding: 10px; width: 62%; font-family: 'Outfit', sans-serif; resize: vertical;"></textarea>
                </div>
                <button type="submit" style="background-color: var(--pink); color: #fff; padding: 10px 20px; border: 2px solid var(--dark); border-radius: 5px; font-family: 'Titan One', cursive; cursor: pointer;">
                    Guardar en Base de Datos
                </button>
            </form>

            <h4 style="font-family: 'Titan One', cursive; color: var(--red);">Registros Actuales en SQLite:</h4>
            
            @if(count($productos) > 0)
                <ul style="list-style-type: square;">
                    @foreach($productos as $producto)
                        <li style="margin-bottom: 10px;">
                            <strong>{{ $producto->nombre }}</strong> - ${{ $producto->precio }}
                            <br><span style="font-size: 0.9em; color: #666;">{{ $producto->descripcion }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p style="color: #888;"><em>La base de datos está vacía. Agrega tu primer producto arriba.</em></p>
            @endif

        </div>
    </div>
@endsection