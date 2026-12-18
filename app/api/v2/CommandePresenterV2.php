<?php

class CommandePresenterV2
{
    public static function presenter(array $commande): array
    {
        $resultat = [
            'id' => (int) ($commande['id_order'] ?? 0),
            'client' => $commande['nom_customer'] ?? null,
            'montant' => [
                'valeur' => (float) ($commande['total'] ?? 0),
                'devise' => 'MGA',
            ],
            'statut' => $commande['statut'] ?? null,
            'date_commande' => $commande['created_at'] ?? null,
        ];

        if (array_key_exists('articles', $commande)) {
            $resultat['articles'] = (int) $commande['articles'];
        }

        if (isset($commande['lines'])) {
            $resultat['lignes'] = array_map(static function (array $ligne): array {
                return [
                    'id_produit' => (int) $ligne['id_product'],
                    'nom' => $ligne['nom_product'],
                    'quantite' => (int) $ligne['qte'],
                    'prix_unitaire' => [
                        'valeur' => (float) $ligne['prix_unitaire'],
                        'devise' => 'MGA',
                    ],
                ];
            }, $commande['lines']);
        }

        return $resultat;
    }
}
