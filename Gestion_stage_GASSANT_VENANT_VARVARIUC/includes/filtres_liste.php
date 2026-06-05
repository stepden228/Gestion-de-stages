<div class="filtres-bar">
    <span class="filtre-label actif">Filtre</span>
    <label class="filtre-select-wrap">
        <span>Statut</span>
        <select id="filtre-statut" class="filtre-select">
            <option value="">Tous</option>
            <?php foreach ($filtre_statuts as $valeur => $libelle) : ?>
                <option value="<?= htmlspecialchars($valeur) ?>"><?= htmlspecialchars($libelle) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="filtre-select-wrap">
        <span>Promotion</span>
        <select id="filtre-promotion" class="filtre-select">
            <option value="">Toutes</option>
            <?php foreach ($filtre_promotions as $promo) : ?>
                <option value="<?= htmlspecialchars($promo) ?>"><?= htmlspecialchars($promo) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="filtre-select-wrap">
        <span>Date</span>
        <select id="filtre-date" class="filtre-select">
            <option value="">Toutes</option>
            <?php foreach ($filtre_dates as $date) : ?>
                <option value="<?= htmlspecialchars($date) ?>"><?= htmlspecialchars($date) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
</div>
