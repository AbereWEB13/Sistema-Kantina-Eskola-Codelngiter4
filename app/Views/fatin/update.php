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
          <h5 class="mb-0">Update Fatin</h5>
        </div>
        <div class="card-body">
          <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible show fade">
              <div class="alert-body">
                <button class="close" data-dismiss="alert">
                  <span>×</span>
                </button>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                  <p>Error: <?= esc($error) ?></p>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
          <form action="<?= base_url('fatin/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_fatin" value="<?= $fatin['id_fatin'] ?>">

            <div class="row">
              <div class="col-md-6"> <!-- Kolom pertama -->
                <div class="mb-3">
                  <label class="form-label" for="kode_fatin"><i class="bi bi-upc-scan me-1"></i>Kode fatin</label>
                  <input type="text" class="form-control" id="kode_fatin" placeholder=".." name="kode_fatin" value="<?= $fatin['kode_fatin'] ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="naran_fatin"><i class="bi bi-card-text me-1"></i>Naran Fatin </label>
                  <input type="text" class="form-control" id="naran_fatin" placeholder=".." name="naran_fatin" value="<?= $fatin['naran_fatin'] ?>">
                </div>
                <div class="mb-3">
                  <label class="form-label" for="oras_loke"> <i class="bi bi-clock-fill me-1"></i>Oras Loke</label>
                  <input type="time" class="form-control" id="oras_loke" placeholder=".." name="oras_loke" value="<?= $fatin['oras_loke'] ?>">
                </div>
              </div>
              <!-- Kolom kedua -->
              <div class="col-md-6">

                <div class="mb-3">
                  <label class="form-label" for="oras_taka"><i class="bi bi-clock-fill me-1"></i>Oras Taka</label>
                  <input type="time" class="form-control" id="oras_taka" placeholder=".." name="oras_taka" value="<?= $fatin['oras_taka'] ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="image"><i class="bi bi-geo-alt-fill me-1"></i> Lokasaun </label>
                  <div class="mb-3">
                    <?php if (!empty($fatin['image'])) : ?>
                      <img id="image-preview" src="<?= base_url('uploads/' . $fatin['image']) ?>" width="110" height="110" class="mb-2 rounded" /><?php else : ?>
                      <img id="image-preview" src="<?= base_url('uploads/default.png') ?>" width="110" height="110" class="mb-2 rounded" />
                    <?php endif; ?>
                    <div class="input-group">
                      <input type="file" name="image" id="image-upload" class="form-control" accept="image/*">
                      <span class="input-group-text"><i class="bi bi-upload"></i></span>
                    </div>
                    <input type="hidden" name="old_image" value="<?= $fatin['image'] ?>">
                  </div>
                </div>

              </div>
            </div>
            <button type="submit" class="btn btn-primary btn-icon-text">
              Edit
              <i class="typcn typcn-document btn-icon-append"></i>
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