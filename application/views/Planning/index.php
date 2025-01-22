<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
<h3>Liste des plannings</h3>
<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Classe</th>
            <th>Professeur</th>
            <th>Discipline</th>
            <th>Salle</th>
            <th>Jour</th>
            <th>Heure Début</th>
            <th>Heure Fin</th>
            
            
            
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($plannings)): ?>
            <?php foreach ($plannings as $planning): ?>
                <tr>
                    <td><?= $planning['id_planning_horaire']; ?></td>
                    <td><?= $planning['nomClasse']; ?></td>
                    <td><?= $planning['nomProfesseur']; ?></td>
                    <td><?= $planning['codeDiscipline']; ?></td>
                    <td><?= $planning['libelleSalle']; ?></td>
                    <td><?= $planning['jour_planning']; ?></td>
                    <td><?= $planning['heure_debut']; ?></td>
                    <td><?= $planning['heure_fin']; ?></td>
                    
                    
                    
                    <td><?= $planning['libelleSalle']; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8">Aucun planning trouvé.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</div>
