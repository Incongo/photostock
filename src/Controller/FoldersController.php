<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Controlador de carpetas.
 *
 * Gestiona la jerarquía de carpetas (padre → hijos),
 * permitiendo crear, editar, listar y eliminar carpetas.
 * También muestra los archivos asociados a cada carpeta.
 */
class FoldersController extends AppController
{
    /**
     * Lista todas las carpetas ordenadas por nombre.
     * Incluye la carpeta padre para mostrar jerarquía.
     */
    public function index()
    {
        $folders = $this->Folders
            ->find()
            ->contain(['ParentFolders'])
            ->orderAsc('Folders.name');

        $this->set(compact('folders'));
    }

    /**
     * Muestra una carpeta con:
     * - su carpeta padre
     * - sus carpetas hijas
     * - sus archivos
     */
    public function view($id = null)
    {
        $folder = $this->Folders->get($id, [
            'contain' => ['ParentFolders', 'ChildFolders', 'Files'],
        ]);

        $this->set(compact('folder'));
    }

    /**
     * Crea una nueva carpeta.
     * Permite seleccionar carpeta padre.
     */
    public function add()
    {
        $folder = $this->Folders->newEmptyEntity();

        if ($this->request->is('post')) {
            $folder = $this->Folders->patchEntity($folder, $this->request->getData());

            if ($this->Folders->save($folder)) {
                $this->Flash->success('Carpeta creada correctamente.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo crear la carpeta.');
        }

        // Lista de carpetas disponibles como posibles padres
        $parents = $this->Folders->find('list')->orderAsc('name');
        $this->set(compact('folder', 'parents'));
    }

    /**
     * Edita una carpeta existente.
     * Evita que una carpeta pueda seleccionarse como su propio padre.
     */
    public function edit($id = null)
    {
        $folder = $this->Folders->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $folder = $this->Folders->patchEntity($folder, $this->request->getData());

            if ($this->Folders->save($folder)) {
                $this->Flash->success('Carpeta actualizada.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo actualizar la carpeta.');
        }

        // Lista de padres excluyendo la propia carpeta
        $parents = $this->Folders
            ->find('list')
            ->where(['id !=' => $id])
            ->orderAsc('name');

        $this->set(compact('folder', 'parents'));
    }

    /**
     * Elimina una carpeta.
     * CakePHP se encarga de validar restricciones.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $folder = $this->Folders->get($id);

        if ($this->Folders->delete($folder)) {
            $this->Flash->success('Carpeta eliminada.');
        } else {
            $this->Flash->error('No se pudo eliminar la carpeta.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
