  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman Lihat User</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item">User</li>
                  <li class="breadcrumb-item active">Lihat</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->

      <section class="section">
          <div class="row">
              <div class="col-lg-12 ">
                  <div class="card">
                      <div class="card-body">
                          <h5 class="card-title"> Form User</h5>

                          <!-- General Form Elements -->


                          <div class="row mb-3">
                              <label for="input" class="col-sm-2 col-form-label">NIS</label>
                              <div class="col-sm-10">
                                  <input type="hidden" class="form-control" name="id_siswa" value="<?= $siswa->id_siswa ?>" required>
                                  <input type="text" class="form-control" name="nis" value="<?= $siswa->nis ?>" required disabled>
                              </div>
                          </div>
                          <div class="row mb-3">
                              <label for="input" class="col-sm-2 col-form-label">Nama</label>
                              <div class="col-sm-10">
                                  <input type="text" class="form-control" name="nama" value="<?= $siswa->nama ?>" required disabled>
                              </div>
                          </div>
                          <div class="row mb-3">
                              <label class="col-sm-2 col-form-label">Kelas</label>
                              <div class="col-sm-10">
                                  <select class="form-select" aria-label="Default select example" name="id_kelas" disabled>
                                      <?php foreach ($kelas as $kel) : ?>
                                          <?php if ($kel->id_kelas == $siswa->id_kelas) { ?>
                                              <option value="<?= $kel->id_kelas ?>" selected> <?= $kel->sub_kelas ?></option>
                                          <?php } else { ?>
                                              <option value="<?= $kel->id_kelas ?>"> <?= $kel->sub_kelas ?> </option>
                                          <?php } ?>
                                      <?php endforeach; ?>
                                  </select>
                              </div>
                          </div>


                          <div class="row mb-3">
                              <label class="col-sm-2 col-form-label">
                                  <a href="<?= base_url('data/siswa/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a>
                              </label>
                              <div class="col-sm-10">

                              </div>
                          </div>

                          </form><!-- End General Form Elements -->

                      </div>
                  </div>

              </div>

          </div>
      </section>

  </main><!-- End #main -->