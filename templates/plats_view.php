<section>
    <h1>Plats Disponibles</h1>
    <div class="card-container">
        <?php foreach ($plats as $plat): ?>
            <div class="card">
                <strong><?= htmlspecialchars($plat['nom']) ?></strong><br>
                <em><?= htmlspecialchars($plat['description']) ?></em><br>
                <span>Prix : <?= number_format($plat['prix'], 2) ?> €</span>
            </div>
        <?php endforeach; ?>
    </div>
</section>