<section>
    <h1>Créer un Menu</h1>
    <form action="index.php" method="post" class="card">
        <input type="hidden" name="action" value="create_menu">
        
        <label for="menu_nom">Nom du menu :</label>
        <input type="text" id="menu_nom" name="menu_nom" required>

        <label for="utilisateur_id_menu">Créateur du menu :</label>
        <select id="utilisateur_id_menu" name="utilisateur_id_menu" required>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <option value="<?= $utilisateur['id'] ?>"><?= htmlspecialchars($utilisateur['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <fieldset>
            <legend>Sélectionnez des plats</legend>
            <?php foreach ($plats as $plat): ?>
                <div>
                    <input type="checkbox" id="plat_<?= $plat['id'] ?>" name="plats[]" value="<?= $plat['id'] ?>">
                    <label for="plat_<?= $plat['id'] ?>"><?= htmlspecialchars($plat['nom']) ?></label>
                </div>
            <?php endforeach; ?>
        </fieldset>
        
        <button type="submit">Créer le Menu</button>
    </form>
</section>