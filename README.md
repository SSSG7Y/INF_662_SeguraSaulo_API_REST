# FinTrack API

FinTrack API es un sistema de backend diseñado para la gestión de finanzas personales, permitiendo el registro, seguimiento y categorización de movimientos financieros de manera segura y eficiente.

## Tecnologías Utilizadas
- Framework: Laravel 11
- Autenticación: Laravel Sanctum (Tokens API)
- Base de Datos: MySQL/MariaDB
- Formato de Intercambio: JSON

## Instalación y Configuración

1. Clonar el repositorio:
   git clone [Enlace a tu repositorio]
   cd fintrack-api

2. Instalar dependencias:
   composer install

3. Configurar entorno:
   - Copia el archivo de ejemplo: cp .env.example .env
   - Genera la llave de la aplicación: php artisan key:generate
   - Configura tus credenciales de base de datos en el archivo .env.

4. Ejecutar migraciones:
   php artisan migrate

## Endpoints Principales

- POST /api/login : Inicia sesión y retorna token (No Auth)
- POST /api/categories : Crea una nueva categoría (Auth)
- GET /api/categories : Lista categorías del usuario (Auth)
- POST /api/transactions : Registra una transacción (Auth)
- GET /api/summary : Obtiene el balance (ingresos/egresos) (Auth)

## Instrucciones de Prueba (Postman)

Para realizar pruebas exitosas, asegúrate de configurar lo siguiente en cada petición:

1. Headers: Añade siempre Accept: application/json para recibir respuestas estructuradas.
2. Autorización: 
   - Selecciona el tipo Bearer Token.
   - Pega el token generado en /api/login.
3. Body: Cuando el método sea POST, utiliza la opción raw seleccionando JSON.

---
Desarrollado por: Saulo Sergio Segura Garnica