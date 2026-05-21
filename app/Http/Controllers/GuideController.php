<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\User;
use App\Http\Requests\RegistroUsuarioRequest;
use Illuminate\Support\Facades\Hash;

class GuideController extends Controller
{
    // Carga la vista de bienvenida
    public function index()
    {
        return view('welcome');
    }

    // Carga la vista del Nucleo Tematico 1
    public function nt1()
    {
        return view('nucleos.nt1');
    }

    // Carga la vista del Nucleo Tematico 2
    public function nt2()
    {
        return view('nucleos.nt2');
    }

    // Carga la vista del Nucleo Tematico 3 y le inyecta variables
    public function nt3()
    {
        // Simulamos un arreglo de datos que podria venir de una base de datos
        $conceptosBlade = [
            'Directivas condicionales (@if, @else)',
            'Ciclos de iteración (@foreach, @for)',
            'Herencia de layouts (@extends, @section)',
            'Protección de formularios (@csrf)'
        ];

        // Retornamos la vista y le pasamos el arreglo usando la funcion compact()
        return view('nucleos.nt3', compact('conceptosBlade'));
    }

    // Metodo para procesar el formulario del NT2 simulando un filtro de seguridad
    public function procesarFiltro(Request $request)
    {
        // Capturamos el dato que el usuario escribio en el formulario
        $palabraIngresada = $request->input('palabra_clave');

        // Simulamos la logica de un Middleware: si la palabra es correcta, pasa.
        if (strtolower($palabraIngresada) === 'laravel') {
            // Retornamos a la vista nt2 inyectando un mensaje de exito en la sesion
            return redirect()->route('nt2')->with('mensaje_exito', 'Acceso concedido. El filtro validó tu petición.');
        }

        // Si la palabra es incorrecta, lo devolvemos con un mensaje de error
        return redirect()->route('nt2')->with('mensaje_error', 'Acceso denegado. Palabra clave incorrecta.');
    }

    // Metodo para cargar la vista del NT4 y enviar los datos de la BD
    public function nt4()
    {
        // Eloquent ORM: Traemos todos los registros de la tabla productos
        $productos = Producto::all();
        
        // Pasamos la variable $productos a la vista
        return view('nucleos.nt4', compact('productos'));
    }

    // Metodo para recibir los datos del formulario y guardarlos en la BD real
    public function guardarProducto(Request $request)
    {
        // Eloquent ORM: El metodo create usa el arreglo $fillable del Modelo
        // para protegerse de inyecciones masivas de datos
        Producto::create([
            'nombre' => $request->input('nombre'),
            'descripcion' => $request->input('descripcion'),
            'precio' => $request->input('precio')
        ]);

        // Retornamos a la misma pagina con un mensaje de exito
        return redirect()->route('nt4')->with('exito_bd', '¡Registro insertado exitosamente en SQLite!');
    }

    // Carga la vista del Nucleo Tematico 5
    public function nt5()
    {
        return view('nucleos.nt5');
    }

    // Metodo que recibe el Form Request. Si los datos no cumplen las reglas, 
    // Laravel aborta aqui mismo y devuelve al usuario a la vista con los errores.
    public function registrarUsuario(RegistroUsuarioRequest $request)
    {
        // Si el codigo llega a esta linea, significa que los datos pasaron todas las validaciones
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            // Encriptamos la contraseña por seguridad antes de guardarla
            'password' => Hash::make($request->password), 
        ]);

        return redirect()->route('nt5')->with('exito_registro', '¡Validación superada! Usuario registrado correctamente en la base de datos.');
    }


}