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
          <h5 class="mb-0">Aumenta Order</h5>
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
          <form action="<?= base_url('order/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
              <div class="col-md-6"> <!-- Kolom pertama -->

                <div class="mb-3">
                  <label class="form-label" for="id_costumer">
                    <i class="bi bi-person-fill me-1"></i> Naran Kostumer
                  </label>

                  <div class="select-style-1">
                    <div class="select-position">
                      <select class="form-control" id="id_costumer" name="id_costumer">
                        <option value="">-- Hili Kostumer --</option>
                        <?php foreach ($costumer as $row): ?>
                          <option value="<?= $row['id_costumer']; ?>"
                            <?= old('id_costumer') == $row['id_costumer'] ? 'selected' : '' ?>>
                            <?= $row['naran']; ?>
                          </option>
                        <?php endforeach ?>
                      </select>
                    </div>
                  </div>
                </div>


                <div class="mb-3">
                  <label class="form-label" for="id_produtu"> <i class="bi bi-egg-fried me-1"></i> Produtu </label>
                  <div class="select-style-1">
                    <div class="select-position">
                      <select class="form-control" id="id_produtu" name="id_produtu">
                        <option value="">-- Hili Produtu --</option>

                        <?php foreach ($produtu as $row): ?>
                          <option value="<?= $row['id_produtu']; ?>"
                            <?= old('id_produtu') == $row['id_produtu'] ? 'selected' : '' ?>>
                            <?= $row['naran_produtu']; ?>
                          </option>
                        <?php endforeach ?>
                      </select>
                    </div>
                  </div>
                </div>

              </div>
              <!-- taka koluna primeriu -->

              <div class="col-md-6"> <!-- Kolom Kedua-->

                <div class="mb-3">
                  <label class="form-label" for="presu">
                    <i class="bi bi-cash-coin me-1"></i> Presu ($)
                  </label>
                  <input type="number" step="0.01" min="0" class="form-control" id="presu" name="presu" placeholder="$ 0.00" value="<?= old('presu') ?>">
                </div>

                <div class="mb-3">
                  <label class="form-label" for="kuantidade">
                    <i class="bi bi-calculator me-1"></i> Kuantidade
                  </label>
                  <input type="number" class="form-control" id="kuantidade" name="kuantidade" placeholder="" value="<?= old('kuantidade') ?>" min="0" step="1">
                </div>


              </div>
              <!-- taka koluna segundu -->
            </div>
            <button type="submit" class="btn btn-primary btn-icon-text">
              <i class="typcn typcn-document btn-icon-prepend"></i>
              Submit
            </button>
            <a href="<?= base_url('order') ?>" class="btn btn-secondary">Back</a>
          </form>
        </div>
      </div>
    </div>
  </div>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <?= $this->endSection() ?>