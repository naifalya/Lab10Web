<?php
class Database
{
    protected mysqli $conn;

    public function __construct()
    {
        $hasil = require __DIR__ . '/../config.php';
        if (is_array($hasil)) {
            $config = $hasil;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query(string $sql)
    {
        return $this->conn->query($sql);
    }

    public function get(string $sql, string $types = "", array $params = []): array
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query tidak valid.");
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function first(string $sql, string $types = "", array $params = []): ?array
    {
        $rows = $this->get($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public function execute(string $sql, string $types = "", array $params = []): int
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            return -1;
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            error_log($stmt->error);
            $stmt->close();
            return -1;
        }
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public function insertId(): int
    {
        return (int) $this->conn->insert_id;
    }

    //Operasi tabel users (Latihan 3) 

    public function getAllUsers(): array
    {
        return $this->get("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser(string $nama, string $email): bool
    {
        return $this->execute("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]) > 0;
    }

    public function deleteUser(int $id): bool
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]) > 0;
    }

    //Operasi tabel artikel (Latihan Pengayaan C) 

    public function getAllArtikel(): array
    {
        return $this->get("SELECT id, judul, kategori, status, tag, isi, created_at FROM artikel ORDER BY id DESC");
    }

    public function getArtikel(int $id): ?array
    {
        return $this->first("SELECT id, judul, kategori, status, tag, isi, created_at FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function insertArtikel(string $judul, string $kategori, string $status, string $tag, string $isi): bool
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sssss",
            [$judul, $kategori, $status, $tag, $isi]
        ) > 0;
    }

    public function updateArtikel(int $id, string $judul, string $kategori, string $status, string $tag, string $isi): bool
    {
        // 0 baris terpengaruh berarti data tidak berubah, bukan gagal; -1 berarti gagal.
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sssssi",
            [$judul, $kategori, $status, $tag, $isi, $id]
        ) >= 0;
    }

    public function deleteArtikel(int $id): bool
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]) > 0;
    }

    //Pagination dan pencarian (Praktikum 13)

    // % dan _ di kata kunci dianggap huruf biasa, bukan wildcard LIKE.
    private function polaCari(string $kata): string
    {
        return '%' . addcslashes($kata, '%_\\') . '%';
    }

    public function countArtikel(string $kata, bool $hanyaTerbit): int
    {
        $sql = "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?"
             . ($hanyaTerbit ? " AND status = 'terbit'" : "");
        return (int) $this->first($sql, "s", [$this->polaCari($kata)])['total'];
    }

    public function getArtikelPage(string $kata, bool $hanyaTerbit, int $limit, int $offset): array
    {
        $sql = "SELECT id, judul, kategori, status, tag, created_at FROM artikel WHERE judul LIKE ?"
             . ($hanyaTerbit ? " AND status = 'terbit'" : "")
             . " ORDER BY id DESC LIMIT ? OFFSET ?";
        return $this->get($sql, "sii", [$this->polaCari($kata), $limit, $offset]);
    }

    //Autentikasi (Praktikum 11) 

    public function findUserByEmail(string $email): ?array
    {
        return $this->first(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1",
            "s",
            [$email]
        );
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        return $this->execute(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'user')",
            "sss",
            [$nama, $email, $passwordHash]
        ) > 0;
    }

    public function close(): void
    {
        $this->conn->close();
    }
}
