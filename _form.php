<?php
$errors = [];
if (isPost()) {
    $old = ['nama' => input('nama'), 'keterangan' => input('keterangan')];
    if (!csrfValid()) $errors['nama'] = 'Sesi formulir kedaluwarsa, kirim ulang.';
    elseif ($old['nama'] === '' || mb_strlen($old['nama']) > 60) $errors['nama'] = 'Nama wajib diisi (maks. 60).';
    if (mb_strlen($old['keterangan']) > 200) $errors['keterangan'] = 'Maksimal 200 karakter.';
    if (!$errors) {
        try {
            $id ? $db->update('kategori', $old, ['id' => $id]) : $db->insert('kategori', $old);
            setFlash('sukses', 'Kategori berhasil disimpan.');
            redirect('kategori/index');
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $errors['nama'] = 'Nama kategori sudah dipakai.';
        }
    }
}
$form = new Form(url($id ? 'kategori/ubah' : 'kategori/tambah', $id ? ['id' => $id] : []), "Simpan");
$form->addHidden('csrf', csrfToken());
$form->addField('nama', 'Nama Kategori', 'text', [], ['required' => true]);
$form->addField('keterangan', 'Keterangan', 'textarea');
$form->setValues($old);
$form->setErrors($errors);
?>
<h1 class="judul-halaman"><?= e($title) ?></h1>
<section class="kartu"><?php $form->displayForm(); ?></section>
