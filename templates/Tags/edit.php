<?php
$this->assign('title', 'Editar etiqueta');
?>

<h1 class="text-2xl font-semibold mb-6">Editar etiqueta</h1>

<div class="bg-white p-6 rounded shadow max-w-lg">
    <?= $this->Form->create($tag) ?>

    <div class="mb-4">
        <?= $this->Form->control('name', [
            'label' => 'Nombre',
            'class' => 'border rounded w-full p-2'
        ]) ?>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        Guardar cambios
    </button>

    <?= $this->Form->end() ?>
</div>
