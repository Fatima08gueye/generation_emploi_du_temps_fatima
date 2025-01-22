<?php include_once APPPATH.'views/layout.php';?>
<div class="container mt-4 shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Modifier une Classe</h2>

    <form method="post" action="<?= site_url('C_corps/edit/'.$corps->idCorps); ?>">
        
        <div class="form-group">
            <label for="libelle" class="form-label mt-4">Libelle</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'libelle',
                    'value' => set_value('libelle', $corps->libelle),
                    'placeholder' => 'libelle',
                    'class' => 'form-control'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('libelle', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="code" class="form-label mt-4">code</label>
            <div class="col-lg-5">
                <?php 
                echo form_input([
                    'name' => 'code',
                    'value' => set_value('code', $corps->code),
                    'placeholder' => 'code',
                    'class' => 'form-control'
                ]); 
                ?>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('code', '<div class="text-danger">', '</div>'); ?>
            </div>
        </div>

        <div class="form-group">
            <label for="idCredit" class="form-label mt-4">Credit</label>
            <div class="col-lg-5">
                <select name="idCredit" class="form-control">
                    <option value="">-- Sélectionnez un Credit --</option>
                    <?php foreach ($credits as $credit): ?>
                        <option value="<?= $credit->idCredit; ?>" <?= set_select('idCredit', $credit->idCredit, $credit->idCredit == $corps->idCredit); ?>>
                            <?= $credit->tauxHoraire; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-5">
                <?php echo form_error('idCredit', '<div class="text-danger">', '</div>'); ?>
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
                echo anchor('C_corps', 'Retour', ['class' => 'btn btn-outline-primary']); 
                ?>
            </div>
        </div>
    </form>
</div>

</body>
</html>
