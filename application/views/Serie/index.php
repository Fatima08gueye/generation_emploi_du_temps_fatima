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
    <h3>Liste des Series</h3>
    <!-- <a href="C_niveau/create">Ajouter un Niveau</a> -->
    <a class="btn btn-primary" href="<?php echo site_url('C_serie/create'); ?>">Ajouter une Serie</a>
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
        <?php if (!empty($series)): ?>
            <?php foreach ($series as $serie): ?>
                <tr>
                    <td><?php echo $serie->idSerie; ?></td>
                    <td><?php echo $serie->codeSerie; ?></td>
                    <td><?php echo $serie->libelle; ?></td>
                    <td>
                        <a class="btn btn-primary" href="<?php echo site_url('C_serie/update/'.$serie->idSerie); ?>">Modifier</a>
                        <a class="btn btn-danger" href="<?php echo site_url('C_serie/delete/'.$serie->idSerie); ?>" onclick="return confirm('Voulez-vous vraiment supprimer ce niveau ?');">Supprimer</a>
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

