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
    <h3>Liste des Niveaux</h3>
    <!-- <a href="C_niveau/create">Ajouter un Niveau</a> -->
    <!-- <a href="<?php echo site_url('C_niveau/create'); ?>">Ajouter un Niveau</a> -->
    <?= anchor('C_niveau/create', 'Ajouter un Niveau', ['class' => 'btn btn-primary']); ?>
    <table class="table table-hover">
      <thead>
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Libellé</th>
            <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($niveaux)): ?>
            <?php foreach ($niveaux as $niveau): ?>
                <tr>
                    <td><?php echo $niveau->idNiveau; ?></td>
                    <td><?php echo $niveau->codeNiveau; ?></td>
                    <td><?php echo $niveau->libelle; ?></td>
                    <td>
                        <a class="btn btn-primary" href="<?php echo site_url('C_niveau/update/'.$niveau->idNiveau); ?>">Modifier</a>
                        <a class="btn btn-danger" href="<?php echo site_url('C_niveau/delete/'.$niveau->idNiveau); ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce niveau ?');">Supprimer</a>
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

