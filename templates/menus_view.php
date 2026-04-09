<section>
    <h1>Menus Existants</h1>
    <div class="card-container">
        <?php foreach ($menus as $menu): ?>
            <div class="card">
                <strong><?= htmlspecialchars($menu['nom']) ?></strong>
                (ID: <?= $menu['id'] ?>)
            </div>
        <?php endforeach; ?>
    </div>
</section>