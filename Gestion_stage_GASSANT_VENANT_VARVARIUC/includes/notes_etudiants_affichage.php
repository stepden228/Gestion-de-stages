<?php
$peut_modifier = $peut_modifier ?? false;
$form_action = $form_action ?? "notes_etudiants.php";
?>
<main class="liste-main">
    <div class="hero-liste hero-notes">
        <h1>Notes des etudiants</h1>
    </div>

    <div class="section-titre">Tous les etudiants</div>

    <?php if (empty($etudiants)) : ?>
        <p class="liste-vide">Aucun etudiant enregistre.</p>
    <?php else : ?>
        <div class="liste-notes">
            <?php foreach ($etudiants as $ligne) : ?>
                <?php
                $nom_complet = trim($ligne["prenom"] . " " . $ligne["nom"]);
                $notes = notes_affichees_etudiant($ligne);
                ?>
                <div class="note-ligne note-ligne-etudiant">
                    <div class="note-infos">
                        <strong><?= htmlspecialchars($nom_complet) ?></strong>
                        <span><?= htmlspecialchars($ligne["annee"] ?? "") ?></span>
                    </div>
                    <?php if (empty($notes)) : ?>
                        <span class="note-indispo">Aucune note</span>
                    <?php else : ?>
                        <div class="note-badges-groupe">
                            <?php foreach ($notes as $n) : ?>
                                <div class="note-badge-wrap">
                                    <span class="note-label"><?= htmlspecialchars($n["titre"]) ?> :</span>
                                    <span class="note-badge"><?= htmlspecialchars($n["note"]) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($peut_modifier && !empty($soutenances_modifiables)) : ?>
        <div class="section-titre">Modifier les notes</div>

        <div class="notes-form-centre">
        <?php if (isset($succes)) : ?>
            <p class="succes notes-succes"><?= htmlspecialchars($succes) ?></p>
        <?php endif; ?>

        <?php if ($mode_modification === "complet") : ?>
            <form method="POST" action="<?= htmlspecialchars($form_action) ?>" class="form-notes-complet">
                <label for="soutenance_id">Soutenance</label>
                <select id="soutenance_id" name="soutenance_id" required>
                    <option value="">Choisir</option>
                    <?php foreach ($soutenances_modifiables as $s) : ?>
                        <option value="<?= (int) $s["id"] ?>"><?= htmlspecialchars($s["prenom"] . " " . $s["nom"] . " – " . $s["date_soutenance"]) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="jury">Jury</label>
                <select id="jury" name="jury" required>
                    <option value="1">Jury 1</option>
                    <option value="2">Jury 2</option>
                </select>

                <label for="note_rapport">Note rapport (/20)</label>
                <input type="number" id="note_rapport" name="note_rapport" min="0" max="20" step="0.5" required>

                <label for="note_oral">Note oral (/20)</label>
                <input type="number" id="note_oral" name="note_oral" min="0" max="20" step="0.5" required>

                <input type="submit" value="Enregistrer les notes">
            </form>
        <?php else : ?>
            <?php foreach ($soutenances_modifiables as $s) : ?>
                <div class="item form-notes-jury">
                    <h2><?= htmlspecialchars($s["prenom"] . " " . $s["nom"]) ?></h2>
                    <p><strong>Date :</strong> <?= htmlspecialchars($s["date_soutenance"]) ?></p>
                    <form method="POST" action="<?= htmlspecialchars($form_action) ?>">
                        <input type="hidden" name="soutenance_id" value="<?= (int) $s["id"] ?>">
                        <label for="note_rapport_<?= (int) $s["id"] ?>">Note rapport (/20)</label>
                        <input type="number" id="note_rapport_<?= (int) $s["id"] ?>" name="note_rapport" min="0" max="20" step="0.5" required>
                        <label for="note_oral_<?= (int) $s["id"] ?>">Note oral (/20)</label>
                        <input type="number" id="note_oral_<?= (int) $s["id"] ?>" name="note_oral" min="0" max="20" step="0.5" required>
                        <input type="submit" value="Enregistrer les notes">
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
