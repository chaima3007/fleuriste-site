<?php $title = "Modifier un Produit"; ob_start(); ?>

<div class="container my-5">
    <h2 class="text-center mb-4">✏️ Modifier le Produit</h2>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($prod->getNom()) ?>" required>
        </div>
        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="text" name="prix" class="form-control" value="<?= htmlspecialchars($prod->getPrix()) ?>" required>
        </div>
        <div class="mb-3">
            <label for="categorie" class="form-label">Catégorie</label>
            <select name="categorie" class="form-select" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c->getId() ?>" <?= ($c->getId() == $prod->getCategorieId()) ? 'selected' : '' ?>>
                        <?= $c->getNom() ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($prod->getDescription()) ?></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Changer l’image (optionnel)</label><br>
            <?php if ($prod->getImage()): ?>
                <img src="<?= $prod->getImage() ?>" width="100" class="mb-2 rounded-3 shadow-sm"><br>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" name="editProduit" class="btn btn-success">✅ Modifier</button>
    </form>
</div>

<?php $content = ob_get_clean(); require "view/template.php"; ?>
