<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_salle/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter un Salle</legend>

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

            <!-- Select pour Libelle Salle -->
            <div class="form-group">
                <label for="libelleSalle" class="form-label mt-4">Libelle Salle</label>
                <div class="col-md-5">
                    <select name="libelleSalle" class="form-control" required>
                        <option value="">-- Sélectionner un type de Classe --</option>
                        <option value="Salle 1">Salle 1</option>
                        <option value="Salle 2">Salle 2</option>
                        <option value="Salle 3">Salle 3</option>
                        <option value="Salle 4">Salle 4</option>
                        <option value="Salle 5">Salle 5</option>
                        <option value="Salle 6">Salle 6</option>
                        <option value="Salle 7">Salle 7</option>
                        <option value="Salle 8">Salle 8</option>
                        <option value="Salle 9">Salle 9</option>
                        <option value="Salle 10">Salle 10</option>
                        <option value="Salle 11">Salle 11</option>
                        <option value="Salle 12">Salle 12</option>
                        <option value="Salle informatique">Salle informatique</option>
                        <option value="Labo PC">Labo PC</option>
                        <option value="Labo SVT">Labo SVT</option>
                        <option value="Labo Technique">Labo Technique</option>
                        <option value="Pas de salle">Pas de Salle</option>
                        <option value="Terrain de sport">Terrain de Sport</option>

                    </select>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('libelleSalle', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>

            <!-- Select pour type Salle -->
            <div class="form-group">
                <label for="typeSalle" class="form-label mt-4">idtypeSalle</label>
                <div class="col-md-5">
                    <select name="idtypeSalle" class="form-control" required>
                    <!-- <option value="">-- Sélectionner un type de Salle --</option> -->
                        <option value="Salle de Classe">Salle de Classe</option>
                        <option value="Salle informatique">Salle informatique</option>
                        <option value="laboratoire">Laboratoire</option>
                        <option value="Pas de Salle">Pas de Salle</option>
                        <option value="Terrain">Terrain</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('idtypeSalle', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>


            <!-- Boutons de soumission et de retour -->
            <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_salle/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->