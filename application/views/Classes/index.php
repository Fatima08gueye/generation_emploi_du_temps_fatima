<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Classes</h2>
    <?= anchor('C_classes/create', 'Ajouter une Classe', ['class' => 'btn btn-primary']); ?>
    <?php if ($this->session->flashdata('msg')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('msg'); ?></div>
    <?php endif; ?>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Niveau</th>
                <th>Salle</th>
                <th>Série</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($classes as $classe): ?>
                <tr>
                    <td><?= $classe->idClasse; ?></td>
                    <td><?= $classe->nomClasse; ?></td>
                    <td><?= $classe->niveau; ?></td>
                    <td><?= $classe->salle; ?></td>
                    <td><?= $classe->serie; ?></td>
                    <td>
                        <?= anchor('C_classes/update/'.$classe->idClasse, 'Modifier', ['class' => 'btn btn-primary']); ?>
                        <?= anchor('C_classes/delete/'.$classe->idClasse, 'Supprimer', [
                            'class' => 'btn btn-danger',
                            'onclick' => "return confirm('Voulez-vous vraiment supprimer cette classe ?');"
                        ]); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
