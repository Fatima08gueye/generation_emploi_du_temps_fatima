<?php include_once APPPATH . 'views/layout.php'; ?>

<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier une Salle</h2>
    <?php echo form_open("C_salle/change/{$salle->idSalle}", ['class' => 'form-horizontal']); ?>
    <fieldset>
        <legend>Formulaire de Modification</legend>

        <!-- Messages flash -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <!-- Libelle Salle -->
        <div class="form-group">
            <label for="libelleSalle" class="form-label mt-4">Libelle Salle</label>
            <div class="col-lg-5">
                <input type="text" name="libelleSalle" id="libelleSalle"
                       value="<?= set_value('libelleSalle', $salle->libelleSalle); ?>"
                       class="form-control" required>
                <?php echo form_error('libelleSalle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Type Salle -->
        <div class="form-group">
            <label for="idtypeSalle" class="form-label mt-4">Type de Salle</label>
            <div class="col-lg-5">
                <select name="idtypeSalle" id="idtypeSalle" class="form-control" required>
                    <option value="">-- Sélectionner un type --</option>
                    <?php foreach ($typesalles as $type): ?>
                        <option value="<?= $type->idtypeSalle; ?>"
                            <?= ($salle->idtypeSalle == $type->idtypeSalle) ? 'selected' : '' ?>>
                            <?= $type->libelle; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php echo form_error('idTypeSalle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <!-- Boutons -->
        <div class="form-group mt-4">
            <div class="col-lg-10">
                <?= form_submit(['name' => 'submit', 'value' => 'Modifier', 'class' => 'btn btn-primary']); ?>
                <?= anchor('C_salle', 'Retour', ['class' => 'btn btn-outline-secondary ms-2']); ?>
            </div>
        </div>

    </fieldset>
    <?php echo form_close(); ?>
</div>
