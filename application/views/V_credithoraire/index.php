<?php include_once FCPATH.'application/views/layout.php'; ?>

<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Crédits Horaires</h2>
    <a href="<?= site_url('C_credithoraire/create'); ?>" class="btn btn-primary">Ajouter un Crédit Horaire</a>
    <table class="table table-hover">
        <tr>
            <th>ID</th>
            <th>Taux Horaire</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($credits as $credit): ?>
        <tr>
            <td><?= $credit->idCredit; ?></td>
            <td><?= $credit->tauxHoraire; ?></td>
            <td>
                <a href="<?= site_url('C_credithoraire/edit/'.$credit->idCredit); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?= site_url('C_credithoraire/delete/'.$credit->idCredit); ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce crédit ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
