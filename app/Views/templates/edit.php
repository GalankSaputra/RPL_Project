<?= $this->extend('templates/main_template') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <h4>Edit SPBU</h4>
    </div>
    <div class="card-body">
        <form method="post" action="/spbu/update/<?= $spbu['id'] ?>">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="nama_spbu" class="form-label">Nama SPBU *</label>
                <input type="text" class="form-control <?= session('errors.nama_spbu') ? 'is-invalid' : '' ?>" 
                       id="nama_spbu" name="nama_spbu" value="<?= old('nama_spbu', $spbu['nama_spbu']) ?>" required>
                <?php if (session('errors.nama_spbu')): ?>
                    <div class="invalid-feedback">
                        <?= session('errors.nama_spbu') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat *</label>
                <textarea class="form-control <?= session('errors.alamat') ? 'is-invalid' : '' ?>" 
                          id="alamat" name="alamat" rows="3" required><?= old('alamat', $spbu['alamat']) ?></textarea>
                <?php if (session('errors.alamat')): ?>
                    <div class="invalid-feedback">
                        <?= session('errors.alamat') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="latitude" class="form-label">Latitude</label>
                        <input type="number" step="any" class="form-control" 
                               id="latitude" name="latitude" value="<?= old('latitude', $spbu['latitude']) ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="longitude" class="form-label">Longitude</label>
                        <input type="number" step="any" class="form-control" 
                               id="longitude" name="longitude" value="<?= old('longitude', $spbu['longitude']) ?>">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="/spbu" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>