<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<?php include_once APPPATH.'views/layout.php';
 ?>
  <div class="container shadow-lg p-3 mb-5 bg-body rounded">
  <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>
    <h3>Liste des Salles</h3>
    <!-- <a href="C_niveau/create">Ajouter un Niveau</a> -->
    <a class="btn btn-primary" href="<?php echo site_url('C_salle/create'); ?>">Ajouter un Salle</a>
    <table class="table table-hover">
      <thead>
        <tr>
            <th>ID</th>
            <th>Libelle Salle</th>
            <th>Type Salle</th>
            <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($salles)): ?>
            <?php foreach ($salles as $salle): ?>
                <tr>
                    <td><?php echo $salle->idSalle; ?></td>
                    <td><?php echo $salle->libelleSalle; ?></td>
                    <td><?php echo $salle->typeSalle; ?></td>
                    <td>
                        <a class="btn btn-primary" href="<?php echo site_url('C_salle/update/'.$salle->idSalle); ?>">Modifier</a>
                        <a class="btn btn-danger" href="<?php echo site_url('C_salle/delete/'.$salle->idSalle); ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce salle ?');">Supprimer</a>
                    </td>
                </tr>     
            <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Aucune classe trouvée.</td>
                </tr>
            <?php endif; ?>
        
      </tbody>
    </table>
  </div>

