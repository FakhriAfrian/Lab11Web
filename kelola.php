<?php
// Hanya admin: diperiksa oleh router melalui Auth::requireRole('admin').
$db = new Database();
if (isPost()) {
    $u = csrfValid() ? $db->get('users', ['id' => (int) input('id')]) : null;
    $ok = $u && $u['role'] !== 'admin' && $db->deleteUser($u['id']);
    setFlash($ok ? 'sukses' : 'error', $ok ? 'Pengguna dihapus.' : 'Pengguna tidak dapat dihapus.');
    redirect('admin/kelola');
}
$users = $db->getAllUsers();
?>
<h1 class="judul-halaman">Kelola Pengguna</h1>
<section class="kartu tabel-wrap"><table>
  <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr><td><?= (int) $u['id'] ?></td><td><?= e($u['nama']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td>
    <td><?php if ($u['role'] !== 'admin'): ?>
      <form method="post" onsubmit="return confirm('Hapus pengguna ini?')">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <button class="btn btn-kecil btn-bahaya" name="id" value="<?= (int) $u['id'] ?>">Hapus</button>
      </form>
    <?php else: ?>-<?php endif; ?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></section>
