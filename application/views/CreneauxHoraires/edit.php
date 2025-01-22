<?php include_once APPPATH.'views/layout.php';?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Créneau</h2>
    <?php echo form_open("C_creneauxhoraires/change/{$creneau->idCreneau}", ['class' => 'form-horizontal']); ?>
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
        <!-- Heure Début -->
        <div class="form-group">
            <label for="heureDebut" class="form-label mt-4">Heure Début</label>
            <div class="col-md-5">
                <?php echo form_input([
                    'name' => 'heureDebut',
                    'value' => set_value('heureDebut', $creneau->heureDebut),
                    'class' => 'form-control',
                    'type' => 'time',
                ]); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('heureDebut', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Heure Fin -->
        <div class="form-group">
            <label for="heureFin" class="form-label mt-4">Heure Fin</label>
            <div class="col-md-5">
                <?php echo form_input([
                    'name' => 'heureFin',
                    'value' => set_value('heureFin', $creneau->heureFin),
                    'class' => 'form-control',
                    'type' => 'time',
                ]); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('heureFin', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Jour -->
        <div class="form-group">
            <label for="jour" class="form-label mt-4">Jour</label>
            <div class="col-md-5">
                <?php echo form_dropdown('jour', [
                    'Lundi' => 'Lundi',
                    'Mardi' => 'Mardi',
                    'Mercredi' => 'Mercredi',
                    'Jeudi' => 'Jeudi',
                    'Vendredi' => 'Vendredi',
                    'Samedi' => 'Samedi',
                ], set_value('jour', $creneau->jour), ['class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('jour', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Boutons -->
        <div class="form-group mt-4">
            <div class="col-md-10">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Modifier', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_creneauxhoraires/index', 'Retour', ['class' => 'btn btn-outline-secondary']); ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>
