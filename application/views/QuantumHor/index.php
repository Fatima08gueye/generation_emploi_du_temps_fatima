<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des QuantumHoraires</h2>
    <?= anchor('C_quantumhor/create', 'Ajouter un QuantumHoraire', ['class' => 'btn btn-primary']); ?>
    <!-- <?php if ($this->session->flashdata('msg')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('msg'); ?></div>
    <?php endif; ?> -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <!-- <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?> -->
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre d'heures total</th>
                <th>Niveau</th>
                <th>Série</th>
                <th>Discipline</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quantumhor as $item): ?>
                <tr>
                    <td><?= $item->idQuantum; ?></td>
                    <td><?= $item->nbheuresTotal; ?></td>
                    <td><?= $item->niveau; ?></td>
                    <td><?= $item->serie; ?></td>
                    <td><?= $item->discipline; ?></td>

                    <td>
                        <?= anchor('C_quantumhor/update/'.$item->idQuantum, 'Modifier', ['class' => 'btn btn-primary']); ?>
                        <?= anchor('C_quantumhor/delete/'.$item->idQuantum, 'Supprimer', [
                            'class' => 'btn btn-danger',
                            'onclick' => "return confirm('Voulez-vous vraiment supprimer ce QuantumHoraire ?');",
                        ]); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
