# API REST - Sistema de Gestión

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)

API RESTful desarrollada con Laravel para la gestión de estudiantes.

## Descripción

Este proyecto implementa una API REST con operaciones CRUD completas. Incluye validación de datos, manejo de errores y respuestas JSON estructuradas.


## Instalación

```bash
# Clonar repositorio
git clone <url-repositorio>
cd <nombre-proyecto>

# Instalar dependencias
composer install

# Configurar entorno
cp .env.example .env

# Editar .env con credenciales de base de datos

# Ejecutar migraciones
php artisan migrate

# Iniciar servidor de desarrollo
php artisan serve

# Acceder a la API
http://localhost:8000/api/students
```

## Estructura del Proyecto

```
app/
├── Http/
│   └── Controllers/
│       ├── Controller.php
│       └── Api/
│           └── songController.php
└── Models/
    └── Student.php

database/
└── migrations/
    └── 2025_12_04_005332_create_students_table.php

routes/
└── api.php
```

## Endpoints

### Estudiantes

```
GET     /api/students           Listar todos
GET     /api/students/{id}      Obtener uno
POST    /api/students           Crear
PUT     /api/students/{id}      Actualizar completo
PATCH   /api/students/{id}      Actualizar parcial
DELETE  /api/students/{id}      Eliminar
```
## Modelo de Datos

### Tabla: students

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | ID autoincremental |
| name | string | Nombre del estudiante |
| email | string | Correo electrónico |
| phone | string | Teléfono |
| language | string | Lenguaje de Programación |
| created_at | timestamp | Fecha de creación |
| updated_at | timestamp | Fecha de actualización |

## Validaciones

Campos requeridos para estudiantes:
- name: requerido
- email: requerido, formato email válido
- phone: requerido
- language: requerido

## Comandos Útiles

```bash
# Ver rutas
php artisan route:list

# Limpiar caché
php artisan cache:clear
php artisan config:clear

# Revertir migraciones
php artisan migrate:rollback

# Recargar base de datos
php artisan migrate:fresh
```

## Respuestas de la API

### Éxito (200)
```json
{
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "phone": "+52 444 123 4567",
    "language": "PHP"
}
```

### Error de validación (400)
```json
{
    "message": "Datos incorrectos",
    "error": {
        "email": ["El campo email debe ser válido"]
    }
}
```

### Recurso no encontrado (404)
```json
{
    "status": "error",
    "message": "Estudiante no encontrado"
}
```