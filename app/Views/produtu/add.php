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
          <h5 class="mb-0">Aumenta Produtu</h5>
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

          <form action="<?= base_url('produtu/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
              <div class="col-md-6"> <!-- Kolom pertama -->

                <div class="mb-3">
                  <label class="form-label" for="naran_produtu"> <i class="bi bi-egg-fried me-1"></i> Naran Produtu</label>
                  <input type="text" class="form-control" id="naran_produtu" name="naran_produtu" placeholder="Naran Produtu ..."
                    value="<?= old('naran_produtu') ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="id_kategoria"> <i class="bi bi-list-ul me-1"></i> Kategoria</label>
                  <div class="select-style-1">
                    <div class="select-position">
                      <select class="form-control" id="id_kategoria" name="id_kategoria">
                        <option value="">-- Hili Kategoria --</option>
                        <?php foreach ($kategoria as $row): ?>
                          <option value="<?= $row['id_kategoria']; ?>"
                            <?= old('id_kategoria') == $row['id_kategoria'] ? 'selected' : '' ?>>
                            <?= $row['naran_kategoria']; ?>
                          </option>
                        <?php endforeach ?>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6"> <!-- Kolom pertama -->
                <div class="mb-3">
                  <label class="form-label" for="presu">
                    <i class="bi bi-cash-coin me-1"></i> Presu ($)
                  </label>
                  <input type="number" min="0" step="0.01" class="form-control" id="presu" name="presu" placeholder="$ 0.00" value="<?= old('presu') ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="image"><i class="bi bi-image-fill me-1"></i> Imajen</label>
                  <div class="input-group">
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <span class="input-group-text"> <i class="bi bi-upload"></i></span>
                  </div>
                </div>
              </div>
            </div> <!-- end row -->

            <button type="submit" class="btn btn-primary btn-icon-text">
              <i class="typcn typcn-document btn-icon-prepend"></i>
              Submit
            </button>
            <a href="<?= base_url('produtu') ?>" class="btn btn-secondary">Back</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<?= $this->endSection() ?>