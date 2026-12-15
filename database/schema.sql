CREATE TABLE statut(
  id_statut INTEGER PRIMARY KEY,
  libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE roles(
  id_role INTEGER PRIMARY KEY AUTOINCREMENT,
  libelle TEXT NOT NULL
);


CREATE TABLE user(
  id_user INTEGER PRIMARY KEY AUTOINCREMENT,
  id_role INTEGER NOT NULL,
  nom_user TEXT NOT NULL UNIQUE,
  email TEXT NOT NULL UNIQUE,
  mdp TEXT NOT NULL,
  deleted_at TEXT,
  id_statut INTEGER NOT NULL DEFAULT 1 REFERENCES statut(id_statut)
    CHECK ((id_statut = 1 AND deleted_at IS NULL) OR (id_statut = 2 AND deleted_at IS NOT NULL)),
  FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

CREATE TABLE user_preference(
  id_user INTEGER PRIMARY KEY,
  lang TEXT NOT NULL DEFAULT 'fr' CHECK (lang IN ('fr', 'en')),
  notifications_active INTEGER NOT NULL DEFAULT 1 CHECK (notifications_active IN (0, 1)),
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE
);

CREATE TABLE customer(
  id_customer INTEGER PRIMARY KEY AUTOINCREMENT,
  id_user INTEGER NOT NULL,
  nom_customer TEXT NOT NULL,
  deleted_at TEXT,
  id_statut INTEGER NOT NULL DEFAULT 1 REFERENCES statut(id_statut)
    CHECK ((id_statut = 1 AND deleted_at IS NULL) OR (id_statut = 2 AND deleted_at IS NOT NULL)),
  FOREIGN KEY (id_user) REFERENCES user(id_user)
);

CREATE TABLE category(
  id_category INTEGER PRIMARY KEY AUTOINCREMENT,
  nom_category TEXT NOT NULL,
  img TEXT,
  deleted_at TEXT,
  id_statut INTEGER NOT NULL DEFAULT 1 REFERENCES statut(id_statut)
    CHECK ((id_statut = 1 AND deleted_at IS NULL) OR (id_statut = 2 AND deleted_at IS NOT NULL))
);

CREATE TABLE platforme(
  id_platforme INTEGER PRIMARY KEY AUTOINCREMENT,
  nom_platforme TEXT NOT NULL,
  img TEXT,
  deleted_at TEXT,
  id_statut INTEGER NOT NULL DEFAULT 1 REFERENCES statut(id_statut)
    CHECK ((id_statut = 1 AND deleted_at IS NULL) OR (id_statut = 2 AND deleted_at IS NOT NULL))
);

CREATE TABLE product(
  id_product INTEGER PRIMARY KEY AUTOINCREMENT,
  nom_product TEXT NOT NULL,
  id_category INTEGER NOT NULL,
  img TEXT,
  description_product TEXT,
  prix REAL NOT NULL CHECK (prix > 0),
  id_platforme INTEGER NOT NULL,
  deleted_at TEXT,
  id_statut INTEGER NOT NULL DEFAULT 1 REFERENCES statut(id_statut)
    CHECK ((id_statut = 1 AND deleted_at IS NULL) OR (id_statut = 2 AND deleted_at IS NOT NULL)),
  FOREIGN KEY (id_category) REFERENCES category(id_category),
  FOREIGN KEY (id_platforme) REFERENCES platforme(id_platforme)
);

CREATE TABLE stock(
  id_product INTEGER PRIMARY KEY REFERENCES product(id_product),
  quantite INTEGER NOT NULL DEFAULT 0
    CHECK (typeof(quantite) = 'integer' AND quantite BETWEEN 0 AND 2147483647)
);

CREATE TABLE statut_commande(
  id_statut INTEGER PRIMARY KEY AUTOINCREMENT,
  libelle TEXT NOT NULL UNIQUE
);

CREATE TABLE orders(
  id_order INTEGER PRIMARY KEY AUTOINCREMENT,
  id_customer INTEGER NOT NULL,
  id_statut INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut_updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  FOREIGN KEY (id_statut) REFERENCES statut_commande(id_statut)
);

CREATE INDEX idx_orders_statut_created_at ON orders(id_statut, created_at);
CREATE INDEX idx_orders_statut_updated_at ON orders(id_statut, statut_updated_at);

CREATE TABLE orderline(
  id_order INTEGER NOT NULL,
  id_product INTEGER NOT NULL,
  qte INTEGER NOT NULL CHECK (qte > 0),
  prix_unitaire REAL NOT NULL,
  PRIMARY KEY (id_order, id_product),
  FOREIGN KEY (id_order) REFERENCES orders(id_order),
  FOREIGN KEY (id_product) REFERENCES product(id_product)
);

CREATE TABLE auditlog(
  id_auditlog INTEGER PRIMARY KEY AUTOINCREMENT,
  date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_user INTEGER NOT NULL,
  activite TEXT NOT NULL,
  commentaire TEXT,
  FOREIGN KEY (id_user) REFERENCES user(id_user)
);

CREATE TABLE password_reset(
  id_reset INTEGER PRIMARY KEY AUTOINCREMENT,
  id_user INTEGER NOT NULL,
  token_hash TEXT NOT NULL UNIQUE,
  expires_at TEXT NOT NULL,
  used_at TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES user(id_user)
);

CREATE INDEX idx_password_reset_user_created_at ON password_reset(id_user, created_at);


CREATE TABLE order_status_history(
  id_history INTEGER PRIMARY KEY AUTOINCREMENT,
  id_order INTEGER NOT NULL,
  ancien_id_statut INTEGER,
  nouveau_id_statut INTEGER NOT NULL,
  id_user INTEGER,
  changed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_order) REFERENCES orders(id_order),
  FOREIGN KEY (ancien_id_statut) REFERENCES statut_commande(id_statut),
  FOREIGN KEY (nouveau_id_statut) REFERENCES statut_commande(id_statut),
  FOREIGN KEY (id_user) REFERENCES user(id_user)
);

CREATE INDEX idx_order_status_history_order_changed_at
  ON order_status_history(id_order, changed_at, id_history);
