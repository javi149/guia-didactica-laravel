# Guía Didáctica Interactiva: Desarrollo Web con Laravel

## 1. Descripción del Proyecto
Este proyecto es una plataforma web didáctica construida con Laravel. Su objetivo es explicar de manera teórica y práctica los cinco primeros núcleos temáticos (NT1 al NT5) del framework. La plataforma integra una estética retro-pop con navegación dinámica usando Blade, ruteo mediante controladores RESTful, y persistencia de datos real utilizando el ORM Eloquent.

**Autor(a):** Javiera Belén Rail Astudillo

### Interfaz Principal de la Guía
![Pantalla de Inicio de la Plataforma](docs/11-captura_home.png)

## 2. Requisitos Previos
Para ejecutar este proyecto en un entorno local, se requiere:
* PHP >= 8.2
* Composer (Gestor de dependencias)
* Servidor de base de datos (Soportado nativamente vía SQLite)
* Navegador web moderno

## 3. Pasos de Instalación
Sigue estas instrucciones para desplegar el proyecto en tu máquina local:

1. Clonar el repositorio:
   `git clone <URL_DE_TU_REPOSITORIO>`
2. Ingresar al directorio del proyecto:
   `cd guia-laravel`
3. Instalar las dependencias del núcleo:
   `composer install`
4. Configurar el entorno:
   Copiar el archivo `.env.example` y renombrarlo a `.env`. 
   `cp .env.example .env`
5. Generar la clave de la aplicación:
   `php artisan key:generate`
6. Migrar la base de datos (ver sección 4):
   `php artisan migrate`
7. Levantar el servidor de desarrollo:
   `php artisan serve`

## 4. Configuración de Base de Datos
Para optimizar la portabilidad del proyecto y facilitar su revisión sin requerir configuraciones de motores externos como XAMPP/MySQL, este proyecto utiliza **SQLite**. 
El archivo `.env` está configurado con `DB_CONNECTION=sqlite`. Al ejecutar el comando `php artisan migrate`, Laravel generará automáticamente el archivo físico de la base de datos y construirá las tablas `productos` y `users` necesarias para los núcleos prácticos.

## 5. Evidencia Visual y Descripción de Pruebas

### NT1: Introducción a Laravel
* **Prueba:** Interacción con el simulador de comandos Artisan mediante JavaScript.
* **Resultado:** Se seleccionaron distintos comandos en la vista y el DOM se actualizó correctamente sin recargar la página.
* ![Evidencia NT1](docs/1-Estado-inicial.png)
* ![Evidencia NT1](docs/2-Interacción.png)

### NT2: Rutas y Controladores
* **Prueba:** Envío de formulario POST hacia el controlador simulando un filtro Middleware.
* **Resultado:** Al ingresar credenciales inválidas se bloqueó el acceso (retornando un error en la sesión). Al ingresar la clave correcta ("laravel"), el controlador permitió el flujo y retornó un mensaje de éxito.
* ![Evidencia NT2](docs/3-Filtro-rechazado.png)
* ![Evidencia NT2](docs/4-Filtro-aceptado.png)

### NT3: Vistas y Blade Templates
* **Prueba:** Renderizado dinámico de un arreglo de datos e inyección de clases CSS en el layout base.
* **Resultado:** El Layout procesó correctamente la directiva `@extends` y el menú reconoció la ruta activa. La directiva `@foreach` iteró sobre el arreglo enviado desde el `GuideController`.
* ![Evidencia NT3](docs/5-Layout-maestro.png)
* ![Evidencia NT3](docs/6-Iteración.png)

### NT4: Modelos y Bases de Datos (Eloquent)
* **Prueba:** Ejecución de un CRUD (Create / Read) básico conectado a SQLite.
* **Resultado:** Se insertó un registro mediante el formulario (protegido por la propiedad `$fillable` del modelo). Tras la redirección, la vista consultó a la base de datos vía `Producto::all()` y dibujó el nuevo elemento en pantalla.
* ![Evidencia NT4](docs/7-Estado-inicial%20BD.png)
* ![Evidencia NT4](docs/8-Persistencia-de-datos.png)

### Script SQL Equivalente (Referencia de Migraciones)
Aunque la base de datos se construye automáticamente mediante `php artisan migrate`, a continuación se presenta el DDL (Data Definition Language) equivalente generado por el motor para las tablas utilizadas en los ejemplos prácticos:

```sql
-- Tabla para el CRUD del NT4
CREATE TABLE productos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio INTEGER NOT NULL,
    created_at DATETIME,
    updated_at DATETIME
);

-- Tabla para la validación estricta del NT5
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at DATETIME,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at DATETIME,
    updated_at DATETIME
);
```

### NT5: Formularios y Validaciones
* **Prueba:** Validación estricta de datos utilizando una clase `FormRequest`.
* **Resultado:** Al intentar enviar datos vacíos o incorrectos, el framework abortó la petición y dibujó los mensajes de error bajo cada input. Al enviar datos correctos (contraseñas coincidentes y más de 6 caracteres), el usuario fue persistido exitosamente en la tabla `users` con su contraseña encriptada.
* ![Evidencia NT5](docs/9-Validación-estricta-fallida.png)
* ![Evidencia NT5](docs/10-Registro-exitoso.png)Registro exitoso