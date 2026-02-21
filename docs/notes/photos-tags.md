# PHOTOSTOCK — Integración Photos + Tags

## Flujo
1. Usuario sube foto
2. Selecciona etiquetas existentes
3. Se guarda la foto
4. Se guardan relaciones en photo_tags

## Buenas prácticas
- No crear tags desde este formulario (solo seleccionar)
- Mantener la UI minimalista
- Validar que tags[] sea un array
- Usar patchEntity con ['associated' => ['Tags']]
