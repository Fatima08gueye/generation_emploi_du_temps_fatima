<?php include_once APPPATH.'views/layout.php';?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Serie</h2>
    <?php echo form_open("C_serie/change/{$serie->idSerie}", ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Formulaire de Modification</legend>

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
        <!-- Code Niveau -->
        <div class="form-group">
            <label for="codeSerie" class="form-label mt-4">Code Serie</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'codeSerie',
                    'value' => set_value('codeSerie', $serie->codeSerie),
                    'placeholder' => 'Code Serie',
                    'class' => 'form-control'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('codeSerie', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Libellé -->
        <div class="form-group">
            <label for="libelle" class="form-label mt-4">Libellé</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'libelle',
                    'value' => set_value('libelle', $serie->libelle),
                    'placeholder' => 'Libellé',
                    'class' => 'form-control'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Boutons -->
        <div class="form-group mt-4">
            <div class="col-lg-10">
                <?php 
                echo form_submit([
                    'name' => 'submit',
                    'value' => 'Modifier',
                    'class' => 'btn btn-primary'
                ]); 
                ?>
                <?php 
                echo anchor('C_serie', 'Retour', ['class' => 'btn btn-outline-secondary']); 
                ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->