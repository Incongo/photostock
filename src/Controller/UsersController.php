<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Auth\DefaultPasswordHasher;

/**
 * Controlador de usuarios.
 *
 * Gestiona:
 * - listado de usuarios
 * - creación y edición
 * - borrado
 * - hashing de contraseñas
 *
 * Preparado para integrarse con el sistema de autenticación.
 */
class UsersController extends AppController
{
    /**
     * Lista todos los usuarios ordenados por nombre.
     */
    public function index()
    {
        $users = $this->Users
            ->find()
            ->orderAsc('name');

        $this->set(compact('users'));
    }

    /**
     * Muestra un usuario concreto.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id);
        $this->set(compact('user'));
    }

    /**
     * Crea un nuevo usuario.
     * Aplica hashing a la contraseña antes de guardar.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {

            $data = $this->request->getData();

            // Hash de contraseña si se ha enviado
            if (!empty($data['password'])) {
                $data['password'] = (new DefaultPasswordHasher())->hash($data['password']);
            }

            $user = $this->Users->patchEntity($user, $data);

            if ($this->Users->save($user)) {
                $this->Flash->success('Usuario creado correctamente.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo crear el usuario.');
        }

        $this->set(compact('user'));
    }

    /**
     * Edita un usuario existente.
     * Solo re-hashea la contraseña si se envía una nueva.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {

            $data = $this->request->getData();

            if (!empty($data['password'])) {
                $data['password'] = (new DefaultPasswordHasher())->hash($data['password']);
            } else {
                // No tocar la contraseña si el campo viene vacío
                unset($data['password']);
            }

            $user = $this->Users->patchEntity($user, $data);

            if ($this->Users->save($user)) {
                $this->Flash->success('Usuario actualizado.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('No se pudo actualizar el usuario.');
        }

        $this->set(compact('user'));
    }

    /**
     * Elimina un usuario.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $user = $this->Users->get($id);

        if ($this->Users->delete($user)) {
            $this->Flash->success('Usuario eliminado.');
        } else {
            $this->Flash->error('No se pudo eliminar el usuario.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
