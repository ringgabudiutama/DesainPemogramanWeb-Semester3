-- Latihan 6.4 no.2: token "Ingat Saya"
-- Jalankan: psql -U postgres -h localhost -d simpus_mini -f sql/03_remember_tokens.sql
CREATE TABLE IF NOT EXISTS remember_tokens (
    id         SERIAL PRIMARY KEY,
    user_id    INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    selector   VARCHAR(32) NOT NULL UNIQUE,
    token_hash VARCHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL
);
