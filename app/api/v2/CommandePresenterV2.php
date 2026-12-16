<?php
namespace app\api\v2;

class CommandePresenterV2
{
    public static function presenter(array $commande): array
    {
        return [
            'id' => (int) $commande['commande']['id'],
            'idTable' => (int) $commande['commande']['id_table'],
            'statut' => $commande['commande']['statut'],
            'date_commande' => $commande['commande']['date_commande'],
            'lignes' => array_map(static function (array $ligne): array {
                return [
                    'idPlat' => (int) $ligne['id_plat'],
                    'plat' => $ligne['plat'],
                    'quantite' => (int) $ligne['quantite'],
                    'prix_unitaire' => [
                        'valeur' => (int) $ligne['prix_unitaire'],
                        'devise' => 'MGA',
                    ],
                ];
            }, $commande['lignes']),
        ];
    }
}
