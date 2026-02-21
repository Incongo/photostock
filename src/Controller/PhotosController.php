<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Utility\Text;

/**
 * ---------------------------------------------------------
 *  CONTROLLER: PhotosController
 * ---------------------------------------------------------
 * Acciones:
 *  - index() → listado de fotos
 *  - add()   → formulario de subida
 *  - view()  → detalle de una foto
 *
 * Notas:
 *  - La subida se hace a /webroot/uploads/
 *  - Se genera un nombre único para cada archivo
 *  - Se valida que exista un archivo
 * ---------------------------------------------------------
 */
class PhotosController extends AppController
{
    public function index()
    {
        $photos = $this->fetchTable('Photos')
            ->find()
            ->orderDesc('created')
            ->all();

        $this->set(compact('photos'));
    }

    public function view($id = null)
    {
        $photo = $this->fetchTable('Photos')->get($id);
        $this->set(compact('photo'));
    }

    public function add()
{
    $photos = $this->fetchTable('Photos');
    $tagsTable = $this->fetchTable('Tags');

    $photo = $photos->newEmptyEntity();

    // Obtener lista de tags para el formulario
    $tagsList = $tagsTable->find('list')
        ->orderAsc('name')
        ->toArray();

    if ($this->request->is('post')) {

        $file = $this->request->getData('file');

        if (!$file || $file->getError() !== UPLOAD_ERR_OK) {
            $this->Flash->error('Debes seleccionar una imagen válida.');
            return $this->redirect(['action' => 'add']);
        }

        // Generar nombre único
        $uniqueName = \Cake\Utility\Text::uuid() . '-' . $file->getClientFilename();

        // Ruta destino
        $target = WWW_ROOT . 'uploads' . DS . $uniqueName;

        // Mover archivo
        $file->moveTo($target);

        // Crear entidad con datos
        $photo = $photos->patchEntity($photo, [
            'filename'      => $uniqueName,
            'original_name' => $file->getClientFilename(),
            'title'         => $this->request->getData('title'),
            'description'   => $this->request->getData('description'),
            'tags'          => $this->request->getData('tags') ?? [],
        ], [
            'associated' => ['Tags']
        ]);

        if ($photos->save($photo)) {
            $this->Flash->success('Foto subida correctamente.');
            return $this->redirect(['action' => 'index']);
        }

        $this->Flash->error('No se pudo guardar la foto.');
    }

    $this->set(compact('photo', 'tagsList'));
}

}
