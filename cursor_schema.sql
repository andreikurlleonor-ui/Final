ALTER TABLE users
    ADD COLUMN active_cursor VARCHAR(20) NULL DEFAULT NULL;

CREATE TABLE user_cursors (
    user_id INT NOT NULL,
    cursor_key VARCHAR(20) NOT NULL,
    purchased_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, cursor_key),
    CONSTRAINT fk_user_cursors_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
