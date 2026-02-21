<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;
use Cake\Routing\Route\DashedRoute;

/**
 * ---------------------------------------------------------
 *  ROUTING — PHOTOSTOCK (CakePHP 5)
 * ---------------------------------------------------------
 *
 * Filosofía:
 *  - Rutas explícitas, sin fallback automáticos.
 *  - Nada de magia: cada URL debe estar definida.
 *  - Estructura limpia y fácil de mantener.
 *  - Documentación clara para onboarding futuro.
 *
 * Convenciones:
 *  - Controladores en plural (Photos, Tags…)
 *  - Acciones RESTful (index, view, add, edit, delete)
 *  - Home → PagesController::home()
 *
 * NOTA:
 *  - Se elimina el uso de Pages::display (no lo necesitamos).
 *  - Se eliminan fallback routes (no recomendadas en producción).
 * ---------------------------------------------------------
 */

return function (RouteBuilder $routes): void {

    // Clase de ruta por defecto
    $routes->setRouteClass(DashedRoute::class);

    // -------------------------------
    //  RUTAS PRINCIPALES
    // -------------------------------
    $routes->scope('/', function (RouteBuilder $builder): void {

        /**
         * HOME
         * GET /
         * Renderiza templates/Pages/home.php
         */
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'home']);

        /**
         * PHOTOS
         * CRUD básico (se completará cuando creemos el módulo)
         */
        $builder->connect('/photos', ['controller' => 'Photos', 'action' => 'index']);
        $builder->connect('/photos/add', ['controller' => 'Photos', 'action' => 'add']);
        $builder->connect('/photos/{id}', ['controller' => 'Photos', 'action' => 'view'])
            ->setPatterns(['id' => '\d+'])
            ->setPass(['id']);

        /**
         * TAGS
         * CRUD básico (se completará más adelante)
         */
        $builder->connect('/tags', ['controller' => 'Tags', 'action' => 'index']);
        $builder->connect('/tags/{id}', ['controller' => 'Tags', 'action' => 'view'])
            ->setPatterns(['id' => '\d+'])
            ->setPass(['id']);

        /**
         * NOTA IMPORTANTE:
         * No usamos fallback routes.
         * Cada ruta debe definirse explícitamente.
         * Esto evita comportamientos inesperados y URLs inconsistentes.
         */
    });
};
