<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Utility\Text;
use Cake\I18n\FrozenTime;

/**
 * Controlador de archivos (fotos).
 *
 * Gestiona:
 * - subida de imágenes
 * - lectura de metadatos EXIF
 * - asignación a carpetas
 * - asignación de tags
 * - edición de metadatos
 * - eliminación de archivos
 *
 * Este es el corazón funcional de Photostock.
 */
class FilesController extends AppController
{
    /**
     * Lista todos los archivos con su carpeta y tags.
     * Ordenados por fecha de creación descendente.
     */
    public function index()
    {
        $files = $this->Files
            ->find()
            ->contain(['Folders', 'Tags'])
            ->orderDesc('Files.created');

        $this->set(compact('files'));
    }

    /**
     * Muestra un archivo con:
     * - carpeta asociada
     * - tags asociados
     */
    public function view($id = null)
    {
        $file = $this->Files->get($id, [
            'contain' => ['Folders', 'Tags'],
        ]);

        $this->set(compact('file'));
    }

    /**
     * Sube un archivo al servidor y guarda sus metadatos.
     *
     * Flujo:
     * 1. Validar archivo subido
     * 2. Generar nombre interno seguro
     * 3. Guardar archivo físico en /webroot/uploads/
     * 4. Leer EXIF (si existe)
     * 5. Guardar registro en la base de datos
     */
    public function add()
    {
        $file = $this->Files->newEmptyEntity();

        if ($this->request->is('post')) {

            $data = $this->request->getData();
            $uploaded = $data['upload'] ?? null;

            // --- 1. Validación del archivo subido ---
            if ($uploaded && $uploaded->getError() === UPLOAD_ERR_OK) {

                $originalName = $uploaded->getClientFilename();
                $mime = $uploaded->getClientMediaType();
                $size = $uploaded->getSize();

                if (!str_starts_with($mime, 'image/')) {
                    $this->Flash->error('Solo se permiten imágenes.');
                    return $this->redirect(['action' => 'add']);
                }

                // --- 2. Generar nombre interno seguro ---
                $safeName = Text::uuid() . '-' . $originalName;
                $targetPath = WWW_ROOT . 'uploads' . DS . $safeName;

                // --- 3. Guardar archivo físico ---
                $uploaded->moveTo($targetPath);

                // --- 4. Intentar leer EXIF ---
                $createdAtFile = null;
                if (function_exists('exif_read_data')) {
                    try {
                        $exif = @exif_read_data($targetPath);
                        if (!empty($exif['DateTimeOriginal'])) {
                            $createdAtFile = new FrozenTime($exif['DateTimeOriginal']);
                        }
                    } catch (\Throwable $e) {
                        // EXIF corrupto → ignorar
                    }
                }

                // --- 5. Preparar datos para guardar ---
                $data['original_name'] = $originalName;
                $data['mime_type'] = $mime;
                $data['size'] = $size;
                $data['path_original'] = 'uploads/' . $safeName;
                $data['created_at_file'] = $createdAtFile;
            }

            // Guardar en DB
            $file = $this->Files->patchEntity($file, $data);

            if ($this->Files->save($file)) {
                $this->Flash->success('Archivo subido correctamente.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo subir el archivo.');
        }

        // Listas para selects
        $folders = $this->Files->Folders->find('list')->orderAsc('name');
        $tags = $this->Files->Tags->find('list')->orderAsc('name');

        $this->set(compact('file', 'folders', 'tags'));
    }

    /**
     * Edita metadatos del archivo:
     * - título
     * - descripción
     * - carpeta
     * - tags
     */
    public function edit($id = null)
    {
        $file = $this->Files->get($id, [
            'contain' => ['Tags'],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $file = $this->Files->patchEntity($file, $this->request->getData());

            if ($this->Files->save($file)) {
                $this->Flash->success('Archivo actualizado.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo actualizar el archivo.');
        }

        $folders = $this->Files->Folders->find('list')->orderAsc('name');
        $tags = $this->Files->Tags->find('list')->orderAsc('name');

        $this->set(compact('file', 'folders', 'tags'));
    }

    /**
     * Elimina un archivo.
     * (Opcional: podríamos eliminar también el archivo físico)
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $file = $this->Files->get($id);

        if ($this->Files->delete($file)) {
            $this->Flash->success('Archivo eliminado.');
        } else {
            $this->Flash->error('No se pudo eliminar el archivo.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
