# Script para generar entrega.pdf desde entrega.md (Windows PowerShell)
# Requiere pandoc (y una distro LaTeX para mejor resultado) o wkhtmltopdf.

$cwd = Split-Path -Parent $MyInvocation.MyCommand.Definition
Set-Location $cwd

if (Get-Command pandoc -ErrorAction SilentlyContinue) {
    Write-Host "Generando entrega.pdf con pandoc..."
    pandoc entrega.md -o entrega.pdf --pdf-engine=xelatex
    Write-Host "Listo: entrega.pdf creado en $cwd"
} elseif (Get-Command wkhtmltopdf -ErrorAction SilentlyContinue) {
    Write-Host "Generando entrega.pdf con wkhtmltopdf..."
    wkhtmltopdf entrega.md entrega.pdf
    Write-Host "Listo: entrega.pdf creado en $cwd"
} else {
    Write-Host "No se encontró pandoc ni wkhtmltopdf. Instalar uno de ellos o exportar desde tu editor (VS Code)."
}
