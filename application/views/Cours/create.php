<?php include_once APPPATH.'views/layout.php';?>

<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Ajouter un Cours</h2>

    <form method="post" action="<?= site_url('C_cours/create'); ?>">

        <div class="form-group">
            <label for="idDiscipline" class="form-label mt-4">Discipline</label>
            <div class="col-md-5">
                <select name="idDiscipline" class="form-control">
                    <option value="">-- Sélectionner un Discipline --</option>
                    <?php if (!empty($disciplines)): ?>
                        <?php foreach ($disciplines as $discipline): ?>
                            <option value="<?= $discipline->idDiscipline ?>"><?= $discipline->libelle?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun discipline disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="idSalle" class="form-label mt-4">Salle</label>
            <div class="col-md-5">
                <select name="idSalle" class="form-control">
                    <option value="">-- Sélectionner un Discipline --</option>
                    <?php if (!empty($salles)): ?>
                        <?php foreach ($salles as $salle): ?>
                            <option value="<?= $salle->idSalle ?>"><?= $salle->libelleSalle?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun Salle disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="idProfesseur" class="form-label mt-4">Professeur</label>
            <div class="col-md-5">
                <select name="idProfesseur" class="form-control">
                    <option value="">-- Sélectionner un Professeur --</option>
                    <?php if (!empty($professeurs)): ?>
                        <?php foreach ($professeurs as $professeur): ?>
                            <option value="<?= $professeur->idProfesseur ?>"><?= $professeur->nomProfesseur?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun professeur disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>


        <div class="form-group">
            <label for="idClasse" class="form-label mt-4">Classe</label>
            <div class="col-md-5">
                <select name="idClasse" class="form-control">
                    <option value="">-- Sélectionner un Discipline --</option>
                    <?php if (!empty($classes)): ?>
                        <?php foreach ($classes as $classe): ?>
                            <option value="<?= $classe->idClasse ?>"><?= $classe->nomClasse?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun classe disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_cours/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>
