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
          <h5 class="mb-0">Update kategoria</h5>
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

          <form action="<?= base_url('kategoria/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_kategoria" value="<?= $kategoria['id_kategoria'] ?>">

            <div class="mb-3">
              <label class="form-label"><i class="bi bi-list-ul me-1"></i> Kategoria </label>
              <div class="row mt-1">

                <!-- Makanan -->
                <div class="col-sm-4">
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="naran_kategoria" id="kategoriaMakanan" value="Makanan" <?= $kategoria['naran_kategoria'] == 'Makanan' ? 'checked' : '' ?>>

                    <label class="form-check-label" for="kategoriaMakanan">
                      <i class="bi bi-egg-fried me-1"></i> Makanan
                    </label>
                  </div>
                </div>

                <!-- Minuman -->
                <div class="col-sm-4">
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="naran_kategoria" id="kategoriaMinuman" value="Minuman" <?= $kategoria['naran_kategoria'] == 'Minuman' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="kategoriaMinuman"><i class="bi bi-cup-fill me-1"></i> Minuman</label>
                  </div>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <div class="mb-3">
                <label class="form-label" for="deskrisaun"> <i class="bi bi-file-text-fill me-1"></i> Deskrisaun </label>
                <textarea class="form-control" id="deskrisaun" name="deskrisaun" rows="5" placeholder="Deskrisaun ..."><?= trim($kategoria['deskrisaun']) ?></textarea>
              </div>

            </div>


            <button type="submit" class="btn btn-primary btn-icon-text">
              Edit
              <i class="typcn typcn-document btn-icon-append"></i>
            </button>
            <a href="<?= base_url('kategoria') ?>" class="btn btn-secondary">Back</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<?= $this->endSection() ?>