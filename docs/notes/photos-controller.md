# PHOTOSTOCK — PhotosController

## Acciones
- index(): listado de fotos
- add(): subida de imágenes
- view(): detalle

## Flujo de subida
1. Validar archivo
2. Generar nombre único
3. Guardar en /webroot/uploads/
4. Guardar registro en BD
5. Redirigir con flash

## Buenas prácticas
- Nunca confiar en el nombre original
- Validar tipo MIME en el futuro
- Mantener el módulo minimalista
