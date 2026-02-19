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
                    <h5 class="mb-0">Aumenta Kostumer</h5>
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

                    <form action="<?= base_url('costumer/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6"> <!-- Kolom pertama -->
                                <div class="mb-3">
                                    <label class="form-label" for="naran"> <i class="bi bi-person-fill me-1"></i> Naran Kostumer </label>
                                    <input type="text" class="form-control" id="naran" name="naran" placeholder="Naran Kostumer ..." value="<?= old('naran') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="jenis_kelamin"><i class="bi bi-gender-ambiguous me-1"></i> Seksu</label>
                                    <div class="row mt-1">
                                        <div class="col-sm-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="seksu" id="seksuMane" value="Mane" <?= old('seksu') == 'Mane' ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="seksuMane"><i class="bi bi-gender-male text-primary me-1"></i> Mane</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="seksu" id="seksuFeto" value="Feto" <?= old('seksu') == 'Feto' ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="seksuFeto"><i class="bi bi-gender-female text-danger me-1"></i> Feto </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <label class="form-label" for="numeru_telemovel">
                                        <i class="bi bi-telephone-fill me-1"></i> Numeru Telefone
                                    </label>
                                    <input type="number" class="form-control" id="numeru_telemovel" name="numeru_telemovel" placeholder="Numeru Telefone ..." value="<?= old('numeru_telemovel') ?>">
                                </div>

                            </div>

                            <div class="col-md-6"> <!-- Kolom kedua -->

                                <div class="mb-3">
                                    <label class="form-label" for="enderesu"><i class="bi bi-geo-alt-fill me-1"></i> Enderesu</label>
                                    <input type="text" class="form-control" id="enderesu" name="enderesu" placeholder="Enderesu ..." value="<?= old('enderesu') ?>">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="email">
                                        <i class="bi bi-envelope-fill me-1"></i> Email
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email ..." value="<?= old('email') ?>">
                                </div>


                                <div class="mb-3">
                                    <label class="form-label" for="image">
                                        <i class="bi bi-image-fill me-1"></i> Imajen
                                    </label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                        <span class="input-group-text">
                                            <i class="bi bi-upload"></i>
                                        </span>
                                    </div>
                                </div>

                            </div>
                            <!-- taka koluna segundu -->
                        </div>
                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="typcn typcn-document btn-icon-prepend"></i>
                            Submit
                        </button>
                        <a href="<?= base_url('costumer') ?>" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<?= $this->endSection() ?>