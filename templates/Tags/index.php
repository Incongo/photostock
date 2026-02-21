<?php
$this->assign('title', 'Etiquetas');
?>

<h1 class="text-2xl font-semibold mb-6">Etiquetas</h1>

<a href="/tags/add"
   class="inline-block mb-6 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
    Nueva etiqueta
</a>

<?php if ($tags->isEmpty()): ?>
    <p class="text-gray-600">Aún no hay etiquetas.</p>
<?php else: ?>
    <ul class="space-y-2">
        <?php foreach ($tags as $tag): ?>
            <li class="flex items-center justify-between bg-white p-3 rounded shadow">
                <a href="/tags/<?= $tag->id ?>" class="text-blue-600 hover:underline">
                    <?= h($tag->name) ?>
                </a>

                <div class="flex items-center gap-4 text-sm">
                    <a href="/tags/edit/<?= $tag->id ?>" class="text-gray-600 hover:text-black">
                        Editar
                    </a>

                    <?= $this->Form->postLink(
                        'Eliminar',
                        "/tags/delete/{$tag->id}",
                        [
                            'confirm' => '¿Seguro que deseas eliminar esta etiqueta?',
                            'class' => 'text-red-600 hover:text-red-800'
                        ]
                    ) ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
