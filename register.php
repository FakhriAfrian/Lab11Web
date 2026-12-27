<?php
if (Auth::check()) redirect('dashboard/index');

$errors = [];
$old = ['nama' => input('nama'), 'email' => input('email')];

if (isPost()) {
    $password   = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

    if (!csrfValid()) {
        $errors['nama'] = 'Sesi formulir kedaluwarsa, kirim ulang.';
    } elseif ($old['nama'] === '' || mb_strlen($old['nama']) > 100) {
        $errors['nama'] = 'Nama wajib diisi (maks. 100 karakter).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 120) {
        $errors['email'] = 'Email yang valid wajib diisi.';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password minimal 8 karakter.';
    } elseif (strlen($password) > 72) { // batas bcrypt
        $errors['password'] = 'Password maksimal 72 byte.';
    } elseif ($password !== $konfirmasi) {
        $errors['konfirmasi'] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        try {
            $db = new Database();
            if ($db->findUserByEmail($old['email'])) {
                $errors['email'] = 'Email sudah terdaftar.';
            } else {
                $db->registerUser($old['nama'], $old['email'], password_hash($password, PASSWORD_DEFAULT));
                setFlash('sukses', 'Registrasi berhasil. Silakan login.');
                redirect('auth/login');
            }
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $errors['email'] = 'Registrasi gagal, coba lagi.';
        }
    }
}

// Tidak ada field role: akun baru selalu "user".
$form = new Form(url('auth/register'), "Daftar");
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama', 'text', [], ['required' => true]);
$form->addField('email', 'Email', 'email', [], ['required' => true]);
$form->addField('password', 'Password', 'password', [], ['required' => true, 'minlength' => 8]);
$form->addField('konfirmasi', 'Konfirmasi Password', 'password', [], ['required' => true, 'minlength' => 8]);
$form->setValues($old);
$form->setErrors($errors);
?>
<h1 class="judul-halaman">Registrasi Pengguna</h1>
<section class="kartu"><?php $form->displayForm(); ?>
<p class="catatan">Sudah punya akun? <a href="<?= e(url('auth/login')) ?>">Login</a></p></section>
