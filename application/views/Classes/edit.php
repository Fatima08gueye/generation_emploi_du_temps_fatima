<?php include_once APPPATH.'views/layout.php';?>
<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier une Classe</h2>
    <?php echo form_open("C_classes/change/{$classes->idClasse}", ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Formulaire de Modification</legend>

        <!-- Nom de la Classe -->
        <div class="form-group">
            <label for="nomClasse" class="form-label mt-4">Nom de la Classe</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'nomClasse',
                    'value' => set_value('nomClasse', $classes->nomClasse),
                    'placeholder' => 'Nom de la Classe',
                    'class' => 'form-control'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('nomClasse', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Niveau -->
        <div class="form-group">
            <label for="idNiveau" class="form-label mt-4">Niveau</label>
            <div class="col-lg-5">
                <select name="idNiveau" class="form-control">
                    <option value="">-- Sélectionnez un Niveau --</option>
                    <?php foreach ($niveaux as $niveau): ?>
                        <option value="<?= $niveau->idNiveau; ?>" <?= set_select('idNiveau', $niveau->idNiveau, $niveau->idNiveau == $classes->idNiveau); ?>>
                            <?= $niveau->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idNiveau', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Salle -->
        <div class="form-group">
            <label for="idSalle" class="form-label mt-4">Salle</label>
            <div class="col-lg-5">
                <select name="idSalle" class="form-control">
                    <option value="">-- Sélectionnez une Salle --</option>
                    <option value="-99">Pas de Salle</option>
                    <?php foreach ($salles as $salle): ?>
                        <option value="<?= $salle->idSalle; ?>" <?= set_select('idSalle', $salle->idSalle, $salle->idSalle == $classes->idSalle); ?>>
                            <?= $salle->libelleSalle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idSalle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Série -->
        <div class="form-group">
            <label for="idSerie" class="form-label mt-4">Série</label>
            <div class="col-lg-5">
                <select name="idSerie" class="form-control">
                    <option value="">-- Sélectionnez une Série --</option>
                    <?php foreach ($series as $serie): ?>
                        <option value="<?= $serie->idSerie; ?>" <?= set_select('idSerie', $serie->idSerie, $serie->idSerie == $classes->idSerie); ?>>
                            <?= $serie->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idSerie', '<div class="text-danger">', '</div>'); ?>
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
                echo anchor('C_classes', 'Retour', ['class' => 'btn btn-outline-primary']); 
                ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>

<!-- <?php include_once('footer.php');?> -->
