<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistroUsuarioRequest extends FormRequest
{
    // Determina si el usuario esta autorizado para hacer esta peticion
    public function authorize(): bool
    {
        // Retornamos true porque es un formulario publico de registro
        return true; 
    }

    // Define las reglas de validacion exigidas por la rubrica
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            // El email debe ser requerido, formato valido y unico en la tabla users
            'email' => 'required|email|unique:users,email',
            // Password requerida, minimo 6 caracteres y debe coincidir con el campo password_confirmation
            'password' => 'required|min:6|confirmed',
        ];
    }

    // Personalizamos los mensajes para que sean humanizados y claros
    public function messages(): array
    {
        return [
            'name.required' => 'Por favor, ingresa un nombre para identificarte.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debes ingresar un formato de correo válido.',
            'email.unique' => 'Este correo ya está registrado en nuestra base de datos.',
            'password.required' => 'La contraseña no puede estar vacía.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres por seguridad.',
            'password.confirmed' => 'Las contraseñas no coinciden, inténtalo de nuevo.',
        ];
    }
}