<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function formatRupiah($n): string { return 'Rp ' . number_format((float) $n, 0, ',', '.'); }
function url(string $route = 'home/index', array $q = []): string
{
    return BASE_URL . '/' . $route . ($q ? '?' . http_build_query($q) : '');
}
function asset(string $path): string { return BASE_URL . '/assets/' . $path; }
function redirect(string $route, array $q = []): void { header('Location: ' . url($route, $q)); exit; }

function input(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}
function queryId(): int
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : $id;
}
function setFlash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function getFlash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function csrfToken(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrfValid(): bool { return is_string($_POST['csrf'] ?? null) && hash_equals(csrfToken(), $_POST['csrf']); }
function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

/** Tombol Ubah dan Hapus. Hapus dikirim lewat POST + token CSRF. */
function tombolAksi(string $module, int $id): string
{
    return '<div class="aksi"><a class="btn btn-kecil btn-garis" href="' . e(url("$module/ubah", ['id' => $id])) . '">Ubah</a>'
        . '<form method="post" action="' . e(url("$module/hapus")) . '" onsubmit="return confirm(\'Hapus data ini?\')">'
        . '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">'
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button class="btn btn-kecil btn-bahaya">Hapus</button></form></div>';
}

/** Hapus satu baris untuk modul mana pun (dipanggil oleh hapus.php tiap modul). */
function prosesHapus(string $table): void
{
    if (!isPost() || !csrfValid()) {
        setFlash('error', 'Penghapusan hanya lewat tombol Hapus.');
    } else {
        try {
            $n = (new Database())->delete($table, ['id' => (int) input('id')]);
            setFlash($n ? 'sukses' : 'error', $n ? 'Data berhasil dihapus.' : 'Data tidak ditemukan.');
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            setFlash('error', 'Data tidak dapat dihapus karena masih dipakai.');
        }
    }
    redirect("$table/index");
}
