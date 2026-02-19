<?= $this->extend('layout\main') ?>
<?= $this->section('content') ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div style="text-align: center;">
                    <img src="<?= base_url(); ?>public/assets/images/logo/kantina.png" alt="Logo" height="100px" />
                    <h6>Manajementu Kantina Eskola</h6>
                </div>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Aumenta Fatin</h5>
                </div>

                <div class="card-body">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible show fade">
                            <div class="alert-body">
                                <button class="close" data-dismiss="alert">
                                    <span>×</span>
                                </button>
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    Error: <?= esc($error) ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('fatin/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6"> <!-- Kolom pertama -->

                                <div class="mb-3">
                                    <label class="form-label" for="kode_fatin"><i class="bi bi-upc-scan me-1"></i> Kode Fatin</label>
                                    <input type="text" class="form-control" id="kode_fatin" name="kode_fatin" placeholder="Kode Fatin ..." value="<?= old('kode_fatin') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="naran_fatin"><i class="bi bi-card-text me-1"></i> Naran Fatin </label>
                                    <input type="text" class="form-control" id="naran_fatin" name="naran_fatin" placeholder="Naran Fatin ..." value="<?= old('naran_fatin') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="oras_loke"><i class="bi bi-clock-fill me-1"></i> Oras Loke</label>
                                    <input type="time" class="form-control" id="oras_loke" name="oras_loke" placeholder="Oras Loke ..." value="<?= old('oras_loke') ?>">
                                </div>

                            </div>

                            <div class="col-md-6"><!-- Kolom kedua -->
                                <div class="mb-3">
                                    <label class="form-label" for="oras_taka"><i class="bi bi-clock-fill me-1"></i> Oras Taka</label>
                                    <input type="time" class="form-control" id="oras_taka" placeholder="Oras taka ..." name="oras_taka" value="<?= old('oras_taka') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="lokasaun"><i class="bi bi-geo-alt-fill me-1"></i> Lokasaun</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="lokasaun" name="image" accept="image/*" placeholder="Prene Lokasaun ...">
                                        <span class="input-group-text"><i class="bi bi-upload"></i>
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="typcn typcn-document btn-icon-prepend"></i>
                            Submit
                        </button>
                        <a href="<?= base_url('fatin') ?>" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<?= $this->endSection() ?>