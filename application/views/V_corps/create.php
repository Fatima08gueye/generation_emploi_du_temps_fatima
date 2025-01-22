<?php include_once FCPATH.'application/views/layout.php'; ?>

<div class="mt-5 container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Ajouter un corps</h2>

    <form method="post" action="<?= site_url('C_corps/create'); ?>">

        <div class="form-group">
            <label for="libelle" class="form-label mt-4">Libelle</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'libelle', 'placeholder' => 'libelle', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="code" class="form-label mt-4">Code</label>
            <div class="col-md-5">
                <?php echo form_input(['name' => 'code', 'placeholder' => 'code', 'class' => 'form-control']); ?>
            </div>
            <div class="col-md-5">
                <?php echo form_error('code', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div> 

        <div class="form-group">
            <label for="idCredit" class="form-label mt-4">Crédit</label>
            <div class="col-md-5">
                <select name="idCredit" class="form-control">
                    <option value="">-- Sélectionner un Crédit --</option>
                    <?php if (!empty($credits)): ?>
                        <?php foreach ($credits as $credit): ?>
                            <option value="<?= $credit->idCredit ?>"><?= $credit->tauxHoraire?></option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="">Aucun credit disponible</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <div class="col-md-10 col-md-offset-2">
                <?php echo form_submit(['name' => 'submit', 'value' => 'Enregistrer', 'class' => 'btn btn-primary']); ?>
                <?php echo anchor('C_corps/index', 'Retour', ['class' => 'btn btn-outline-primary']); ?>
            </div>
        </div>
        </form>
    </div>
</body>
</html>
