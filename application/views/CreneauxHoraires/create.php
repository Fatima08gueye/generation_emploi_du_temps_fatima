<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_creneauxhoraires/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter un Créneau Horaire</legend>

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
            <!-- Champ pour Heure de Début -->
            <div class="form-group">
                <label for="heureDebut" class="form-label mt-4">Heure de Début</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'heureDebut', 'type' => 'time', 'placeholder' => 'Heure de Début', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('heureDebut', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Champ pour Heure de Fin -->
            <div class="form-group">
                <label for="heureFin" class="form-label mt-4">Heure de Fin</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'heureFin', 'type' => 'time', 'placeholder' => 'Heure de Fin', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('heureFin', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Champ pour Jour -->
             <!-- Champ pour Jour avec sélection -->
             <div class="form-group">
                <label for="jour" class="form-label mt-4">Jour</label>
                <div class="col-md-5">
                    <?php 
                    $options = [
                        '' => 'Sélectionner un jour',
                        'Lundi' => 'Lundi',
                        'Mardi' => 'Mardi',
                        'Mercredi' => 'Mercredi',
                        'Jeudi' => 'Jeudi',
                        'Vendredi' => 'Vendredi',
                        'Samedi' => 'Samedi'
                    ];
                    echo form_dropdown('jour', $options, '', ['class' => 'form-control']);
                    ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('jour', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Boutons de soumission et de retour -->
            <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_creneauxhoraires/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->
