-- À lancer une seule fois sur l’ancienne base, après sauvegarde.
PRAGMA foreign_keys = OFF;
BEGIN TRANSACTION;

CREATE TEMP TABLE orders_previous_sequence AS SELECT seq FROM sqlite_sequence WHERE name='orders';

CREATE TABLE statut_commande (
  id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
  libelle TEXT NOT NULL UNIQUE
);
INSERT INTO statut_commande(id_statut, libelle) VALUES
  (1, 'En attente'), (2, 'Payée'), (3, 'Annulée');

CREATE TABLE orders_new (
  id_order INTEGER PRIMARY KEY AUTOINCREMENT,
  id_customer INTEGER NOT NULL,
  id_statut INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  FOREIGN KEY (id_statut) REFERENCES statut_commande(id_statut)
);

-- Les paiements enregistrés permettent de retrouver le statut et la date des anciennes commandes.
-- Sans trace dans le journal, la commande reste en attente et prend la date de migration.
INSERT INTO orders_new(id_order, id_customer, id_statut, created_at)
SELECT o.id_order, o.id_customer,
  CASE WHEN EXISTS (
    SELECT 1 FROM auditlog a WHERE a.activite='Paiement simulé' AND a.commentaire='Commande #' || o.id_order
  ) THEN 2 ELSE 1 END,
  COALESCE((SELECT MIN(a.date_creation) FROM auditlog a
    WHERE a.activite='Paiement simulé' AND a.commentaire='Commande #' || o.id_order), CURRENT_TIMESTAMP)
FROM orders o;

DROP TABLE orders;
ALTER TABLE orders_new RENAME TO orders;
UPDATE sqlite_sequence SET seq=MAX(seq, COALESCE((SELECT seq FROM orders_previous_sequence), 0)) WHERE name='orders';
INSERT INTO sqlite_sequence(name, seq) SELECT 'orders', seq FROM orders_previous_sequence WHERE NOT EXISTS(SELECT 1 FROM sqlite_sequence WHERE name='orders');
DROP TABLE orders_previous_sequence;
CREATE INDEX idx_orders_statut_created_at ON orders(id_statut, created_at);
COMMIT;
PRAGMA foreign_keys = ON;
