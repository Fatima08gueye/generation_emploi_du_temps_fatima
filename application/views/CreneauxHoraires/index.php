<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h3>Liste des Créneaux Horaires</h3>
    <a class="btn btn-primary" href="<?php echo site_url('C_creneauxhoraires/create'); ?>">Ajouter un Créneau</a>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Heure de Début</th>
                <th>Heure de Fin</th>
                <th>Jour</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($creneaux)): ?>
                <?php foreach ($creneaux as $creneau): ?>
                    <tr>
                        <td><?php echo $creneau->idCreneau; ?></td>
                        <td><?php echo $creneau->heureDebut; ?></td>
                        <td><?php echo $creneau->heureFin; ?></td>
                        <td><?php echo $creneau->jour; ?></td>
                        <td>
                            <a class="btn btn-primary" href="<?php echo site_url('C_creneauxhoraires/update/'.$creneau->idCreneau); ?>">Modifier</a>
                            <a class="btn btn-danger" href="<?php echo site_url('C_creneauxhoraires/delete/'.$creneau->idCreneau); ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce créneau ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">Aucun créneau horaire trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
