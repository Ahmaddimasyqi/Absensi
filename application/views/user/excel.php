  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman User excel</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">User</li>
                  <li class="breadcrumb-item active">excel</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->

      <section class="section">
          <div class="row">
              <div class="col-lg-12">
                  <div class="card">
                      <img src="<?= base_url('assets/') ?>assets/img/ss_user.png" class="card-img-top" alt="...">
                      <div class="card-body">
                          <h5 class="card-title">Gambar Pengisian dengan excel</h5>
                          <p class="card-text">Gambah Diatas Adalah Format Pengisian excel harus sesuai dengan uarutan tersebut. Format ecel data di donload dengan link berikut <a href="<?= base_url('assets/assets/excel/user.xlsx') ?>">Link format excel</a></p>
                      </div>
                  </div>
              </div>

              <div class="col-lg-6">

                  <div class="card">
                      <div class="card-body">
                          <h5 class="card-title">Input Data excel User</h5>

                          <form action="<?= base_url('data/user/import_excel') ?>" method="post" enctype="multipart/form-data">
                              <div class="form-group">
                                  <label>Pilih File Excel</label>
                                  <input type="file" name="fileExcel">
                              </div>
                              <div>
                                  <button class='btn btn-success' type="submit">
                                      <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                                      Import
                                    </button>
                              </div>
                          </form> 
                      </div>
                  </div>

              </div>

              <div class="col-lg-6">

                  <div class="card">
                      <div class="card-body">
                          <h5 class="card-title">Download Data Excel User</h5>
                          <p>Berikut Link download data user 

                          <a target="_blank" href="<?= base_url('data/user/download_excel') ?>"> Link Download</a>
                          </p>
                      </div>
                  </div>

              </div>
          </div>
      </section>

  </main><!-- End #main -->