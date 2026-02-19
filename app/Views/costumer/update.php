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
          <h5 class="mb-0">Update Kostumer</h5>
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

          <form action="<?= base_url('costumer/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_costumer" value="<?= $costumer['id_costumer'] ?>">

            <div class="row">

              <div class="col-md-6"> <!-- Kolom pertama -->

                <div class="mb-3">
                  <label class="form-label" for="naran"><i class="bi bi-person-fill me-1"></i>Naran costumer</label>
                  <input type="text" class="form-control" id="naran" placeholder="Prene Naran" name="naran" value="<?= $costumer['naran'] ?>">
                </div>


                <div class="mb-3">
                  <label class="form-label">
                    <i class="bi bi-gender-ambiguous me-1"></i> Seksu
                  </label>

                  <div class="row mt-1">
                    <div class="col-sm-4">
                      <div class="form-check">
                        <input type="radio" class="form-check-input" name="seksu" id="seksuMane" value="Mane" <?= $costumer['seksu'] == 'Mane' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="seksuMane">
                          <i class="bi bi-gender-male text-primary me-1"></i> Mane
                        </label>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="form-check">
                        <input type="radio" class="form-check-input" name="seksu" id="seksuFeto" value="Feto" <?= $costumer['seksu'] == 'Feto' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="seksuFeto"> <i class="bi bi-gender-female text-danger me-1"></i> Feto </label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label" for="numeru_telemovel">
                    <i class="bi bi-telephone-fill me-1"></i> Numeru Telemovel
                  </label>
                  <input type="tel" class="form-control" id="numeru_telemovel" name="numeru_telemovel" placeholder="Prene Numeru Telemovel" value="<?= $costumer['numeru_telemovel'] ?>">
                </div>

              </div>

              <!-- Kolom kedua -->
              <div class="col-md-6">

                <div class="mb-3">
                  <label class="form-label" for="enderesu"> <i class="bi bi-geo-alt-fill me-1"></i>Enderesu</label>
                  <input type="text" class="form-control" id="enderesu" placeholder="Prense Enderesu" name="enderesu" value="<?= $costumer['enderesu'] ?>">
                </div>


                <div class="mb-3">
                  <label class="form-label" for="email"> <i class="bi bi-envelope-fill me-1"></i>Email</label>
                  <input type="text" class="form-control" id="email" placeholder="Prense Email" name="email" value="<?= $costumer['email'] ?>">
                </div>


                <div class="mb-3">
                  <label class="form-label" for="image">
                    <i class="bi bi-image-fill me-1"></i> Imajen
                  </label>

                  <div class="mb-3">
                    <?php if (!empty($costumer['image'])) : ?>
                      <img id="image-preview" src="<?= base_url('uploads/' . $costumer['image']) ?>" width="110" height="110" class="mb-2 rounded" />
                    <?php else : ?>
                      <img id="image-preview" src="<?= base_url('uploads/default.png') ?>" width="110" height="110" class="mb-2 rounded" />
                    <?php endif; ?>

                    <div class="input-group">
                      <input type="file" name="image" id="image-upload" class="form-control" accept="image/*">
                      <span class="input-group-text"><i class="bi bi-upload"></i></span>
                    </div>
                    <input type="hidden" name="old_image" value="<?= $costumer['image'] ?>">
                  </div>
                </div>

              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-icon-text">
              Edit
              <i class="typcn typcn-document btn-icon-append"></i>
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