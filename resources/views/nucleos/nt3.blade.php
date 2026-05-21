@extends('layouts.app')

@section('title', 'NT3 - Vistas y Blade')

@section('content')
    <div>
        <h2>Núcleo Temático 3: Vistas y Blade Templates</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>1. El Motor de Plantillas Blade</h3>
            <p>Blade es el motor de plantillas proporcionado por Laravel. A diferencia de otros motores, Blade no restringe el uso de código PHP plano, pero proporciona directivas limpias para las estructuras de control comunes.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>2. Directivas Principales</h3>
            <p>Las directivas nos permiten manipular el HTML sin escribir etiquetas de PHP engorrosas.</p>
            <pre>
// Condicionales
@@if(count($usuarios) > 0)
    &lt;p&gt;Hay usuarios registrados.&lt;/p&gt;
@@else
    &lt;p&gt;No hay usuarios.&lt;/p&gt;
@@endif

// Ciclos (Usamos la arroba antes de las llaves para que Blade no lo ejecute como variable)
@@foreach($usuarios as $usuario)
    &lt;li&gt;@{{ $usuario->nombre }}&lt;/li&gt;
@@endforeach
            </pre>
        </div>

        <div style="background-color: var(--light-yellow); padding: 20px; border-radius: 10px; border: 3px solid var(--pink);">
            <h3 style="margin-top: 0; color: var(--pink);">Ejemplo Práctico: Iteración de Datos</h3>
            <p>La siguiente lista no está escrita en HTML estático. Los datos fueron enviados desde el controlador como un arreglo, y Blade los está dibujando usando la directiva foreach.</p>
            
            <ul style="font-size: 1.1rem; line-height: 1.8;">
                @foreach($conceptosBlade as $concepto)
                    <li><strong>Concepto renderizado:</strong> {{ $concepto }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection