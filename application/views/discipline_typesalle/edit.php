<?php include_once APPPATH.'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <?php echo form_open('C_discipline_typesalle/change/'.$association->id, ['class' => 'form-horizontal']); ?>
        <fieldset>
            <legend>Modifier une association Discipline ↔ Type de Salle</legend>

            <!-- Message flash -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <!-- Liste déroulante pour Discipline -->
            <div class="form-group">
                <label for="idDiscipline" class="form-label mt-4">Discipline</label>
                <div class="col-md-5">
                    <select name="idDiscipline" class="form-control" required>
                        <option value="">-- Sélectionner une discipline --</option>
                        <?php foreach ($disciplines as $discipline): ?>
                            <option value="<?= $discipline->idDiscipline; ?>"
                                <?= ($discipline->idDiscipline == $association->idDiscipline) ? 'selected' : ''; ?>>
                                <?= $discipline->codeDiscipline; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Liste déroulante pour Type de Salle -->
            <div class="form-group">
                <label for="idtypeSalle" class="form-label mt-4">Type de Salle</label>
                <div class="col-md-5">
                    <select name="idtypeSalle" class="form-control" required>
                        <option value="">-- Sélectionner un type de salle --</option>
                        <?php foreach ($typesalles as $type): ?>
                            <option value="<?= $type->idtypeSalle; ?>"
                                <?= ($type->idtypeSalle == $association->idtypeSalle) ? 'selected' : ''; ?>>
                                <?= $type->libelle; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Boutons -->
            <div class="form-group mt-4">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Mettre à jour', 'class' => 'btn btn-success']); ?>
                    <?php echo anchor('C_discipline_typesalle/index', 'Retour', ['class' => 'btn btn-outline-secondary']); ?>
                </div>
            </div>
        </fieldset>
    <?php echo form_close(); ?>
</div>
