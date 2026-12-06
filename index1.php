<?php
// Ouverture du bloc PHP et declaration d'un tableau associatif (Slide #)
$etudiantsNote = [
    // Element cle => valeur representant etudiant => moyenne (Slide #)
    "JOHN" => 9,
    // Element cle => valeur representant etudiant => moyenne (Slide #)
    "BOB" => 15.5,
    // Element cle => valeur representant etudiant => moyenne (Slide #)
    "RAYANE" => 7,
    // Element cle => valeur representant etudiant => moyenne (Slide #)
    "ROSIE" => 13
// Fin de la declaration du tableau associatif (Slide #)
];

// Declaration d'une fonction utilisateur avec un parametre (Slide #)
function estAdmissible($note) {
    // Operateur de comparaison et retour booleen (Slide #)
    return $note >= 10;
// Fin de la fonction estAdmissible (Slide #)
}
// Fermeture du bloc PHP avant le contenu HTML (Slide #)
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
            <?php // Structure iterative foreach sur cle et valeur (Slide #) ?>
            <?php foreach ($etudiantsNote as $nom => $note): ?>
                <?php // Appel de fonction et operateur ternaire pour la couleur inline (Slide #) ?>
                <?php $bgColor = estAdmissible($note) ? "RGB(136,248,136)" : "RGB(251,173,173)"; ?>
                <?php // Affichage dynamique d'une variable PHP avec echo court (Slide #) ?>
                <tr class="row" style="background-color: <?= $bgColor ?>;">
                    <?php // Echappement HTML et affichage de la cle (Slide #) ?>
                    <td class="etud"><?= htmlspecialchars($nom) ?></td>
                    <?php // Echappement HTML et affichage de la valeur (Slide #) ?>
                    <td class="note"><?= htmlspecialchars($note) ?></td>
                </tr>
            <?php // Fin de la boucle foreach (Slide #) ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
