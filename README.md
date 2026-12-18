# auto-compras-Korea

Plataforma SaaS en desarrollo para la gestión de inventario y venta de repuestos. El objetivo es admitir varias tiendas; la versión actual es un prototipo con un solo catálogo compartido.

## Funciones actuales

- Registro e inicio de sesión; acceso de administrador para gestionar productos.
- Catálogo con filtros por categoría y marca, búsqueda por nombre, modelo o serie, y fotos con carrusel.
- Carrito y pedidos de prueba que descuentan existencias.
- Panel de administración con alertas de stock y ranking de unidades vendidas.

Los pedidos **no procesan pagos reales**. Las fotos se guardan en el disco local public y no se incluyen en Git.

## Ejecutar en Windows

Requisitos: PHP 8.2 o superior, Composer, Node.js y SQLite.

    Copy-Item .env.example .env
    composer install
    php artisan key:generate
    New-Item -ItemType File database/database.sqlite
    php artisan migrate
    php artisan db:seed --class=ProductoSeeder
    npm.cmd install
    php artisan storage:link

Inicia dos terminales desde mi-app:

    php artisan serve

    npm.cmd run dev

Abre http://127.0.0.1:8000/productos. Registra una cuenta y, para habilitarla como administradora en tu instalación local, ejecuta:

    php artisan user:make-admin correo@ejemplo.com

## Pruebas

    php artisan test
