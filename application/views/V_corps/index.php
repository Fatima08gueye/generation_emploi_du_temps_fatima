<?php include_once FCPATH.'application/views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Corps Professoraux</h2>
    <a href="<?= site_url('C_corps/create'); ?>" class="btn btn-primary">Ajouter un Corps</a>
    <?php if ($this->session->flashdata('msg')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('msg'); ?></div>
    <?php endif; ?>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Libellé</th>
                <th>Code</th>
                <th>Crédit Horaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($corps as $corps_item): ?>
        <tr>
            <td><?= $corps_item->idCorps; ?></td>
            <td><?= $corps_item->libelle; ?></td>
            <td><?= $corps_item->code; ?></td>
            <td><?= $corps_item->tauxHoraire; ?></td>
            <td>
                <a href="<?= site_url('C_corps/edit/'.$corps_item->idCorps); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?= site_url('C_corps/delete/'.$corps_item->idCorps); ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce corps ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
