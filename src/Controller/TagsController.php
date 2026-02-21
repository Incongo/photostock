<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * ---------------------------------------------------------
 *  CONTROLADOR: TagsController
 * ---------------------------------------------------------
 * Gestiona:
 *  - listado de tags
 *  - creación
 *  - edición
 *  - eliminación
 *  - visualización de fotos asociadas
 *
 * Notas:
 *  - Relación many-to-many con Photos
 *  - No se crean tags desde Photos/add
 * ---------------------------------------------------------
 */
class TagsController extends AppController
{
    /**
     * Lista todos los tags ordenados por nombre.
     */
    public function index()
    {
        $tags = $this->Tags
            ->find()
            ->orderAsc('name')
            ->all();

        $this->set(compact('tags'));
    }

    /**
     * Muestra un tag con todas las fotos asociadas.
     */
    public function view($id = null)
    {
        $tag = $this->Tags->get($id, [
            'contain' => ['Photos'],
        ]);

        $this->set(compact('tag'));
    }

    /**
     * Crea un nuevo tag.
     */
    public function add()
    {
        $tag = $this->Tags->newEmptyEntity();

        if ($this->request->is('post')) {
            $tag = $this->Tags->patchEntity($tag, $this->request->getData());

            if ($this->Tags->save($tag)) {
                $this->Flash->success('Etiqueta creada correctamente.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo crear la etiqueta.');
        }

        $this->set(compact('tag'));
    }

    /**
     * Edita un tag existente.
     */
    public function edit($id = null)
    {
        $tag = $this->Tags->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $tag = $this->Tags->patchEntity($tag, $this->request->getData());

            if ($this->Tags->save($tag)) {
                $this->Flash->success('Etiqueta actualizada.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo actualizar la etiqueta.');
        }

        $this->set(compact('tag'));
    }

    /**
     * Elimina un tag.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $tag = $this->Tags->get($id);

        if ($this->Tags->delete($tag)) {
            $this->Flash->success('Etiqueta eliminada.');
        } else {
            $this->Flash->error('No se pudo eliminar la etiqueta.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
