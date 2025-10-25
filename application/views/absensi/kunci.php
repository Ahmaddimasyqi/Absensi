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

              <div class="col-lg-12  ">
                  <div class="card">


                      <div class="card-body">
                          <h5 class="card-title">Form <span>| Tutup Absensi Siswa</span></h5>

                          <div class="activity">
                              <form action="<?= base_url('data/absensi/kunci_absensi') ?>" method="POST" enctype="multipart/form-data">

                                  <div class="row mb-3">

                                      <?php
                                        $angkatan = $this->db->query("SELECT * FROM kelas GROUP BY kelas")->result();
                                        ?>
                                      <h4 class="text-center"> Data Absensi Hari Ini </h4>
                                      <table class="table table-bordered">
                                          <thead>
                                              <tr>
                                                  <th scope="col" class="text-center">Kelas</th>
                                                  <th scope="col" class="text-center">A</th>
                                                  <th scope="col" class="text-center">B</th>
                                                  <th scope="col" class="text-center">C</th>
                                                  <th scope="col" class="text-center">D</th>
                                                  <th scope="col" class="text-center">E</th>
                                                  <th scope="col" class="text-center">F</th>
                                                  <th scope="col" class="text-center">G</th>
                                                  <th scope="col" class="text-center">H</th>
                                              </tr>
                                          </thead>
                                          <tbody>
                                              <?php $hari_ini = date('Y-m-d'); ?>
                                              <?php foreach ($angkatan as $ang) : ?>
                                                  <tr>
                                                      <td class="text-center"><?= $ang->kelas ?>; n =
                                                          <?php
                                                            echo  $this->db->query("SELECT * FROM siswa LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE kelas.kelas = '$ang->kelas'  ")->num_rows();
                                                            ?>
                                                      </td>
                                                      <?php
                                                        $sub_kelas = $this->db->query("SELECT * FROM kelas WHERE kelas = '$ang->kelas' ")->result();
                                                        ?>
                                                      <?php foreach ($sub_kelas as $sub) : ?>
                                                          <?php
                                                            $jml_kl =  $this->db->query("SELECT * FROM siswa WHERE id_kelas = '$sub->id_kelas'  ")->num_rows();
                                                            $ab_kl =  $this->db->query("SELECT * FROM absensi WHERE id_kelas = '$sub->id_kelas' AND tanggal = '$hari_ini' ")->num_rows();
                                                            ?>
                                                          <td class=" 
                                                          <?php
                                                            if ($jml_kl == 0) {
                                                            } elseif ($jml_kl == $ab_kl) {
                                                                echo 'table-active ';
                                                            } else {
                                                            }
                                                            ?>
                                                          
                                                          text-center">

                                                              <?php
                                                                if ($jml_kl == 0) {
                                                                } elseif ($jml_kl == $ab_kl) {
                                                                    echo $ab_kl;
                                                                } else {
                                                                    echo $ab_kl;
                                                                }
                                                                ?>
                                                              
                                                          </td>
                                                      <?php endforeach; ?>
                                                  </tr>
                                              <?php endforeach; ?>
                                          </tbody>
                                      </table>

                                  </div>

                                  <div class="row mb-3">
                                      <input type="hidden" value="bulan" name="pilihan">
                                      <input type="hidden" value="<?= set_value('pil') ?>1" name="pil">

                                      <label class="col-sm-4 col-form-label">Kelas</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="bulan_kelas" aria-label="Default select example" name="id_kelas">
                                              <option value="123">All - Siswa</option>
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
                                      <label class="col-sm-5 col-form-label">
                                          <?php
                                            $jumlah_siswa = $this->db->query("SELECT * FROM siswa")->num_rows();
                                            // echo $jumlah_siswa;

                                            $tanggal = date('Y-m-d');
                                            $jumlah_absensi_hari_ini = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ")->num_rows();
                                            // echo $jumlah_absensi_hari_ini;

                                            if ($jumlah_siswa == $jumlah_absensi_hari_ini) {
                                                echo "Absensi Sudah di kunci";
                                            } elseif ($jumlah_siswa > $jumlah_absensi_hari_ini) {
                                                echo "Absensi Belum di kunci";
                                            }
                                            ?>
                                      </label>
                                      <div class="col-sm-7">
                                          <?php
                                            if ($jumlah_siswa == $jumlah_absensi_hari_ini) { ?>
                                              <a class="btn btn-primary">
                                                  <i class="bi bi-lock"></i>
                                                  Terkunci</a>
                                          <?php } elseif ($jumlah_siswa > $jumlah_absensi_hari_ini) { ?>

                                              <button type="submit" class="btn btn-warning">
                                                  <i class="bi bi-key"></i>
                                                  kunci absensi</button>
                                          <?php }
                                            ?>



                                      </div>
                                  </div>

                              </form>

                          </div>

                      </div>
                  </div>
              </div>
              <div class="col-lg-4 ">

              </div>


          </div>
      </section>

  </main><!-- End #main -->