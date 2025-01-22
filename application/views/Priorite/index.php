<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Priorités</h2>
    <?= anchor('C_priorite/create', 'Ajouter une priorite', ['class' => 'btn btn-primary']); ?>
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
                <th>Discipline	</th>
                <th>Niveau</th>
                <th>Série</th>
                <th>Coefficient</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($priorite as $priorite): ?>
                <tr>
                    <td><?= $priorite->idPriorite; ?></td>
                    <td><?= $priorite->discipline; ?></td>
                    <td><?= $priorite->niveau; ?></td>
                    <td><?= $priorite->serie; ?></td>
                    <td><?= $priorite->coefficient; ?></td>
                    <td>
                        <?= anchor('C_priorite/update/'.$priorite->idPriorite, 'Modifier', ['class' => 'btn btn-primary']); ?>
                        <?= anchor('C_priorite/delete/'.$priorite->idPriorite, 'Supprimer', [
                            'class' => 'btn btn-danger',
                            'onclick' => "return confirm('Voulez-vous vraiment supprimer cette priorité ?');",
                        ]); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
