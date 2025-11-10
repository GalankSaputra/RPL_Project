<?= $this->extend('templates/main_template') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data SPBU</h1>
    <a href="/spbu/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah SPBU
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama SPBU</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Latitude</th>
                        <th scope="col">Longitude</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Updated At</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($spbu)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data SPBU</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($spbu as $item): ?>
                            <tr>
                                <th scope="row"><?= $item['id'] ?></th>
                                <td><?= $item['nama_spbu'] ?></td>
                                <td><?= $item['alamat'] ?></td>
                                <td><?= $item['latitude'] ?? '-' ?></td>
                                <td><?= $item['longitude'] ?? '-' ?></td>
                                <td><?= $item['created_at'] ?></td>
                                <td><?= $item['updated_at'] ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="/spbu/edit/<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="/spbu/delete/<?= $item['id'] ?>" class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus SPBU <?= $item['nama_spbu'] ?>?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>