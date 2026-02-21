<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $this->fetch('title') ?> — Photostock
    </title>

    <?= $this->Html->css('build.css') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="bg-white shadow-sm">
        <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
            <div class="text-xl font-semibold">
                <a href="/" class="hover:text-blue-600 transition">Photostock</a>
            </div>

            <ul class="flex items-center gap-6 text-sm">
                <li><a href="/" class="hover:text-blue-600 transition">Inicio</a></li>
                <li><a href="/photos" class="hover:text-blue-600 transition">Fotos</a></li>
                <li><a href="/tags" class="hover:text-blue-600 transition">Etiquetas</a></li>
            </ul>
        </nav>
    </header>

    <!-- FLASH MESSAGES -->
    <section class="container mx-auto px-4 mt-6">
        <?php foreach (['flash', 'auth'] as $key): ?>
            <?php if ($this->Flash->render($key)): ?>
                <div class="mb-4">
                    <?= $this->Flash->render($key, [
                        'params' => [
                            'class' => 'p-4 rounded bg-blue-100 text-blue-800 border border-blue-200'
                        ]
                    ]) ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </section>

    <!-- MAIN CONTENT -->
    <main class="container mx-auto px-4 py-8 flex-1">
        <?= $this->fetch('content') ?>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t py-4 text-center text-sm text-gray-500">
        Photostock © <?= date('Y') ?>
    </footer>

    <?= $this->fetch('script') ?>
</body>
</html>

<?php
/**
 * ---------------------------------------------------------
 *  NOTAS DEL LAYOUT — PHOTOSTOCK (CakePHP 5 + TailwindCSS)
 * ---------------------------------------------------------
 *
 * BLOQUES DISPONIBLES:
 *  - $this->fetch('title')     → Título de la página
 *  - $this->fetch('content')   → Contenido principal
 *  - $this->fetch('css')       → CSS adicional por vista
 *  - $this->fetch('script')    → Scripts adicionales por vista
 *
 * ESTRUCTURA:
 *  - Navbar superior minimalista
 *  - Contenedor central (max-width controlado por Tailwind)
 *  - Sistema de mensajes flash estilizado
 *  - Footer simple y discreto
 *
 * ESTILOS:
 *  - TailwindCSS compilado en /webroot/css/build.css
 *  - app.css contiene las directivas base de Tailwind
 *
 * BUENAS PRÁCTICAS:
 *  - Mantener las vistas limpias, sin HTML repetido
 *  - Usar helpers de CakePHP para formularios, enlaces y assets
 *  - Evitar lógica en las vistas; solo presentación
 *  - Añadir CSS/JS por vista usando los bloques correspondientes
 *
 * OBJETIVO:
 *  - Layout minimalista, escalable y fácil de mantener
 *  - Base sólida para todas las vistas de Photostock
 *
 * ---------------------------------------------------------
 */
?>
