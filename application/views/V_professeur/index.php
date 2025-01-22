<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des Professeurs</h2>
    <a href="<?= site_url('C_professeur/create'); ?>" class="btn btn-primary">Ajouter un Professeur</a>
    <table class="table table-hover">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Email Pro</th>
            <th>Corps Professoral</th>
            <th>IEN</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($professeurs as $professeur): ?>
        <tr>
            <td><?= $professeur->idProfesseur; ?></td>
            <td><?= $professeur->nomProfesseur; ?></td>
            <td><?= $professeur->prenomProfesseur; ?></td>
            <td><?= $professeur->email; ?></td>
            <td><?= $professeur->emailPro; ?></td>
            <td><?= $professeur->corps_libelle; ?></td>
            <td><?= $professeur->IEN; ?></td>
            <td>
                <a href="<?= site_url('C_professeur/edit/'.$professeur->idProfesseur); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?= site_url('C_professeur/delete/'.$professeur->idProfesseur); ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce professeur ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>