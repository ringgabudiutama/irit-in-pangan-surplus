<?php
declare(strict_types=1);

/**
 * Sesi login disimpan di tabel PostgreSQL, bukan file.
 * Dibutuhkan di hosting yang servernya bisa berganti-ganti (mis. Vercel), dan tetap jalan di komputer sendiri.
 */
final class SesiDb implements SessionHandlerInterface
{
    private bool $siap = false;

    private function pastikanTabel(): void
    {
        if ($this->siap) return;
        db()->exec('CREATE TABLE IF NOT EXISTS sessions (id VARCHAR(128) PRIMARY KEY, data TEXT NOT NULL, updated_at TIMESTAMPTZ NOT NULL DEFAULT now())');
        $this->siap = true;
    }

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false
    {
        try {
            $this->pastikanTabel();
            $st = db()->prepare('SELECT data FROM sessions WHERE id = ?');
            $st->execute([$id]);
            return (string) ($st->fetchColumn() ?: '');
        } catch (Throwable $e) {
            return ''; // database belum siap: halaman error database yang menjelaskan
        }
    }

    public function write(string $id, string $data): bool
    {
        try {
            $this->pastikanTabel();
            db()->prepare('INSERT INTO sessions (id, data, updated_at) VALUES (?, ?, now()) ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, updated_at = now()')->execute([$id, $data]);
        } catch (Throwable $e) {
        }
        return true;
    }

    public function destroy(string $id): bool
    {
        try { db()->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]); } catch (Throwable $e) {}
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        try { return db()->exec("DELETE FROM sessions WHERE updated_at < now() - interval '30 days'"); } catch (Throwable $e) { return 0; }
    }
}
