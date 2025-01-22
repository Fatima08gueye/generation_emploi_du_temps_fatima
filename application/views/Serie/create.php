<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_serie/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter une Serie</legend>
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
            <!-- Champ pour Code Niveau -->
            <div class="form-group">
                <label for="codeSerie" class="form-label mt-4">Code Série</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'codeSerie', 'placeholder' => 'Code Série', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('codeSerie', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Champ pour Libellé -->
            <div class="form-group">
                <label for="libelle" class="form-label mt-4">Libellé</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'libelle', 'placeholder' => 'Libellé', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Boutons de soumission et de retour -->
            <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_serie/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->