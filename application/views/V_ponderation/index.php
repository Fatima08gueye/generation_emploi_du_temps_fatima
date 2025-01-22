<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Pondérations</h2>
    <a href="<?= site_url('C_ponderation/create'); ?>" class="btn btn-primary">Ajouter une Pondération</a>
    <?php if ($this->session->flashdata('msg')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('msg'); ?></div>
    <?php endif; ?>
    <table class="table table-hover">
        <tr>
            <th>ID</th>
            <th>Pondération</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($ponderations as $ponderation): ?>
        <tr>
            <td><?= $ponderation->idPonderation; ?></td>
            <td><?= $ponderation->codePonderation; ?></td>
            <td><?= $ponderation->niveau; ?></td>
            <td>
                <a href="<?= site_url('C_ponderation/edit/'.$ponderation->idPonderation); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?= site_url('C_ponderation/delete/'.$ponderation->idPonderation); ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette pondération ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
