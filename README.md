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

### 3. Configurar Gmail para PHPMailer

El sistema usa PHPMailer para enviar correos de confirmación. Para usar Gmail:

1. Activa la **verificación en dos pasos** en tu cuenta Google: [https://myaccount.google.com/security](https://myaccount.google.com/security)
2. Genera una **Contraseña de aplicación** en: [https://myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords)
3. Selecciona "Correo" y "Windows Computer"
4. Google te dará una contraseña de 16 caracteres (ej: `abcd efgh ijkl mnop`)
5. Copia esa contraseña (sin espacios) en el `.env`:

```env
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=tu-email@gmail.com
SMTP_PASS=abcd efgh ijkl mnop
SMTP_FROM=tu-email@gmail.com
```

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

## Imágenes de prueba

<a href="public/img/img1.png"><img src="public/img/img1.png" width="400" alt="Landing"></a>
<a href="public/img/img2.png"><img src="public/img/img2.png" width="400" alt="Detalle carrera"></a>
<a href="public/img/img3.png"><img src="public/img/img3.png" width="400" alt="Inscripción preview"></a>

<a href="public/img/img4.png"><img src="public/img/img4.png" width="400" alt="Confirmación"></a>
<a href="public/img/img5.png"><img src="public/img/img5.png" width="400" alt="Admin dashboard"></a>
<a href="public/img/img6.png"><img src="public/img/img6.png" width="400" alt="Admin participantes"></a>

## Archivos sensibles

El archivo `.env` contiene credenciales. **No lo subas al repositorio.** El `.gitignore` ya lo excluye automáticamente.

---

Desarrollado con PHP 8+, MySQL, Bootstrap 5 y PHPMailer.
