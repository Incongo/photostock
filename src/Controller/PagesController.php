<?php
declare(strict_types=1);

namespace App\Controller;

class PagesController extends AppController
{
    /**
     * Página de inicio (Home)
     *
     * - Renderiza templates/Pages/home.php
     * - Pasa un array $photos (vacío por ahora)
     * - Preparado para integrar PhotoTable más adelante
     */
    public function home()
    {
        // En el futuro: $photos = $this->fetchTable('Photos')->find()->limit(8)->all();
        $photos = [];

        $this->set(compact('photos'));
    }
}
