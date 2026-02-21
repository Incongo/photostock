<?php
$this->assign('title', 'Inicio');
?>

<div class="text-center py-20">

    <h1 class="text-4xl font-semibold text-gray-800 mb-4">
        Bienvenido a Photostock
    </h1>

    <p class="text-gray-600 max-w-xl mx-auto mb-10">
        Gestiona tus fotografías de forma sencilla. Organiza, etiqueta y encuentra tus imágenes sin esfuerzo.
    </p>

    <a href="/photos/add"
       class="inline-block bg-blue-600 text-white px-6 py-3 rounded shadow hover:bg-blue-700 transition">
        Subir una foto
    </a>
</div>

<!-- GRID DE FOTOS (si existieran) -->
<?php if (!empty($photos)): ?>
    <section class="container mx-auto px-4 mt-16">
        <h2 class="text-xl font-semibold mb-6">Tus fotos recientes</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <?php foreach ($photos as $photo): ?>
                <div class="bg-white rounded shadow overflow-hidden">
                    <img src="/uploads/<?= h($photo->filename) ?>" alt="" class="w-full h-40 object-cover">
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
