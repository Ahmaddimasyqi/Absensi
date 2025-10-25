  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman siswa</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">siswa</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->

      <!-- <a href="<?= base_url('data/siswa/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah siswa</a> -->
      <section class="section">
          <br>
          <div class="row">

              <div class="col-lg-6">
                  <div class="card ">
                      <div class="card-body">
                          <h5 class="card-title">Form <span>| Hapus data siswa</span></h5>
                          <div class="activity">
                              <small><?= $this->session->flashdata('pesan'); ?></small>

                              <form action="<?= base_url('data/siswa/hapus_siswa') ?>" method="POST" enctype="multipart/form-data">
                                  <div class="row mb-3">
                                      <input type="hidden" value="harian" name="pilihan">
                                      <input type="hidden" value="<?= set_value('pil') ?>1" name="pil">

                                      <label class="col-sm-4 col-form-label">Hapus Data Siswa</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="harian_kelas" aria-label="Default select example" name="id_kelas">
                                              <option value="123">All - Siswa </option>
                                              <option value="111">All - kelas 7</option>
                                              <option value="222">All - kelas 8</option>
                                              <option value="333">All - kelas 9</option>
                                              <?php foreach ($kelas as $kel) : ?>
                                                  <option value="<?= $kel->id_kelas ?>"><?= $kel->kelas ?> / <?= $kel->sub_kelas ?></option>
                                              <?php endforeach; ?>
                                          </select>
                                      </div>

                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">
                                          <!-- <a href="<?= base_url('data/siswa/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a> -->
                                      </label>
                                      <div class="col-sm-8">
                                          <button type="submit" class="btn btn-danger">Hapus</button>
                                      </div>
                                  </div>
                              </form>
                          </div>

                      </div>
                  </div>
              </div>

          </div>
      </section>

  </main><!-- End #main -->