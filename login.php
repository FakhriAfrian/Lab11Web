<?php
if (Auth::check()) redirect('dashboard/index');

$pesan = "";
if (isPost()) {
    $email    = input('email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $user = csrfValid() ? (new Database())->findUserByEmail($email) : null;
    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true); // cegah session fixation
        $_SESSION["user"] = [        // tanpa password / password_hash
            "id"    => (int) $user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"],
        ];
        redirect('dashboard/index');
    }
    $pesan = "Email atau password tidak sesuai.";
}

$form = new Form(url('auth/login'), "Login");
$form->addHidden('csrf', csrfToken());
$form->addField('email', 'Email', 'email', [], ['required' => true]);
$form->addField('password', 'Password', 'password', [], ['required' => true]);
$form->setValues(['email' => input('email')]);
?>
<h1 class="judul-halaman">Login</h1>
<?php if (isset($_GET['keluar'])): ?><div class="alert alert-sukses">Anda telah logout.</div><?php endif; ?>
<?php if ($pesan): ?><div class="alert alert-error"><?= e($pesan) ?></div><?php endif; ?>
<section class="kartu"><?php $form->displayForm(); ?>
<p class="catatan">Belum punya akun? <a href="<?= e(url('auth/register')) ?>">Registrasi</a></p></section>
