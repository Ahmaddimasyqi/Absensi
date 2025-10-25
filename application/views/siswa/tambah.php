  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman Tambah siswa</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item">siswa</li>
                  <li class="breadcrumb-item active">Tambah</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->

      <section class="section">
          <div class="row">
              <div class="col-lg-12 ">
                  <div class="card">
                      <div class="card-body">
                          <h5 class="card-title"> Form siswa</h5>

                          <!-- General Form Elements -->
                          <form action="<?= base_url('data/siswa/aksi_tambah') ?>" method="POST" enctype="multipart/form-data">

                              <div class="row mb-3">
                                  <label for="input" class="col-sm-2 col-form-label">NIS</label>
                                  <div class="col-sm-10">
                                      <input type="text" class="form-control" name="nis" required>
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label for="input" class="col-sm-2 col-form-label">Nama</label>
                                  <div class="col-sm-10">
                                      <input type="text" class="form-control" name="nama" required>
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label class="col-sm-2 col-form-label">Kelas</label>
                                  <div class="col-sm-10">
                                      <select class="form-select" aria-label="Default select example" name="id_kelas">
                                          <?php foreach ($kelas as $kel) : ?>
                                              <option value="<?= $kel->id_kelas ?>"><?= $kel->kelas ?> / <?= $kel->sub_kelas ?></option>
                                          <?php endforeach; ?>
                                      </select>
                                  </div>
                              </div>
                              <!-- <div class="row mb-3">
                                  <label for="inputText" class="col-sm-2 col-form-label">siswaname</label>
                                  <div class="col-sm-10">
                                      <input type="text" class="form-control" name="siswaname" required>
                                  </div>
                              </div>

                              <div class="row mb-3">
                                  <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
                                  <div class="col-sm-10">
                                      <input type="password" class="form-control" name="password" required>
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label for="inputNumber" class="col-sm-2 col-form-label">Jabatan</label>
                                  <div class="col-sm-10">
                                      <input type="text" class="form-control" name="jabatan" required>
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label class="col-sm-2 col-form-label">Hak Akses</label>
                                  <div class="col-sm-10">
                                      <select class="form-select" aria-label="Default select example" name="hakakses">
                                          <option value="admin">Admin</option>
                                          <option value="petugas">Petugas</option>
                                      </select>
                                  </div>
                              </div> -->

                              <!-- <div class="row mb-3">
                                  <label for="inputNumber" class="col-sm-2 col-form-label">File Upload</label>
                                  <div class="col-sm-10">
                                      <input class="form-control" type="file" id="formFile">
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                                  <div class="col-sm-10">
                                      <input type="date" class="form-control">
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label for="inputTime" class="col-sm-2 col-form-label">Time</label>
                                  <div class="col-sm-10">
                                      <input type="time" class="form-control">
                                  </div>
                              </div>

                              <div class="row mb-3">
                                  <label for="inputColor" class="col-sm-2 col-form-label">Color Picker</label>
                                  <div class="col-sm-10">
                                      <input type="color" class="form-control form-control-color" id="exampleColorInput" value="#4154f1" title="Choose your color">
                                  </div>
                              </div>
                              <div class="row mb-3">
                                  <label for="inputPassword" class="col-sm-2 col-form-label">Textarea</label>
                                  <div class="col-sm-10">
                                      <textarea class="form-control" style="height: 100px"></textarea>
                                  </div>
                              </div> -->
                              <!-- <fieldset class="row mb-3">
                                  <legend class="col-form-label col-sm-2 pt-0">Radios</legend>
                                  <div class="col-sm-10">
                                      <div class="form-check">
                                          <input class="form-check-input" type="radio" name="gridRadios" id="gridRadios1" value="option1" checked="">
                                          <label class="form-check-label" for="gridRadios1">
                                              First radio
                                          </label>
                                      </div>
                                      <div class="form-check">
                                          <input class="form-check-input" type="radio" name="gridRadios" id="gridRadios2" value="option2">
                                          <label class="form-check-label" for="gridRadios2">
                                              Second radio
                                          </label>
                                      </div>
                                      <div class="form-check disabled">
                                          <input class="form-check-input" type="radio" name="gridRadios" id="gridRadios" value="option" disabled="">
                                          <label class="form-check-label" for="gridRadios3">
                                              Third disabled radio
                                          </label>
                                      </div>
                                  </div>
                              </fieldset> -->
                              <!-- <div class="row mb-3">
                                  <legend class="col-form-label col-sm-2 pt-0">Checkboxes</legend>
                                  <div class="col-sm-10">

                                      <div class="form-check">
                                          <input class="form-check-input" type="checkbox" id="gridCheck1">
                                          <label class="form-check-label" for="gridCheck1">
                                              Example checkbox
                                          </label>
                                      </div>

                                      <div class="form-check">
                                          <input class="form-check-input" type="checkbox" id="gridCheck2" checked="">
                                          <label class="form-check-label" for="gridCheck2">
                                              Example checkbox 2
                                          </label>
                                      </div>

                                  </div>
                              </div> -->

                              <!-- <div class="row mb-3">
                                  <label class="col-sm-2 col-form-label">Disabled</label>
                                  <div class="col-sm-10">
                                      <input type="text" class="form-control" value="Read only / Disabled" disabled="">
                                  </div>
                              </div> -->



                              <!-- <div class="row mb-3">
                                  <label class="col-sm-2 col-form-label">Multi Select</label>
                                  <div class="col-sm-10">
                                      <select class="form-select" multiple="" aria-label="multiple select example">
                                          <option selected="">Open this select menu</option>
                                          <option value="1">One</option>
                                          <option value="2">Two</option>
                                          <option value="3">Three</option>
                                      </select>
                                  </div>
                              </div> -->

                              <div class="row mb-3">
                                  <label class="col-sm-2 col-form-label">
                                      <a href="<?= base_url('data/siswa/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a>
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