<?php
class StockRepository {
    public const MAX = 2147483647;
    private PDO $pdo;

    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public static function validerQuantite($value): int {
        if ((!is_int($value) && !is_string($value))
            || !preg_match('/^[0-9]+$/D', (string)$value)
            || strlen((string)$value) > 10 || (float)$value > self::MAX) {
            throw new DomainException('Saisissez un stock entier entre 0 et ' . self::MAX . '.');
        }
        return (int)$value;
    }

    // Appelée dans la transaction du paiement, jamais depuis le navigateur.
    public function retirer(int $productId, int $quantity): void {
        if (!$this->pdo->inTransaction() || $quantity < 1) {
            throw new LogicException('Le retrait de stock exige une transaction et une quantité positive.');
        }
        $query = $this->pdo->prepare('UPDATE stock SET quantite=quantite-? WHERE id_product=? AND quantite>=?');
        $query->execute([$quantity, $productId, $quantity]);
        if ($query->rowCount() !== 1) throw new DomainException('Stock insuffisant. Modifiez la commande avant de payer.');
    }
}
