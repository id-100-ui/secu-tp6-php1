<?php
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

$totalOnline = 0;
$sommeScores = 0;
$meilleurNom = "";
$meilleurScore = -INF;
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
            <?php?>
            <?php foreach ($serveurs as $nom => $infos): ?>
                <?php

                $cpu = $infos["cpu"];
                $ram = $infos["ram"];
                $isOnline = ($infos["status"] === "1");
                $statusLabel = $isOnline ? "online" : "offline";
                $score = 100 - ($cpu + $ram) / 2;

                if ($cpu > 85 || $ram > 90) {
                    $etat = "CRITIQUE";
                } elseif ($score >= 50) {
                    $etat = "OK";
                } else {
                    $etat = "ATTENTION";
                }

                if (!$isOnline) {
                    $bgColor = "RGB(200,200,200)";
                } elseif ($etat === "CRITIQUE") {
                    $bgColor = "RGB(255,180,180)";
                } elseif ($score >= 50) {
                    $bgColor = "RGB(180,255,180)";
                } else {
                    $bgColor = "RGB(255,220,150)";
                }

                if ($isOnline) {
                    $totalOnline++;
                }
                $sommeScores += $score;
                if ($score > $meilleurScore) {
                    $meilleurScore = $score;
                    $meilleurNom = $nom;
                }
                ?>
                <tr class="row" style="background-color: <?= $bgColor ?>;">
                    <td class="serveur"><?= htmlspecialchars($nom) ?></td>
                    <td class="cpu"><?= htmlspecialchars($cpu) ?></td>
                    <td class="ram"><?= htmlspecialchars($ram) ?></td>
                    <td class="status"><?= htmlspecialchars($statusLabel) ?></td>
                    <td class="score"><?= htmlspecialchars($score) ?></td>
                    <td class="etat"><?= htmlspecialchars($etat) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php?>
    <?php $moyScores = count($serveurs) > 0 ? $sommeScores / count($serveurs) : 0; ?>

    <h2>Resume</h2>
    <p id="total_online_servers">Serveurs online: <?= htmlspecialchars($totalOnline) ?></p>
    <p id="moy_scores">Score moyen: <?= htmlspecialchars($moyScores) ?></p>
    <p id="best_serv">Meilleur serveur: <?= htmlspecialchars($meilleurNom) ?> (<?= htmlspecialchars($meilleurScore) ?>)</p>
</body>
</html>
