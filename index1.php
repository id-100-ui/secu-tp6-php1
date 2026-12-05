<?php
$etudiantsNote = [
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
];

function estAdmissible($note) {
    return $note >= 10;
}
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
            <?php?>
            <?php foreach ($etudiantsNote as $nom => $note): ?>
                <?php?>
                <?php $bgColor = estAdmissible($note) ? "RGB(136,248,136)" : "RGB(251,173,173)"; ?>
                <tr class="row" style="background-color: <?= $bgColor ?>;">
                    <td class="etud"><?= htmlspecialchars($nom) ?></td>
                    <td class="note"><?= htmlspecialchars($note) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>