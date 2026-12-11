# 🏨 Sistema de Gestión Hotelera

Sistema web completo desarrollado en **Laravel 11** para la administración operativa de un hotel. Permite gestionar reservas, registrar check-in/check-out, emitir comprobantes de pago (boletas) y llevar un control exacto de la caja chica (arqueos de caja).

## 🚀 Requisitos previos
Antes de instalar, asegúrate de tener instalado en tu computadora:
*   PHP 8.2 o superior
*   Composer
*   Node.js y NPM
*   Servidor local (XAMPP, WAMP o Laragon) con MySQL o MariaDB
*   Git

---

## 🛠️ Instalación y Configuración (Paso a paso)

Sigue estos pasos para ejecutar el proyecto en tu máquina local:

**1. Clonar el repositorio e instalar dependencias de PHP:**
```bash
git clone https://github.com/deisylisbethpilapuma-eng/gestion-hotelera.git
cd gestion-hotelera
composer install
2. Configurar el archivo de entorno (.env):
Copia el archivo de ejemplo y genera la clave de la aplicación:

cp .env.example .env
php artisan key:generate
(Abre el archivo .env que se creó y configura tus credenciales de MySQL: DB_DATABASE=hotel, DB_USERNAME=root, DB_PASSWORD=)

3. Importar la Base de Datos:

Abre phpMyAdmin y crea una base de datos llamada exactamente hotel (con cotejamiento utf8mb4_unicode_ci).

Importa el archivo hotel.sql que se encuentra en la raíz de este proyecto. Esto creará todas las tablas y cargará los datos de prueba.

4. Instalar dependencias de Frontend y compilar:
npm install
npm run dev
(Deja esta terminal abierta ejecutando los estilos. Si estás en producción usa npm run build)

5. Iniciar el servidor local:
Abre otra terminal y ejecuta:

bash
php artisan serve
El sistema estará disponible en tu navegador en: http://127.0.0.1:8000

🔐 Credenciales de Acceso (Para probar el sistema)
El sistema cuenta con dos roles. El archivo hotel.sql incluye los siguientes usuarios de prueba:

Rol	Correo Electrónico	Contraseña
Administrador	admin@hotel.com	12345678
usuario: admin@hotel.com
contraseña: admin123
Nota: Si el usuario recepcionista no está en la base de datos, puedes crearlo rápidamente abriendo la terminal y ejecutando:

bash
php artisan tinker
\App\Models\User::create(['name' => 'Administrador', 'email' => 'admin@hotel.com', 'password' => bcrypt('admin123'), 'role' => 'administrador']);
exit
