<?php
$this->assign('title', $photo->title ?: 'Foto');
?>
<?php if (!empty($photo->tags)): ?>
    <div class="mb-4">
        <?php foreach ($photo->tags as $tag): ?>
            <a href="/tags/<?= $tag->id ?>"
               class="inline-block bg-gray-200 px-2 py-1 rounded text-sm mr-1 hover:bg-gray-300">
                <?= h($tag->name) ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>


<div class="max-w-3xl mx-auto">

    <img src="/uploads/<?= h($photo->filename) ?>"
         class="w-full rounded shadow mb-6">

    <h1 class="text-2xl font-semibold mb-2">
        <?= h($photo->title ?: $photo->original_name) ?>
    </h1>

    <?php if ($photo->description): ?>
        <p class="text-gray-700 mb-4"><?= nl2br(h($photo->description)) ?></p>
    <?php endif; ?>

    <p class="text-sm text-gray-500">
        Subida el <?= $photo->created->format('d/m/Y H:i') ?>
    </p>

</div>
