<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benefice</title>
    <link rel="stylesheet" href="/css/benefice.css">
</head>
<body>
    <?php if (isset($liste)) {?>
    <div class="benefice-container">
        <div class="benefice-header">
            <div>
                <h1>Bénéfice</h1>
                <p>Résumé du chiffre d'affaires et du coût de revient</p>
            </div>
            <a class="btn-back" href="/">Retour</a>
        </div>

        <div class="table-wrap">
            <table class="benefice-table" aria-describedby="table-benefice">
                <thead>
                <tr>
                    <th>Date Livraison</th>
                    <th class="num">Chiffre Affaire</th>
                    <th class="num">Cout de Revient</th>
                    <th class="num">Benefice</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($liste as $item) { ?>
                    <tr>
                        <td><?=$item['DATE_LIVR']?></td>
                        <td class="num"><?=number_format($item['CHIFFRE_AFFAIRE'], 0, ',', ' ')?></td>
                        <td class="num"><?=number_format($item['COUT_DE_REVIENT'], 0, ',', ' ')?></td>
                        <td class="num"><?=number_format($item['BENEFICE'], 0, ',', ' ')?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } else { ?>
        <p style="text-align:center;margin-top:40px;color:#667;">Aucune donnée disponible.</p>
        <p style="text-align:center;"><a class="btn-back" href="/">Retour</a></p>
    <?php } ?>
</body>
</html>