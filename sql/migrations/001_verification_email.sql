-- Le défaut préserve les anciens comptes et les inscriptions de l'ancienne version
-- pendant le déploiement. La nouvelle inscription écrit explicitement NULL.
ALTER TABLE utilisateur ADD COLUMN IF NOT EXISTS email_verifie_le DATETIME NULL DEFAULT CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS verification_email (
    utilisateur_id INT PRIMARY KEY,
    destination VARCHAR(150) NOT NULL,
    empreinte CHAR(64) NOT NULL,
    envoye_le DATETIME NOT NULL,
    expire_le DATETIME NOT NULL,
    essais TINYINT UNSIGNED NOT NULL DEFAULT 0,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS quota_email (
    source CHAR(64) PRIMARY KEY,
    debut DATETIME NOT NULL,
    nombre INT UNSIGNED NOT NULL,
    INDEX (debut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
