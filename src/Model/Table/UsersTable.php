<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Tabla de usuarios.
 *
 * Define:
 * - nombre de tabla
 * - clave primaria
 * - comportamiento de timestamps
 * - validaciones básicas
 */
class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // Tabla física en la base de datos
        $this->setTable('users');

        // Clave primaria
        $this->setPrimaryKey('id');

        // Añade automáticamente created y modified
        $this->addBehavior('Timestamp');
    }

    /**
     * Validaciones de campos de usuario.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->notEmptyString('name', 'El nombre es obligatorio.')
            ->notEmptyString('email', 'El email es obligatorio.')
            ->email('email', false, 'El email no es válido.')
            ->notEmptyString('password', 'La contraseña es obligatoria.');

        return $validator;
    }
}
