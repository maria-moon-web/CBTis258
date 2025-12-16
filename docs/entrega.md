Proyecto Integrador — CBTIS 258
================================

1. Objetivo del proyecto
------------------------
El propósito de este proyecto es diseñar y desarrollar una página web institucional responsiva para un CBTIS, aplicando buenas prácticas de HTML5, CSS3 y diseño accesible. El sitio simula una página oficial con contenido institucional, oferta educativa, servicios escolares, vinculación y un formulario de contacto funcional.

2. Mapa del sitio
-----------------
- `index_completo.html` (Inicio)
  - Banner institucional
  - Avisos importantes
  - Noticias recientes
  - Enlaces de acceso rápido
- Secciones internas (ancladas o páginas separadas según entrega)
  - Nosotros (Reseña histórica, Misión, Visión, Valores, Organigrama)
  - Oferta educativa (mínimo 3 especialidades; descripción, perfiles, campo laboral)
  - Servicios escolares (Inscripción, Reinscripción, Becas, Constancias, Certificados)
  - Alumnos (Avisos, Calendario, Reglamentos)
  - Vinculación (Convenios, Prácticas, Bolsa de trabajo)
  - Noticias (3 publicaciones simuladas)
  - Contacto (Formulario funcional, datos de contacto, horarios, ubicación)
- Recursos
  - `css/style.css`
  - `img/` (imágenes optimizadas recomendadas)
  - `docs/privacy.md` (aviso de privacidad simulado)
  - `sitemap.xml`, `robots.txt`

3. Justificación del diseño
---------------------------
- Diseño institucional: la paleta prioriza el color institucional (rojo) combinado con neutros para mantener formalidad.
- Tipografía: se usa una fuente sans-serif legible y jerarquía tipográfica clara (tamaños y peso).
- Accesibilidad: etiquetas `alt` en imágenes, `label` en inputs, enfoque visible en campos de formulario y recomendaciones para contraste WCAG.
- Responsividad: media queries para móvil, tablet y desktop; layout de tarjetas adaptable (grid auto-fit/minmax).
- Performance: imágenes con `loading="lazy"`, recomendación de optimizar a WebP/AVIF y redimensionar según destino.
- Formulario: se incluyó una integración demostrativa con Formspree (requiere `FORM_ID`) y aviso de privacidad.

4. Integrantes
--------------
- Integrante 1: Nombre Apellido — Coordinador / Organización
- Integrante 2: Nombre Apellido — Diseñador UI
- Integrante 3: Nombre Apellido — Desarrollador HTML
- Integrante 4: Nombre Apellido — Desarrollador CSS
- Integrante 5: Nombre Apellido — Contenido y pruebas

(Actualizar con nombres reales antes de la entrega.)

5. Evidencia y capturas
-----------------------
- Incluir capturas de pantalla en dispositivos móvil/tablet/desktop mostrando la página inicial y el formulario.
- Adjuntar archivos descargables (reglamentos, PDFs) si se incorporan.

6. Instrucciones para generar el PDF (local)
--------------------------------------------
Opciones recomendadas (elige la que tengas instalada):

A) Usando `pandoc` (recomendado):

1. Instalar `pandoc` desde https://pandoc.org/installing.html
2. Abrir PowerShell en la carpeta del proyecto y ejecutar:

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2\docs
pandoc entrega.md -o entrega.pdf --pdf-engine=xelatex
```

B) Usando `wkhtmltopdf`:

1. Instalar `wkhtmltopdf` desde https://wkhtmltopdf.org/downloads.html
2. Ejecutar:

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2\docs
wkhtmltopdf entrega.md entrega.pdf
```

C) Alternativa (Windows): abrir `entrega.md` en un editor (VS Code) y usar la opción "Export as PDF" o imprimir a "Microsoft Print to PDF".

7. Notas finales
----------------
- Antes de entregar, completar los nombres de los integrantes y reemplazar `FORM_ID` en el formulario de `index_completo.html`.
- Comprimir la carpeta en un `.zip` y adjuntar el `entrega.pdf` dentro de la carpeta `docs/`.

Nota sobre el formulario y el PDF (implementado):
- El formulario ahora apunta a `form-handler.php`, que guarda las solicitudes en `data/submissions.csv` y redirige a `docs/form-success.html`. Para que funcione correctamente en pruebas locales, abre un servidor PHP en la carpeta del proyecto (ejemplo en PowerShell):

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2
php -S localhost:8000
```

Luego abre `http://localhost:8000/index_completo.html`, completa el formulario y envía; las entradas se guardarán en `data/submissions.csv`.

- Se generó un PDF simple `docs/entrega.pdf` usando `docs/generate_pdf_simple.py` (solución mínima sin dependencias). Para regenerarlo localmente puedes ejecutar:

```powershell
cd C:\Users\KB\Desktop\CBTIS_WEB2\docs
python generate_pdf_simple.py
```

Si prefieres un PDF con mejor render (tipografías y estilos), usa `pandoc` o `wkhtmltopdf` siguiendo las instrucciones anteriores.

- Envío de correos: el `form-handler.php` ahora intenta enviar un email al recibir una sumisión.
  - Para habilitar SMTP con PHPMailer instala la dependencia con Composer (`composer require phpmailer/phpmailer`) y copia `config.php.example` a `config.php` con tus credenciales SMTP.
  - Consulta `docs/smtp_instructions.md` para un paso a paso y consideraciones de seguridad.
  - Además, el sistema envía automáticamente una confirmación al remitente cuando la sumisión se procesa correctamente (si el servidor de correo lo permite).
  - Puedes probar sin credenciales usando el script `test_form.php` (instrucciones en `docs/smtp_instructions.md`) que simula el envío y muestra resultados en `data/submissions.csv` y `data/email.log`.

8. Diseño responsivo (evidencia)
--------------------------------
- Este proyecto incluye media queries en `css/style.css`. Puntos principales:
  - Variable de breakpoints definidas en `:root`: `--bp-mobile` (480px), `--bp-tablet` (768px), `--bp-desktop` (900px).
  - Reglas para `@media (max-width: 480px)` (móvil), `@media (max-width: 768px)` (tablet) y `@media (min-width: 901px)` (desktop) que ajustan paddings, tamaños de fuente y disposición de grids.
  - Se recomienda generar capturas de pantalla en las tres anchuras siguientes para evidencia: 360×800 (móvil), 768×1024 (tablet) y 1366×768 (desktop).

Cómo verificar:
- Abrir `index_completo.html` y redimensionar la ventana del navegador; observar cambios en la navegación, el `hero` y las rejillas de tarjetas.
- Usar las herramientas de desarrollador del navegador (DevTools) → modo dispositivo para simular las resoluciones indicadas y tomar capturas.

