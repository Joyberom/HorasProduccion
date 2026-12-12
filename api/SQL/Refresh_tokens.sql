USE `HorasProduccion`;

CREATE TABLE IF NOT EXISTS `refresh_tokens` (
    `jti` CHAR(32) NOT NULL,
    `token_hash` CHAR(64) NOT NULL,
    `idUsuario` INT NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `revoked_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`jti`),
    UNIQUE KEY `uq_refresh_token_hash` (`token_hash`),
    KEY `idx_refresh_user` (`idUsuario`),
    KEY `idx_refresh_expiry` (`expires_at`),
    CONSTRAINT `fk_refresh_tokens_usuario`
        FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
