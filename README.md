# Scalextric Club

Sistema de gestión de inscripciones para carreras de Scalextric. Los usuarios pueden ver las carreras disponibles, inscribirse y recibir un número de participación único por correo electrónico.

## Requisitos

- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Servidor web (Apache, Nginx o PHP built-in)

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio> scalextric
cd scalextric
```

### 2. Configurar el entorno

Copia y edita el archivo de configuración:

```bash
cp .env.example .env
nano .env
```

Configura las credenciales de tu base de datos y servidor SMTP.

### 3. Crear la base de datos

```bash
mysql -u usuario -p < schema.sql
```

### 4. Iniciar el servidor

**Opción A — PHP built-in (desarrollo):**

```bash
php -S localhost:8000 -t public/
```

**Opción B — Apache/Nginx:**

Apunta el DocumentRoot a `/ruta/del/proyecto/public/`.

### 5. Acceder

- **Web:** http://localhost:8000
- **Admin:** http://localhost:8000/index.php?page=admin_login

## Archivos sensibles

El archivo `.env` contiene credenciales. **No lo subas al repositorio.** El `.gitignore` ya lo excluye automáticamente.

---

Desarrollado con PHP 8+, MySQL, Bootstrap 5 y PHPMailer.
