<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Inventaris</h5>
        <a href="?page=tambah" class="btn btn-primary btn-sm">Tambah Barang</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $data = getAllBarang();
                while($row = mysqli_fetch_assoc($data)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama_barang']; ?></td>
                    <td><?= $row['nama_kategori']; ?></td>
                    <td><?= $row['stok']; ?></td>
                    <td>
                        <span class="badge <?= $row['kondisi'] == 'Baik' ? 'bg-success' : 'bg-danger'; ?>">
                            <?= $row['kondisi']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="?action=hapus&id=<?= $row['id_barang']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>