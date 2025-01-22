<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Cours</h2>
    <a href="<?= site_url('C_cours/create'); ?>" class="btn btn-primary">Ajouter un Cours</a>
    <table class="table table-hover">
        <tr>
            <th>ID</th>
            <th>Discipline</th>
            <th>Salle</th>
            <th>Professeur</th>
            <th>Classe</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($cours as $cours): ?>
        <tr>
            <td><?= $cours->idCours; ?></td>
            <td><?= $cours->discipline; ?></td>
            <td><?= $cours->salle; ?></td>
            <td><?= $cours->professeur; ?></td>
            <td><?= $cours->classe; ?></td>
            <td>
                <a href="<?= site_url('cours/edit/'.$cours->idCours); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?= site_url('cours/delete/'.$cours->idCours); ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
