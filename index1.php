<?php
// Ouverture du bloc PHP et declaration d'un tableau associatif (Slides 58, 64)
$etudiantsNote = [
    // Element cle => valeur representant etudiant => moyenne (Slide 64)
    "JOHN" => 9,
    // Element cle => valeur representant etudiant => moyenne (Slide 64)
    "BOB" => 15.5,
    // Element cle => valeur representant etudiant => moyenne (Slide 64)
    "RAYANE" => 7,
    // Element cle => valeur representant etudiant => moyenne (Slide 64)
    "ROSIE" => 13
// Fin de la declaration du tableau associatif (Slide 64)
];

// Declaration d'une fonction utilisateur avec un parametre (Slide 71)
function estAdmissible($note) {
    // Operateur de comparaison (>=) et retour booleen (Slides 66, 71)
    return $note >= 10;
// Fin de la fonction estAdmissible (Slide 71)
}
// Fermeture du bloc PHP avant le contenu HTML (Slide 58)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1</title>
</head>
<body>
    <table id="table1" border="1">
        <thead>
            <tr>
                <th>Etudiant</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <?php // Structure iterative foreach sur cle et valeur (Slide 69) ?>
            <?php foreach ($etudiantsNote as $nom => $note): ?>
                <?php // Appel de fonction et condition sur l'admissibilite pour la couleur inline (Slides 66, 67, 71) ?>
                <?php $bgColor = estAdmissible($note) ? "RGB(136,248,136)" : "RGB(251,173,173)"; ?>
                <?php // Affichage dynamique d'une variable PHP avec echo court (Slides 58, 61) ?>
                <tr class="row" style="background-color: <?= $bgColor ?>;">
                    <?php // Echappement HTML et affichage de la cle (Slide 61) ?>
                    <td class="etud"><?= htmlspecialchars($nom) ?></td>
                    <?php // Echappement HTML et affichage de la valeur (Slide 61) ?>
                    <td class="note"><?= htmlspecialchars($note) ?></td>
                </tr>
            <?php // Fin de la boucle foreach (Slide 69) ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
```[cite: 85, 91, 93, 94, 96, 98]

### Exercise 2 (`htdocs/exo2/index.php`)

```php
<?php
// Declaration d'un tableau associatif multidimensionnel des serveurs (Slides 58, 64)
$serveurs = [
    // Serveur api-01 avec sous-tableau cpu, ram, status (Slide 64)
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    // Serveur api-02 avec sous-tableau cpu, ram, status (Slide 64)
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    // Serveur db-prod avec sous-tableau cpu, ram, status (Slide 64)
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    // Serveur web-01 avec sous-tableau cpu, ram, status (Slide 64)
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    // Serveur web-02 avec sous-tableau cpu, ram, status (Slide 64)
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    // Serveur cache-01 avec sous-tableau cpu, ram, status (Slide 64)
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
// Fin de la declaration du tableau $serveurs (Slide 64)
];

// Initialisation du compteur des serveurs en ligne et affectation (Slides 59, 60)
$totalOnline = 0;
// Initialisation de l'accumulateur des scores (Slide 60)
$sommeScores = 0;
// Initialisation de la variable du meilleur serveur (Slide 60)
$meilleurNom = "";
// Initialisation de la variable du meilleur score (Slide 60)
$meilleurScore = -INF;
// Fermeture du bloc PHP initial (Slide 58)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2</title>
</head>
<body>
    <table id="table1" border="1">
        <thead>
            <tr>
                <th>Serveur</th>
                <th>CPU%</th>
                <th>RAM%</th>
                <th>Status</th>
                <th>Score</th>
                <th>Etat</th>
            </tr>
        </thead>
        <tbody>
            <?php // Parcours du tableau associatif avec foreach (Slide 69) ?>
            <?php foreach ($serveurs as $nom => $infos): ?>
                <?php // Acces aux elements du sous-tableau cpu et ram (Slide 64) ?>
                <?php $cpu = $infos["cpu"]; $ram = $infos["ram"]; ?>
                <?php // Comparaison sur le statut du serveur (Slide 66) ?>
                <?php $isOnline = ($infos["status"] === "1"); ?>
                <?php // Selection du libelle du statut selon l'etat en ligne (Slides 66, 67) ?>
                <?php $statusLabel = $isOnline ? "online" : "offline"; ?>
                <?php // Operateurs arithmetiques pour calculer le score (Slide 66) ?>
                <?php $score = 100 - ($cpu + $ram) / 2; ?>

                <?php // Structure conditionnelle if / elseif / else pour l'etat (Slide 67) ?>
                <?php
                // Operateurs relationnels et OU logique (||) sur cpu et ram (Slide 66)
                if ($cpu > 85 || $ram > 90) {
                    // Affectation de l'etat CRITIQUE (Slide 59)
                    $etat = "CRITIQUE";
                // Operateur relationnel >= sur le score pour OK (Slide 66)
                } elseif ($score >= 50) {
                    // Affectation de l'etat OK (Slide 59)
                    $etat = "OK";
                // Cas par defaut ATTENTION (Slide 67)
                } else {
                    // Affectation de l'etat ATTENTION (Slide 59)
                    $etat = "ATTENTION";
                }
                ?>

                <?php // Structure conditionnelle pour la couleur de fond inline (Slide 67) ?>
                <?php
                // Operateur logique NON (!) pour verifier si le serveur est offline (Slide 66)
                if (!$isOnline) {
                    // Couleur grise pour offline (Slide 59)
                    $bgColor = "RGB(200,200,200)";
                // Verification de l'etat CRITIQUE (Slide 67)
                } elseif ($etat === "CRITIQUE") {
                    // Couleur rouge pour critique (Slide 59)
                    $bgColor = "RGB(255,180,180)";
                // Verification du score >= 50 (Slides 66, 67)
                } elseif ($score >= 50) {
                    // Couleur verte pour score >= 50 (Slide 59)
                    $bgColor = "RGB(180,255,180)";
                // Couleur par defaut orange (Slide 67)
                } else {
                    // Couleur orange sinon (Slide 59)
                    $bgColor = "RGB(255,220,150)";
                }
                ?>

                <?php // Operateur d'incrementation (++) conditionnel sur les serveurs online (Slides 66, 67) ?>
                <?php if ($isOnline) { $totalOnline++; } ?>
                <?php // Accumulation de la somme des scores (Slides 60, 66) ?>
                <?php $sommeScores += $score; ?>
                <?php // Comparaison > pour determiner le meilleur score (Slides 66, 67) ?>
                <?php if ($score > $meilleurScore) { $meilleurScore = $score; $meilleurNom = $nom; } ?>

                <?php // Ligne de tableau avec classe row et style inline (Slides 58, 61) ?>
                <tr class="row" style="background-color: <?= $bgColor ?>;">
                    <?php // Cellule nom du serveur (Slide 61) ?>
                    <td class="serveur"><?= htmlspecialchars($nom) ?></td>
                    <?php // Cellule cpu (Slide 61) ?>
                    <td class="cpu"><?= htmlspecialchars($cpu) ?></td>
                    <?php // Cellule ram (Slide 61) ?>
                    <td class="ram"><?= htmlspecialchars($ram) ?></td>
                    <?php // Cellule status (Slide 61) ?>
                    <td class="status"><?= htmlspecialchars($statusLabel) ?></td>
                    <?php // Cellule score (Slide 61) ?>
                    <td class="score"><?= htmlspecialchars($score) ?></td>
                    <?php // Cellule etat (Slide 61) ?>
                    <td class="etat"><?= htmlspecialchars($etat) ?></td>
                </tr>
            <?php // Fin de la boucle foreach (Slide 69) ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php // Fonction count() et calcul de la moyenne avec condition (Slides 65, 66, 67) ?>
    <?php $moyScores = count($serveurs) > 0 ? $sommeScores / count($serveurs) : 0; ?>

    <h2>Resume</h2>
    <?php // Affichage du total des serveurs en ligne avec l'id requis (Slide 61) ?>
    <p id="total_online_servers">Serveurs online: <?= htmlspecialchars($totalOnline) ?></p>
    <?php // Affichage du score moyen avec l'id requis (Slide 61) ?>
    <p id="moy_scores">Score moyen: <?= htmlspecialchars($moyScores) ?></p>
    <?php // Affichage du meilleur serveur avec l'id requis (Slide 61) ?>
    <p id="best_serv">Meilleur serveur: <?= htmlspecialchars($meilleurNom) ?> (<?= htmlspecialchars($meilleurScore) ?>)</p>
</body>
</html>
```[cite: 85, 86, 87, 88, 91, 92, 93, 94, 96]
