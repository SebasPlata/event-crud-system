# Event CRUD System - Laravel

## Descripción

Este proyecto demuestra la implementación del paquete
`harryes/crudpackage` en un entorno Laravel para la generación
automática de operaciones CRUD (Create, Read, Update, Delete).

A diferencia del proyecto original de referencia, que utilizaba la
entidad `SocialUser`, esta implementación desarrolla un **sistema de
gestión de eventos**, utilizando la entidad `Event`. El paquete permite
generar de manera automática el modelo, migración, controlador, resource
y rutas API, acelerando significativamente el desarrollo.

## Tecnologías Utilizadas

-   Laravel 11
-   PHP 8.x
-   Composer
-   SQLite
-   harryes/crudpackage
-   Postman (para pruebas de la API)

## Instalación del Proyecto

### 1. Clonar el repositorio

``` bash
git clone https://github.com/tu-usuario/event-crud-system.git
cd event-crud-system
```

### 2. Instalar dependencias

``` bash
composer install
```

### 3. Configurar el archivo `.env`

Copiar el archivo de ejemplo:

``` bash
cp .env.example .env
```

Configurar la base de datos SQLite en el archivo `.env`:

``` env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 4. Generar la clave de la aplicación

``` bash
php artisan key:generate
```

### 5. Crear el archivo de base de datos SQLite (solo si no existe)

**Windows (PowerShell):**

``` powershell
New-Item database/database.sqlite -ItemType File
```

**Linux/macOS:**

``` bash
touch database/database.sqlite
```

### 6. Instalar el paquete CRUD

``` bash
composer require harryes/crudpackage
```

### 7. Generar el CRUD para la entidad Event

``` bash
php artisan crud:generate Event --columns=title:string,date:date,location:string,description:text?
```

### 8. Ejecutar las migraciones

``` bash
php artisan migrate
```

### 9. Iniciar el servidor de desarrollo

``` bash
php artisan serve
```

La aplicación estará disponible en:

    http://127.0.0.1:8000

## Endpoints de la API

  Método      Endpoint           Descripción
  ----------- ------------------ ----------------------
  GET         /api/events        Listar eventos
  POST        /api/events        Crear un evento
  GET         /api/events/{id}   Obtener un evento
  PUT/PATCH   /api/events/{id}   Actualizar un evento
  DELETE      /api/events/{id}   Eliminar un evento

### Ejemplo de petición POST

``` json
{
  "title": "Conferencia de Tecnología",
  "date": "2026-04-20",
  "location": "Ciudad de México",
  "description": "Evento de prueba"
}
```

## Estructura del Proyecto

    event-crud-system/
    ├── app/
    │   ├── Models/Event.php
    │   ├── Http/Controllers/Api/EventController.php
    │   └── Http/Resources/EventResource.php
    ├── database/migrations/
    ├── routes/api.php
    ├── bootstrap/app.php
    └── README.md

## Diferencia con el Proyecto Original

El proyecto original utilizaba la entidad `SocialUser`. En esta
implementación se desarrolló un sistema de gestión de eventos con la
entidad `Event`, demostrando el uso del paquete en un contexto diferente
y cumpliendo con los requisitos académicos.

## Video Demostrativo

Incluye aquí el enlace al video donde se muestra la instalación,
configuración y funcionamiento del sistema.

## Autor

Sebastián Plata Mercado

## Licencia

Este proyecto se distribuye con fines académicos y educativos.
