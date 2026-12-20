<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; max-width: 720px; color: #222; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input { box-sizing: border-box; width: 100%; padding: 9px; margin-top: 5px; }
        button, a { display: inline-block; margin-top: 18px; padding: 9px 14px; border: 0; border-radius: 4px; text-decoration: none; cursor: pointer; }
        button { background: #1769aa; color: white; }
        a { background: #ddd; color: #222; }
        .error { background: #fde8e7; padding: 12px; margin: 12px 0; }
    </style>
</head>
<body>
    <h1><?= esc($judul) ?></h1>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php if (! empty($errors)): ?>
        <div class="error">
            <strong>Periksa kembali data:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="<?= esc($aksi) ?>" method="post">
        <?= csrf_field() ?>
        <label for="kode_produk">Kode Produk</label>
        <input id="kode_produk" name="kode_produk" maxlength="30" required
               value="<?= old('kode_produk', $produk['kode_produk'] ?? '') ?>">
        <label for="nama_produk">Nama Produk</label>
        <input id="nama_produk" name="nama_produk" maxlength="150" required
               value="<?= old('nama_produk', $produk['nama_produk'] ?? '') ?>">
        <label for="kategori">Kategori</label>
        <input id="kategori" name="kategori" maxlength="100"
               value="<?= old('kategori', $produk['kategori'] ?? '') ?>">
        <label for="harga">Harga</label>
        <input id="harga" name="harga" type="number" min="0" step="0.01" required
               value="<?= old('harga', $produk['harga'] ?? '') ?>">
        <label for="stok">Stok</label>
        <input id="stok" name="stok" type="number" min="0" step="1" required
               value="<?= old('stok', $produk['stok'] ?? '') ?>">
        <button type="submit">Simpan</button>
        <a href="<?= site_url('produk') ?>">Kembali</a>
    </form>
</body>
</html>
