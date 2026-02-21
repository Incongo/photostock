<?php
$this->assign('title', $tag->name);
?>

<h1 class="text-2xl font-semibold mb-6">
    Etiqueta: <?= h($tag->name) ?>
</h1>

<?php if (empty($tag->photos)): ?>
    <p class="text-gray-600">No hay fotos asociadas a esta etiqueta.</p>
<?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        <?php foreach ($tag->photos as $photo): ?>
            <a href="/photos/<?= $photo->id ?>" class="block bg-white rounded shadow overflow-hidden">
                <img src="/uploads/<?= h($photo->filename) ?>"
                     class="w-full h-40 object-cover">
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
