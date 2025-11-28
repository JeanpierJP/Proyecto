# Cómo instalar y ejecutar el proyecto

Este proyecto está desarrollado en Laravel 12 con autenticación (Laravel Breeze) y CRUD de productos.

## Requisitos previos
- PHP 8+
- Composer
- Node.js y NPM

## Instalación

### 1. Entrar a la carpeta del proyecto
cd proyecto

### 2. Instalar dependencias PHP
composer install

### 3. Instalar dependencias de Node
npm install

### 4. Configurar variables de entorno
cp .env.example .env

### 5. Generar APP_KEY
php artisan key:generate

## Base de datos (SQLite)

Este proyecto usa SQLite.

### 6. Crear archivo de base de datos
mkdir -p database
touch database/database.sqlite

### 7. Ajustar .env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

### 8. Ejecutar migraciones
php artisan migrate

## Arranque del proyecto

### 9. Levantar servidor Laravel
php artisan serve


## Acceso a la aplicación

Abrir en navegador:

http://127.0.0.1:8000
