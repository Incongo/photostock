<?php
$this->assign('title', 'Subir foto');
?>

<h1 class="text-2xl font-semibold mb-6">Subir una foto</h1>

<div class="bg-white p-6 rounded shadow max-w-lg">
    <?= $this->Form->create($photo, ['type' => 'file']) ?>

    <div class="mb-4">
        <?= $this->Form->control('title', [
            'label' => 'Título',
            'class' => 'border rounded w-full p-2'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $this->Form->control('description', [
            'label' => 'Descripción',
            'type' => 'textarea',
            'class' => 'border rounded w-full p-2'
        ]) ?>
    </div>

    <div class="mb-4">
        <?= $this->Form->control('file', [
            'label' => 'Archivo',
            'type' => 'file',
            'class' => 'border rounded w-full p-2'
        ]) ?>
    </div>
<div class="mb-4">
    <?= $this->Form->control('tags', [
        'label' => 'Etiquetas',
        'type' => 'select',
        'multiple' => true,
        'options' => $tagsList,
        'class' => 'border rounded w-full p-2 h-32'
    ]) ?>
</div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Subir foto
    </button>

    <?= $this->Form->end() ?>
</div>
