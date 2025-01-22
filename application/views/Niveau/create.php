<?php include_once APPPATH.'views/layout.php';?>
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
    <?php echo form_open('C_niveau/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter un Niveau</legend>

            <!-- Champ pour Code Niveau -->
            <div class="form-group">
                <label for="codeNiveau" class="form-label mt-4">Code Niveau</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'codeNiveau', 'placeholder' => 'Code Niveau', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('codeNiveau', '<div class="text-danger">', '</div>'); ?>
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
                    <?php echo anchor('C_niveau/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->