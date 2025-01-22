<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Pondération</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <div class="container">
    <h2>Modifier une Pondération</h2>

    <form method="post" action="<?= site_url('ponderation/edit/'.$ponderation->idPonderation); ?>">
        <label for="codePonderation">Pondération:</label>
        <input type="number" name="codePonderation" value="<?= $ponderation->codePonderation; ?>" required>

        <label for="idNiveau">Niveau:</label>
        <select name="idNiveau" required>
            <?php foreach ($niveaux as $niveau): ?>
            <option value="<?= $niveau->idNiveau; ?>" <?= $ponderation->idNiveau == $niveau->idNiveau ? 'selected' : ''; ?>>
                <?= $niveau->libelle; ?>
            </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="button">Mettre à jour</button>
    </form>

    <a href="<?= site_url('ponderation'); ?>" class="button">Retour à la liste</a>
</div>

</body>
</html>
