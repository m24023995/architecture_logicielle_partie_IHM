<section>
    <h1>Passer une Commande</h1>
    <form action="index.php" method="post" class="card">
        <input type="hidden" name="action" value="create_commande">
        <label for="utilisateur_id">Abonné :</label>
        <select id="utilisateur_id" name="utilisateur_id" required>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <option value="<?= $utilisateur['id'] ?>"><?= htmlspecialchars($utilisateur['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <fieldset>
            <legend>Sélectionnez des menus</legend>
            <?php foreach ($menus as $menu): ?>
                <div>
                    <input type="checkbox" id="menu_<?= $menu['id'] ?>" name="menus[]" value="<?= $menu['id'] ?>">
                    <label for="menu_<?= $menu['id'] ?>"><?= htmlspecialchars($menu['nom']) ?></label>
                </div>
            <?php endforeach; ?>
        </fieldset>

        <label for="adresse">Adresse de livraison :</label>
        <input type="text" id="adresse" name="adresse" required>

        <label for="date_livraison">Date de livraison :</label>
        <input type="date" id="date_livraison" name="date_livraison" required>

        <button type="submit">Passer la Commande</button>
    </form>
</section>