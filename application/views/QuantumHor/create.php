<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_quantumhor/save', ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Ajouter un QuantumHoraire</legend>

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
            <!-- Champ pour le Nombre d'heures total -->
            <div class="form-group">
                <label for="nbheuresTotal" class="form-label mt-4">Nombre d'heures total</label>
                <div class="col-md-5">
                    <?php echo form_input(['name' => 'nbheuresTotal', 'type' => 'time', 'placeholder' => 'Nombre d\'heures total', 'class' => 'form-control', 'required' => 'required']); ?>
                </div>
                <div class="col-md-5">
                    <?php echo form_error('nbheuresTotal', '<div class="text-danger">', '</div>'); ?>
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
                                <option value="<?= $niveau->idNiveau; ?>"><?= $niveau->codeNiveau; ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">Aucun niveau disponible</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <!-- Liste déroulante pour Série -->
            <div class="form-group">
                <label for="idSerie" class="form-label mt-4">Série</label>
                <div class="col-md-5">
                    <select name="idSerie" class="form-control">
                        <option value="">-- Sélectionner une Série --</option>
                        <?php foreach ($series as $serie): ?>
                            <option value="<?= $serie->idSerie; ?>"><?= $serie->libelle; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Liste déroulante pour Discipline -->
            <div class="form-group">
                <label for="idDiscipline" class="form-label mt-4">Discipline</label>
                <div class="col-md-5">
                    <select name="idDiscipline" class="form-control">
                        <option value="">-- Sélectionner une Discipline --</option>
                        <?php foreach ($disciplines as $discipline): ?>
                            <option value="<?= $discipline->idDiscipline; ?>"><?= $discipline->libelle; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Boutons de soumission et de retour -->
            <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_quantumhor/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>