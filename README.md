# 📸 PHOTOSTOCK  
Gestor minimalista de fotografías construido con **CakePHP 5**, **TailwindCSS** y una arquitectura limpia, ordenada y totalmente reproducible.

---

## 🚀 Estado actual del proyecto

Photostock ya incluye:

### ✔ Estructura base
- CakePHP 5 instalado y configurado  
- TailwindCSS funcionando en modo watch  
- Layout global minimalista (`templates/layout/default.php`)  
- Página de inicio (`templates/Pages/home.php`)  
- Rutas limpias y explícitas (sin fallback)

### ✔ Módulo Photos
- Migración `photos`  
- Modelo `PhotosTable`  
- Entidad `Photo`  
- Controlador `PhotosController` con:
  - `index()` → listado de fotos  
  - `add()` → subida de imágenes  
  - `view()` → detalle  
- Subida de archivos a `/webroot/uploads/`  
- Renombrado único de imágenes  
- Validación básica  
- Vistas:
  - `templates/Photos/index.php`
  - `templates/Photos/add.php`
  - `templates/Photos/view.php`

### ✔ Módulo Tags
- Migración `tags`  
- Migración pivote `photo_tags`  
- Modelo `TagsTable`  
- Modelo `PhotoTagsTable`  
- Entidades `Tag` y `PhotoTag`  
- Controlador `TagsController` con CRUD completo:
  - `index()`
  - `view()`
  - `add()`
  - `edit()`
  - `delete()`
- Vistas:
  - `templates/Tags/index.php`
  - `templates/Tags/view.php`
  - `templates/Tags/add.php`
  - `templates/Tags/edit.php`
- Relación many‑to‑many totalmente funcional  
- Selección de etiquetas al subir una foto

---

## 📂 Estructura del proyecto

```txt
photostock/
 ├─ config/
 ├─ docs/
 ├─ logs/
 ├─ node_modules/
 ├─ src/
 │   ├─ Controller/
 │   ├─ Model/
 │   └─ View/
 ├─ templates/
 │   ├─ layout/
 │   ├─ Pages/
 │   ├─ Photos/
 │   └─ Tags/
 ├─ tmp/
 ├─ vendor/
 ├─ webroot/
 │   ├─ css/
 │   │   ├─ app.css
 │   │   └─ build.css (generado)
 │   ├─ uploads/
 │   └─ index.php
 ├─ composer.json
 ├─ package.json
 ├─ README.md
 └─ .gitignore

🛠 Instalación
1. Clonar el repositorio
bash
git clone https://github.com/tuusuario/photostock.git
cd photostock
2. Instalar dependencias PHP
bash
composer install
3. Instalar dependencias Node
bash
npm install
4. Compilar TailwindCSS
bash
tailwindcss -i ./webroot/css/app.css -o ./webroot/css/build.css --watch
5. Configurar base de datos
Editar config/app_local.php con tus credenciales.

6. Ejecutar migraciones
bash
bin/cake migrations migrate
📸 Uso
Subir una foto
Ir a /photos/add

Rellenar título y descripción (opcional)

Seleccionar archivo

Elegir etiquetas

Guardar

Ver fotos
/photos → listado

/photos/{id} → detalle

Gestionar etiquetas
/tags → listado

/tags/add → crear

/tags/edit/{id} → editar

/tags/delete/{id} → eliminar

🔒 .gitignore recomendado
gitignore
# Composer
/vendor/

# Node
/node_modules/

# CakePHP
/tmp/
/logs/

# Tailwind build
/webroot/css/build.css

# Uploads (mantener carpeta, no archivos)
webroot/uploads/*
!webroot/uploads/.gitkeep

# Environment
.env
.env.local

# OS files
.DS_Store
Thumbs.db

# PHPUnit / Tools cache
.phpunit.result.cache
phpstan.cache
psalm-cache/
🧭 Próximos pasos (orden natural)
Photos/edit → editar título, descripción y etiquetas

Validación avanzada de imágenes (MIME, tamaño, dimensiones)

Buscador por etiquetas

Paginación en Photos/index

Miniaturas y optimización de imágenes