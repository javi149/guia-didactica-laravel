@extends('layouts.app')

@section('title', 'NT5 - Formularios y Validaciones')

@section('content')
    <div>
        <h2>Núcleo Temático 5: Formularios y Validaciones</h2>
        
        <div style="margin-bottom: 30px;">
            <h3>1. Protección CSRF y Validaciones</h3>
            <p>Todo formulario POST en Laravel debe incluir la directiva <code>@@csrf</code> (Cross-Site Request Forgery) para generar un token de seguridad que impide peticiones falsificadas desde otros sitios web.</p>
            <p>La validación asegura que los datos ingresados cumplan con las reglas de negocio antes de tocar la base de datos. Reglas comunes incluyen <code>required</code>, <code>email</code>, <code>unique</code> y <code>confirmed</code>.</p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3>2. Form Request Objects</h3>
            <p>Para no saturar el Controlador con lógica de validación, Laravel usa los <strong>Form Requests</strong>. Son clases independientes que encapsulan las reglas de validación y la autorización. Si la validación falla, el Form Request redirige automáticamente al usuario a la página anterior cargando los mensajes de error en la sesión.</p>
        </div>

        <div style="background-color: #fff; padding: 20px; border-radius: 10px; border: 3px solid var(--pink);">
            <h3 style="margin-top: 0; color: var(--pink);">Ejemplo Práctico: Registro con Validación Estricta</h3>
            <p>Intenta enviar el formulario en blanco, poner un correo inválido o contraseñas que no coincidan para disparar los mensajes de error.</p>

            @if(session('exito_registro'))
                <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; border: 2px solid #c3e6cb;">
                    {{ session('exito_registro') }}
                </div>
            @endif

            <form action="{{ route('nt5.registrar') }}" method="POST" style="margin-top: 20px;">
                @csrf
                
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Nombre:</label>
                    <input type="text" name="name" value="{{ old('name') }}" style="padding: 10px; width: 60%; font-family: 'Outfit', sans-serif; border: 1px solid #ccc; border-radius: 5px;">
                    @error('name')
                        <div style="color: var(--red); font-size: 0.9rem; margin-top: 5px; font-weight: bold;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Correo Electrónico:</label>
                    <input type="text" name="email" value="{{ old('email') }}" style="padding: 10px; width: 60%; font-family: 'Outfit', sans-serif; border: 1px solid #ccc; border-radius: 5px;">
                    @error('email')
                        <div style="color: var(--red); font-size: 0.9rem; margin-top: 5px; font-weight: bold;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Contraseña:</label>
                    <input type="password" name="password" style="padding: 10px; width: 60%; font-family: 'Outfit', sans-serif; border: 1px solid #ccc; border-radius: 5px;">
                    @error('password')
                        <div style="color: var(--red); font-size: 0.9rem; margin-top: 5px; font-weight: bold;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 5px;">Confirmar Contraseña:</label>
                    <input type="password" name="password_confirmation" style="padding: 10px; width: 60%; font-family: 'Outfit', sans-serif; border: 1px solid #ccc; border-radius: 5px;">
                </div>

                <button type="submit" style="background-color: var(--pink); color: #fff; padding: 10px 20px; border: 2px solid var(--dark); border-radius: 5px; font-family: 'Titan One', cursive; cursor: pointer;">
                    Registrar Usuario
                </button>
            </form>
        </div>
    </div>
@endsection