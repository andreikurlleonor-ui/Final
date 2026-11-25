CREATE TABLE IF NOT EXISTS proof_submissions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    quest VARCHAR(40) NOT NULL,
    description VARCHAR(2000) NOT NULL,
    image_filename VARCHAR(64) NOT NULL,
    image_mime VARCHAR(20) NOT NULL,
    points INT UNSIGNED NOT NULL,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    reviewed_by INT NULL,
    PRIMARY KEY (id),
    KEY idx_proof_status_created (status, created_at),
    KEY idx_proof_user (user_id),
    CONSTRAINT fk_proof_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_proof_reviewer FOREIGN KEY (reviewed_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
