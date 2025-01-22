<?php include_once APPPATH.'views/layout.php';?>

<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Ajouter une Pondération</h2>

    <form method="post" action="<?= site_url('ponderation/create'); ?>">

        <div class="form-group">
            <label for="codePonderation" class="form-label mt-4">Pondération</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'codePonderation','type' => 'number', 'placeholder' => 'Pondération', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('codePonderation', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="idNiveau" class="form-label mt-4">Niveau</label>
            <div class="col-md-5">
                <select name="idNiveau" class="form-control">
                    <option value="">-- Sélectionner un Niveau --</option>
                    <?php if (!empty($niveaux)): ?>
                        <?php foreach ($niveaux as $niveau): ?>
                            <option value="<?= $niveau->idNiveau ?>"><?= $niveau->libelle?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun niveau disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
                <div class="col-md-10 col-md-offset-2">
                    <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                    <?php echo anchor('C_ponderation/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
                </div>
            </div>
    </form>
</div>

</body>
</html>
