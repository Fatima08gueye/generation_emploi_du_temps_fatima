<?php include_once APPPATH.'views/layout.php';?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_classes/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter une Classe</legend>

            <!-- Champ pour Nom de la Classe -->
            <div class="form-group">
                <label for="nomClasse" class="form-label mt-4">Nom de la Classe</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'nomClasse', 'placeholder' => 'Nom de la Classe', 'class' => 'form-control']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('nomClasse', '<div class="text-danger">', '</div>'); ?>
                </div>
            </div>     

            <!-- Liste déroulante pour Niveau -->
            <div class="form-group">
                <label for="idNiveau" class="form-label mt-4">Niveau</label>
                <div class="col-md-5">
                    <select name="idNiveau" class="form-control">
                        <option value="">-- Sélectionner un Niveau --</option>
                        <?php if (!empty($niveaux)): ?>
                            <?php foreach ($niveaux as $niveau): ?>
                                <option value="<?= $niveau->idNiveau ?>"><?= $niveau->codeNiveau?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">Aucun niveau disponible</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <!-- Liste déroulante pour Salle -->
            <div class="form-group" id="salleField">
                <label for="idSalle" class="form-label mt-4">Salle</label>
                <div class="col-md-5">
                    <select name="idSalle" id="idSalle" class="form-control">
                        <option value="">-- Sélectionner une Salle --</option>
                        <option value="-99">Pas de Salle</option>
                        <?php foreach ($salles as $salle): ?>
                            <option value="<?= $salle->idSalle ?>"><?= $salle->libelleSalle ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>


<!-- Champ caché pour codeClasse -->
<input type="hidden" name="codeClasse" id="codeClasse" value="">


            <!-- Liste déroulante pour Série -->
            <div class="form-group">
                <label for="idSerie" class="form-label mt-4">Série</label>
                <div class="col-md-5">
                    <select name="idSerie" class="form-control">
                        <option value="">-- Sélectionner une Série --</option>
                        <?php foreach ($series as $serie): ?>
                            <option value="<?= $serie->idSerie ?>"><?= $serie->libelle ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>


            <!-- Boutons de soumission et de retour -->
            <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_classes/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>


<!-- <script>
function toggleSalle() {
    const typeClasse = document.getElementById('typeClasse').value;
    const salleField = document.getElementById('salleField');
    const idSalle = document.getElementById('idSalle');

    if (typeClasse === 'Nomade') {
        salleField.style.display = 'none';
        idSalle.value = '-99';  // Fixer la valeur pour les salles nomades
    } else {
        salleField.style.display = 'block';
        idSalle.value = '';  // Réinitialiser la valeur pour les salles fixes
    }
}
</script> -->


<!-- <script>
function handleTypeClasseChange() {
    const typeClasse = document.getElementById('typeClasse').value;
    const salleField = document.getElementById('salleField');
    const idSalle = document.getElementById('idSalle');
    const codeClasse = document.getElementById('codeClasse');

    if (typeClasse === 'Nomade') {
        // Cacher le champ salle et attribuer -99 à codeClasse et idSalle
        salleField.style.display = 'none';
        idSalle.value = '-99';
        codeClasse.value = '-99';
    } else if (typeClasse === 'Fixe') {
        // Afficher le champ salle et réinitialiser les valeurs
        salleField.style.display = 'block';
        idSalle.value = '';
        codeClasse.value = '';
    } else {
        // Réinitialisation par défaut
        salleField.style.display = 'block';
        idSalle.value = '';
        codeClasse.value = '';
    }
}
</script> -->
