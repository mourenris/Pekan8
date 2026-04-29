<form action="<?= base_url('produk/tambah_aksi') ?>" method="post" enctype="multipart/form-data">
    <input type="text" name="nama_produk" placeholder="Nama Produk" required>
    <input type="number" name="harga" placeholder="Harga" required>
    <input type="file" name="gambar" required>
    
    <button type="submit">Simpan Data & Gambar</button>
</form>