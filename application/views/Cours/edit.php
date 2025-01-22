<?php include_once APPPATH.'views/layout.php';?>
<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier un Cours</h2>

    <form method="post" action="<?= site_url('C_cours/edit/'.$cours->idCours); ?>">

        <div class="form-group">
            <label for="idDiscipline" class="form-label mt-4">Discipline</label>
            <div class="col-lg-5">
                <select name="idDiscipline" class="form-control">
                    <option value="">-- Sélectionnez un Discipline --</option>
                    <?php foreach ($disciplines as $discipline): ?>
                        <option value="<?= $discipline->idDiscipline; ?>" <?= set_select('idDiscipline', $discipline->idDiscipline, $discipline->idDiscipline == $cours->idDiscipline); ?>>
                            <?= $discipline->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idDiscipline', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="idSalle" class="form-label mt-4">Salle</label>
            <div class="col-lg-5">
                <select name="idSalle" class="form-control">
                    <option value="">-- Sélectionnez un Salle --</option>
                    <?php foreach ($salles as $salle): ?>
                        <option value="<?= $salle->idSalle; ?>" <?= set_select('idSalle', $salle->idSalle, $salle->idSalle == $cours->idSalle); ?>>
                            <?= $salle->libelleSalle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idSalle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="idProfesseur" class="form-label mt-4">Professeur</label>
            <div class="col-lg-5">
                <select name="idProfesseur" class="form-control">
                    <option value="">-- Sélectionnez un Professeur --</option>
                    <?php foreach ($professeurs as $professeur): ?>
                        <option value="<?= $professeur->idProfesseur; ?>" <?= set_select('idProfesseur', $professeur->idProfesseur, $professeur->idProfesseur == $cours->idProfesseur); ?>>
                            <?= $professeur->nomProfesseur; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idProfesseur', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="idClasse" class="form-label mt-4">Classe</label>
            <div class="col-lg-5">
                <select name="idClasse" class="form-control">
                    <option value="">-- Sélectionnez un Classe --</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?= $classe->idClasse; ?>" <?= set_select('idClasse', $classe->idClasse, $classe->idClasse == $cours->idClasse); ?>>
                            <?= $classe->nomClasse; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idClasse', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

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
                echo anchor('C_cours', 'Retour', ['class' => 'btn btn-outline-primary']); 
                ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>
