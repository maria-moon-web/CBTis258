CBTIS_WEB2 - Sitio Institucional (Simulado)

Resumen
-------
Proyecto integrador: sitio web institucional responsivo para un CBTIS.

Cómo ver el proyecto localmente
------------------------------
1. Abrir `index_completo.html` en un navegador (doble clic o "Abrir con...").
2. Para una visualización más real, servir en un servidor local (opcional):

   PowerShell:

   ```powershell
   # Desde la carpeta del proyecto
   cd C:\Users\KB\Desktop\CBTIS_WEB2
   # Usar un servidor simple si tienes Python instalado
   python -m http.server 8000; Start-Process "http://localhost:8000/index_completo.html"
   ```

Archivos principales
-------------------
- `index_completo.html` — Página principal (completa).
- `css/style.css` — Estilos y media queries.
- `img/` — Carpeta para imágenes (actualmente usa imágenes externas, se recomienda descargar versiones optimizadas).
- `docs/privacy.md` — Aviso de privacidad mínimo para formularios.
- `sitemap.xml`, `robots.txt` — Archivos de soporte SEO.

Qué reemplazar antes de entregar
-------------------------------
- Formulario de contacto: en `index_completo.html` reemplazar `FORM_ID` en el atributo `action` por el identificador de Formspree (o configurar el backend elegido).
- Revisar y usar imágenes libres o con atribución, o alojarlas localmente en `img/`.

Validación recomendada
----------------------
- Ejecutar el validador W3C para HTML y CSS.
- Probar en al menos móvil (<=480px), tablet (600–899px) y desktop (>=900px).
- Verificar contraste de color (WCAG AA) y etiquetas `alt` y `label` presentes.

Formas de hacer funcional el formulario
--------------------------------------
- Formspree (recomendado para entrega rápida): crear una cuenta en https://formspree.io y obtener `FORM_ID`.
- PHP simple (requiere hosting con PHP), EmailJS o Google Forms.

Entrega requerida
-----------------
- Carpeta `.zip` con la estructura del proyecto: `index_completo.html`, `css/`, `img/`, `js/` (opcional), `docs/`.
- Documento PDF con: objetivo, mapa del sitio, justificación del diseño, integrantes y captura de pantalla en móvil/tablet/desktop.

Notas finales
------------
Este repositorio contiene una versión simulada y educativa del sitio. Ajustes u hospedaje en producción requieren revisar credenciales, políticas de privacidad y alojar los recursos de forma adecuada.
