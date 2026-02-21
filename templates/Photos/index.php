<?php
$this->assign('title', 'Fotos');
?>

<h1 class="text-2xl font-semibold mb-6">Fotos</h1>

<a href="/photos/add"
   class="inline-block mb-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
    Subir nueva foto
</a>

<?php if ($photos->isEmpty()): ?>
    <p class="text-gray-600">Aún no has subido ninguna foto.</p>
<?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        <?php foreach ($photos as $photo): ?>
            <a href="/photos/<?= $photo->id ?>" class="block bg-white rounded shadow overflow-hidden">
                <img src="/uploads/<?= h($photo->filename) ?>" class="w-full h-40 object-cover">
                <?php if (!empty($photo->tags)): ?>
    <div class="p-2 text-xs text-gray-600">
        <?php foreach ($photo->tags as $tag): ?>
            <span class="inline-block bg-gray-200 px-2 py-1 rounded mr-1">
                <?= h($tag->name) ?>
            </span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
