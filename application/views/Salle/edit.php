<?php include_once APPPATH.'views/layout.php';?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Salle</h2>
    <?php echo form_open("C_salle/change/{$salle->idSalle}", ['class' => 'form-horizontal']); ?>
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

        <!-- libelle Salle -->
        <div class="form-group">
            <label for="libelleSalle" class="form-label mt-4">Libelle Salle</label>
            <div class="col-lg-5">
                <?php 
                $options = [
                    '' => ' --Sélectionner un type de salle-- ',
                    'Salle 1' => 'Salle 1',
                    'Salle 2' => 'Salle 2',
                    'Salle 3' => 'Salle 3',
                    'Salle 4' => 'Salle 4',
                    'Salle 5' => 'Salle 5',
                    'Salle 6' => 'Salle 6',
                    'Salle 7' => 'Salle 7',
                    'Salle 8' => 'Salle 8',
                    'Salle 9' => 'Salle 9',
                    'Salle 10' => 'Salle 10',
                    'Labo PC' => 'Labo PC',
                    'Labo SVT' => 'Labo SVT',
                    'Labo Technique' => 'Labo Technique',
                    'Pas de salle' => 'Pas de salle',
                ];
                
                echo form_dropdown(
                    'libelleSalle', 
                    $options, 
                    set_value('libelleSalle', $salle->libelleSalle), 
                    ['class' => 'form-control', 'id' => 'libelleSalle']
                ); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('libelleSalle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- type Salle -->
        <div class="form-group">
            <label for="typeSalle" class="form-label mt-4">Type Salle</label>
            <div class="col-lg-5">
                <?php 
                $options = [
                  '' => 'Sélectionner un type de salle',
                    'Salle de Classe' => 'Salle de Classe',
                    'laboratoire' => 'Laboratoire',
                ];
                
                echo form_dropdown(
                    'typeSalle', 
                    $options, 
                    set_value('typeSalle', $salle->typeSalle), 
                    ['class' => 'form-control', 'id' => 'typeSalle']
                ); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('typeSalle', '<div class="text-danger">', '</div>'); ?>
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
                echo anchor('C_salle', 'Retour', ['class' => 'btn btn-outline-secondary']); 
                ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->