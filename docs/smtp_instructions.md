Guía rápida: activar envío de correos (PHPMailer + SMTP)
======================================================

1) Instalar PHPMailer usando Composer (recomendado)

- Si no tienes Composer, instálalo desde https://getcomposer.org/
- Desde la raíz del proyecto (donde está `form-handler.php`) ejecuta:

```powershell
composer require phpmailer/phpmailer
```

Esto creará `vendor/autoload.php` que el `form-handler.php` detecta automáticamente.

2) Crear `config.php` a partir de `config.php.example`

- Copia `config.php.example` a `config.php` y completa los valores:
  - `SMTP_HOST`, `SMTP_USER`, `SMTP_PASS`, `SMTP_PORT`, `SMTP_SECURE`
  - `MAIL_FROM`, `MAIL_FROM_NAME`, `MAIL_TO`
- **No** subas `config.php` a repositorios públicos (contiene credenciales).

3) Notas sobre proveedores comunes

- Gmail (recomendado usar cuenta con password de aplicación si tienes 2FA):
  - Host: `smtp.gmail.com`
  - Port: `587` (TLS) o `465` (SSL)
  - Secure: `tls` o `ssl`
  - Usuario: `tu-correo@gmail.com` y contraseña o app password.

- Outlook / Office365:
  - Host: `smtp.office365.com` (TLS), port `587`.

4) Probar el formulario localmente

- Inicia un servidor PHP (PowerShell):

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2
php -S localhost:8000
```

- Abre `http://localhost:8000/index_completo.html`, completa el formulario y envía.
- Revisa `data/email.log` para ver si el envío por SMTP fue exitoso o si falló y se usó `mail()` como fallback.

5) Seguridad y producción

- En producción usa variables de entorno o un gestor de secretos en lugar de dejar `config.php` con credenciales en texto plano.
- Habilita TLS/SSL y no uses contraseñas simples.

6) Prueba rápida sin enviar correos reales (script local)

- He añadido `test_form.php` en la raíz del proyecto para simular una sumisión del formulario hacia `form-handler.php`.
- Pasos:
  1. Inicia un servidor PHP en la raíz del proyecto:

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2
php -S localhost:8000
```

  2. En otra consola ejecuta:

```powershell
php test_form.php
```

  3. El script mostrará los headers de la respuesta, la última línea añadida en `data/submissions.csv` y las últimas entradas en `data/email.log`.

Esto te permite verificar que el handler guarda correctamente los datos y registra intentos de envío sin depender de credenciales SMTP reales.
