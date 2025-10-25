  <main id="main" class="main">

      <!-- <div class="pagetitle">
          <h1>Halaman Absensi</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">Absensi</li>
              </ol>
          </nav>
      </div>
       -->
      <!-- <a href="<?= base_url('data/siswa/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah siswa</a> -->
      <section class="section">
          <br>
          <div class="row">

              <div class="col-lg-4  ">
                  <div class="card">
                      <!-- <div class="filter">
                          <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                              <li class="dropdown-header text-start">
                                  <h6>Filter</h6>
                              </li>

                              <li><a class="dropdown-item" href="#">Today</a></li>
                              <li><a class="dropdown-item" href="#">This Month</a></li>
                              <li><a class="dropdown-item" href="#">This Year</a></li>
                          </ul>
                      </div> -->

                      <div class="card-body">
                          <h5 class="card-title">Form <span>| Ijin Siswa</span></h5>
                          <small><?= $this->session->flashdata('pesan'); ?></small>

                          <div class="activity">
                              <form action="<?= base_url('data/absensi/ijin_aksi') ?>" method="POST" enctype="multipart/form-data">
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Kelas</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="ijin_id_kelas" aria-label="Default select example" name="id_kelas" required>
                                              <option >Pilih</option>

                                              <?php foreach ($kelas as $kel) : ?>
                                                  <option value="<?= $kel->id_kelas ?>"><?= $kel->kelas ?> / <?= $kel->sub_kelas ?></option>
                                              <?php endforeach; ?>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Nama </label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="ijin_nis" aria-label="Default select example" name="nis" required>
                                              <option value="">Pilih</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Status Ijin</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" aria-label="Default select example" name="keterangan"required>
                                              <option value="M">(M) Masuk</option>
                                              <option value="T">(T) Telat</option>
                                              <option value="S">(S) Sakit</option>
                                              <option value="I">(I) Ijin</option>
                                              <option value="A">(A) Alasan</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">
                                          Tanggal
                                      </label>
                                      <div class="col-sm-8">
                                          <input type="date" name="tanggal" class="form-control"value="<?= date('Y-m-d') ?>" required>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">
                                          <!-- <a href="<?= base_url('data/siswa/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a> -->
                                      </label>
                                      <div class="col-sm-8">
                                          <button type="submit" class="btn btn-primary">Simpan</button>
                                      </div>
                                  </div>

                              </form>

                              <!-- <div class="activity-item d-flex">
                                  <div class="activite-label">32 min</div>
                                  <i class="bi bi-circle-fill activity-badge text-success align-self-start"></i>
                                  <div class="activity-content">
                                      Quia quae rerum <a href="#" class="fw-bold text-dark">explicabo officiis</a> beatae
                                  </div>
                              </div>
                              
                              <div class="activity-item d-flex">
                                  <div class="activite-label">56 min</div>
                                  <i class="bi bi-circle-fill activity-badge text-danger align-self-start"></i>
                                  <div class="activity-content">
                                      Voluptatem blanditiis blanditiis eveniet
                                  </div>
                              </div>
                               -->


                          </div>

                      </div>
                  </div>
              </div>
              <div class="col-lg-4 ">
                  <?php

                    // $tahun = date('Y'); //Mengambil tahun saat ini
                    // $bulan = '02'; //Mengambil bulan saat ini
                    // $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

                    // for ($i = 1; $i < $tanggal + 1; $i++) {
                    //     echo $i . " ";
                    // }

                    ?>
              </div>
              <div class="col-lg-4 ">

              </div>

          </div>
      </section>

  </main><!-- End #main -->