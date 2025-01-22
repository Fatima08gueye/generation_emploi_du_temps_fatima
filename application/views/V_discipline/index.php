<?php include_once FCPATH.'application/views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h1>Liste des Disciplines</h1>

    <!-- Lien pour ajouter une nouvelle discipline -->
    <a href="<?php echo site_url('C_discipline/create'); ?>" class="btn btn-primary">Ajouter une discipline</a>
    <?php if ($this->session->flashdata('msg')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('msg'); ?></div>
    <?php endif; ?>
    <table class=" table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>CodeDiscipline</th>
                <th>Libelle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($disciplines as $discipline): ?>
            <tr>
                <td><?php echo $discipline->idDiscipline; ?></td>
                <td><?php echo $discipline->codeDiscipline; ?></td>
                <td><?php echo $discipline->libelle; ?></td>

                <!-- <td><g?php echo $discipline->description; ?></td> -->
                <td>
                <a href="<?php echo site_url('C_discipline/edit/' . $discipline->idDiscipline); ?>" class="btn btn-primary">Modifier</a>
                <a href="<?php echo site_url('C_discipline/delete/' . $discipline->idDiscipline); ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette discipline ?')" class="btn btn-danger">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
