  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Halaman Waktu</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Pages</li>
          <li class="breadcrumb-item active">Waktu</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- <a href="<?= base_url('data/waktu/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Waktu</a> -->
    <section class="section">
      <br>
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Waktu Masuk </h5>
              <small><?= $this->session->flashdata('pesan'); ?></small>

              <!-- General Form Elements -->
              <form>
                <!-- <div class="row mb-3">
                  <label for="inputText" class="col-sm-2 col-form-label">Tepat Waktu</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control">
                  </div>
                </div> -->
                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Tepat</label>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_tepat_awal" value="<?= $waktu->masuk_tepat_awal ?>" class="form-control" disabled>
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_tepat_awal" value="<?= $waktu->masuk_tepat_akhir ?>" class="form-control" disabled>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Telat </label>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_telat_awal" value="<?= $waktu->masuk_telat_awal ?>" class="form-control" disabled>
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_telat_akhir" value="<?= $waktu->masuk_telat_akhir ?>" class="form-control" disabled>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Tidak absen</label>
                  <div class="col-sm-5">
                    <input type="time" id="tidak_masuk_awal" value="<?= $waktu->tidak_masuk_awal ?>" class="form-control" disabled>
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="tidak_masuk_akhir" value="<?= $waktu->tidak_masuk_akhir ?>" class="form-control" disabled>
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">
                    <a href="<?= base_url('data/waktu/edit/') . $waktu->id_waktu ?>" class="btn btn-primary"><i class="bi bi-chevron-double-right"></i> Edit</a>

                  </label>
                  <div class="col-sm-10">
                    <!-- <button type="submit" class="btn btn-primary">Submit Form</button> -->
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>


        </div>


      </div>
    </section>

  </main><!-- End #main -->