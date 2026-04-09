<section class="full-width">
    <h1>Commandes Passées</h1>
    <div class="card-container">
        <?php foreach ($commandes as $commande): ?>
            <div class="card">
                Commande ID: <strong><?= $commande['id'] ?></strong><br>
                Date commande: <?= date('d/m/Y', strtotime($commande['date_commande'])) ?><br>
                Date livraison: <?= date('d/m/Y', strtotime($commande['date_livraison'])) ?><br>
                Adresse: <?= htmlspecialchars($commande['adresse']) ?><br>
                Prix total: <strong><?= number_format($commande['prix_total'], 2) ?> €</strong>
            </div>
        <?php endforeach; ?>
    </div>
</section>