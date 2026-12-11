<?php
class AuditLog {
    public ?int $id_auditlog = null;
    public ?string $date_creation = null;
    public int $id_user;
    public string $activite;
    public ?string $commentaire;

    public function __construct(int $idUser, string $activite, ?string $commentaire = null) {
        if ($idUser < 1 || trim($activite) === '') throw new DomainException('Action ou auteur invalide.');
        $this->id_user = $idUser;
        $this->activite = trim($activite);
        $this->commentaire = self::validerCommentaire($commentaire);
    }

    public static function validerCommentaire($value): ?string {
        if ($value !== null && !is_string($value)) throw new DomainException('Commentaire invalide.');
        $value = trim($value ?? '');
        if (mb_strlen($value) > 1000) throw new DomainException('Le commentaire ne peut pas dépasser 1 000 caractères.');
        return $value === '' ? null : $value;
    }

    public static function creation(int $auteur, string $element, ?string $details = null): self {
        return new self($auteur, 'A créé ' . $element, $details);
    }

    public static function modification(int $auteur, string $element, ?string $details = null): self {
        return new self($auteur, 'A modifié ' . $element, $details);
    }

    public static function suppression(int $auteur, string $element, ?string $commentaire = null): self {
        return new self($auteur, 'A supprimé ' . $element, $commentaire);
    }
}
