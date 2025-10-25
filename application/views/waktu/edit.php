  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Halaman Edit Waktu</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Pages</li>
          <li class="breadcrumb-item">Waktu</li>
          <li class="breadcrumb-item active">Edit</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12 ">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"> Form Edit Waktu</h5>

              <!-- General Form Elements -->
              <form action="<?= base_url('data/waktu/aksi_edit') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="id_waktu" name="id_waktu" value="<?= $waktu->id_waktu ?>" class="form-control">

                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Tepat</label>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_tepat_awal" name="masuk_tepat_awal" value="<?= $waktu->masuk_tepat_awal ?>" class="form-control">
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_tepat_awal" name="masuk_tepat_akhir" value="<?= $waktu->masuk_tepat_akhir ?>" class="form-control">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Telat </label>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_telat_awal" name="masuk_telat_awal" value="<?= $waktu->masuk_telat_awal ?>" class="form-control">
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="masuk_telat_akhir" name="masuk_telat_akhir" value="<?= $waktu->masuk_telat_akhir ?>" class="form-control">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="inputTime" class="col-sm-2 col-form-label">Waktu Tidak absen</label>
                  <div class="col-sm-5">
                    <input type="time" id="tidak_masuk_awal" name="tidak_masuk_awal" value="<?= $waktu->tidak_masuk_awal ?>" class="form-control">
                  </div>
                  <div class="col-sm-5">
                    <input type="time" id="tidak_masuk_akhir" name="tidak_masuk_akhir" value="<?= $waktu->tidak_masuk_akhir ?>" class="form-control">
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label">
                    <a href="<?= base_url('data/waktu/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a>
                  </label>
                  <div class="col-sm-10">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
                </div>

              </form><!-- End General Form Elements -->

            </div>
          </div>

        </div>

      </div>
    </section>

  </main><!-- End #main -->