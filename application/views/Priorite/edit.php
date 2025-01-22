<?php include_once APPPATH . 'views/layout.php'; ?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2 class="text-center">Modifier un Priorite</h2>

    <!-- Affichage des messages flash -->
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

    <!-- Formulaire de modification -->
    <?php echo form_open("C_priorite/change/{$priorite->idPriorite}", ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Formulaire de Modification</legend>

        <!-- Sélection de la Discipline -->
        <div class="form-group">
            <label for="idDiscipline" class="form-label mt-4">Discipline</label>
            <div class="col-md-5">
                <select name="idDiscipline" class="form-control" required>
                    <option value="">-- Sélectionner une Discipline --</option>
                    <?php foreach ($disciplines as $discipline): ?>
                        <option value="<?= $discipline->idDiscipline; ?>" <?= $discipline->idDiscipline == $priorite->idDiscipline ? 'selected' : ''; ?>>
                            <?= $discipline->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('idDiscipline', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Sélection du Niveau -->
        <div class="form-group">
            <label for="idNiveau" class="form-label mt-4">Niveau</label>
            <div class="col-md-5">
                <select name="idNiveau" class="form-control" required>
                    <option value="">-- Sélectionner un Niveau --</option>
                    <?php foreach ($niveaux as $niveau): ?>
                        <option value="<?= $niveau->idNiveau; ?>" <?= $niveau->idNiveau == $priorite->idNiveau ? 'selected' : ''; ?>>
                            <?= $niveau->codeNiveau; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('idNiveau', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Sélection de la Série -->
        <div class="form-group">
            <label for="idSerie" class="form-label mt-4">Série</label>
            <div class="col-md-5">
                <select name="idSerie" class="form-control" required>
                    <option value="">-- Sélectionner une Série --</option>
                    <?php foreach ($series as $serie): ?>
                        <option value="<?= $serie->idSerie; ?>" <?= $serie->idSerie == $priorite->idSerie ? 'selected' : ''; ?>>
                            <?= $serie->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= form_error('idSerie', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Coefficient -->
        <div class="form-group">
            <label for="coefficient" class="form-label mt-4">Coefficient</label>
            <div class="col-md-5">
                <?= form_input([
                    'name' => 'coefficient',
                    'type' => 'number',
                    'value' => set_value('coefficient', $priorite->coefficient),
                    'class' => 'form-control',
                    'required' => true,
                ]); ?>
                <?= form_error('coefficient', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="form-group mt-4">
            <div class="col-md-10">
                <?= form_submit(['name' => 'submit', 'value' => 'Modifier', 'class' => 'btn btn-primary']); ?>
                <?= anchor('C_priorite/index', 'Retour', ['class' => 'btn btn-outline-secondary']); ?>
            </div>
        </div>
    </fieldset>
    <?php echo form_close(); ?>
</div>
