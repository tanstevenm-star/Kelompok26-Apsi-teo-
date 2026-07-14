<?php
date_default_timezone_set('Asia/Jakarta');
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function base_url(string $path = ''): string {
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
        foreach (['/buku/', '/anggota/', '/peminjaman/', '/laporan/'] as $folder) {
            $pos = strpos($script, $folder);
            if ($pos !== false) { $base = rtrim(substr($script, 0, $pos), '/'); break; }
        }
        if ($base === '/' || $base === '.') $base = '';
    }
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}
function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . base_url($path)); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'][] = compact('type','message'); }
function get_flashes(): array { $f=$_SESSION['flash']??[]; unset($_SESSION['flash']); return $f; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf']??'', $_REQUEST['csrf']??'')) { http_response_code(419); die('Token keamanan tidak valid. Muat ulang halaman.'); } }
function logged_in(): bool { return !empty($_SESSION['user']); }
function user(): array { return $_SESSION['user'] ?? []; }
function is_admin(): bool { return (user()['role'] ?? '') === 'admin'; }
function require_login(): void { if (!logged_in()) redirect('login.php'); }
function require_admin(): void { require_login(); if (!is_admin()) { flash('danger','Akses hanya untuk admin.'); redirect('dashboard.php'); } }
function rupiah(float|int $v): string { return 'Rp ' . number_format($v,0,',','.'); }
function badge_status(string $status): string {
    $map=['dipinjam'=>'warning','dikembalikan'=>'success','ditolak'=>'danger','menunggu'=>'info','lunas'=>'success','belum_bayar'=>'danger','aktif'=>'success','diblokir'=>'danger'];
    return '<span class="badge badge-'.($map[$status]??'secondary').'">'.e(ucwords(str_replace('_',' ',$status))).'</span>';
}
