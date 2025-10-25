<?php include_once APPPATH . 'views/layout.php'; ?>
<div class="container shadow-lg p-3 mb-5 bg-body rounded">
    <h2>Liste des  Discipline et leur Type de Salle</h2>

    <?= anchor('C_discipline_typesalle/create', 'Ajouter une association', ['class' => 'btn btn-primary mb-3']); ?>

    <!-- Message flash -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php elseif ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <table class="table table-hover table-bordered">
        <thead class="table">
            <tr>
                <th>ID</th>
                <th>Discipline</th>
                <th>Type de Salle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($associations)): ?>
                <?php foreach ($associations as $item): ?>
                    <tr>
                        <td><?= $item->id; ?></td>
                        <td><?= $item->codeDiscipline; ?></td>
                        <td><?= $item->typeSalle; ?></td>
                        <td>
                            <?= anchor('C_discipline_typesalle/update/' . $item->id, 'Modifier', ['class' => 'btn btn-sm btn-primary']); ?>
                            <?= anchor('C_discipline_typesalle/delete/' . $item->id, 'Supprimer', [
                                'class' => 'btn btn-sm btn-danger',
                                'onclick' => "return confirm('Voulez-vous vraiment supprimer cette association ?');",
                            ]); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Aucune association trouvée</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>