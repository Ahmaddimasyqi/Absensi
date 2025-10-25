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
                          <h5 class="card-title">Laporan Bulan <span>| Today</span></h5>

                          <div class="activity">
                              <form action="<?= base_url('data/absensi/bulan') ?>" method="POST" enctype="multipart/form-data">
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Kelas</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" aria-label="Default select example" name="id_kelas">
                                              <?php foreach ($kelas as $kel) : ?>
                                                  <option value="<?= $kel->id_kelas ?>"><?= $kel->kelas ?> / <?= $kel->sub_kelas ?></option>
                                              <?php endforeach; ?> </select>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Bulan</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" aria-label="Default select example" name="bulan">
                                              <option value="01">Januari</option>
                                              <option value="02">Februari</option>
                                              <option value="03">Maret</option>
                                              <option value="04">April</option>
                                              <option value="05">Mei</option>
                                              <option value="06">Juni</option>
                                              <option value="07">Juli</option>
                                              <option value="08">Agustus</option>
                                              <option value="09">September</option>
                                              <option value="10">Oktober</option>
                                              <option value="11">November</option>
                                              <option value="12">Desember</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">Tahun</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" aria-label="Default select example" name="tahun">
                                              <?php $mulai = date('Y') - 20;
                                                for ($i = $mulai; $i < $mulai + 21; $i++) {
                                                    $sel = $i == date('Y') ? 'selected="selected"' : '';
                                                    echo '<option value="' . $i . '"' . $sel . '>' . $i . '</option>';
                                                }
                                                ?>
                                          </select>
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



                          </div>

                      </div>
                  </div>
              </div>
              <div class="col-lg-4 ">

              </div>
              <div class="col-lg-4 ">

              </div>

              <div class="col-lg-12 ">
                  Kelas : <?= $id_kelas[0] ?><br>
                  Periode : <?= $bulan_pilih[0] ?> <?= $tahun_pilih[0] ?>

                  <table class="table ">
                      <thead>
                          <tr>
                              <th scope="col">#</th>
                              <th scope="col">NIS</th>
                              <th scope="col">Nama</th>
                              <th scope="col">Kelas</th>
                              <?php
                                $tahun = date('Y'); //Mengambil tahun saat ini
                                $bulan = date('m'); //Mengambil bulan saat ini
                                $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

                                for ($i = 1; $i < $tanggal + 1; $i++) {
                                    echo "<th>" . $i . "</th> ";
                                }

                                ?>
                              <th scope="col">Jumlah</th>

                          </tr>
                      </thead>
                      <tbody>
                          <?php $no = 1; ?>
                          <?php foreach ($siswa as $us) : ?>
                              <tr>
                                  <th scope="row"><?= $no++ ?></th>
                                  <td><?= $us->nis ?></td>
                                  <td>
                                      <?php
                                        $kli = $this->db->query("SELECT * FROM siswa WHERE nis = $us->nis ")->row();
                                        ?>
                                      <?= $kli->nama ?>
                                  </td>
                                  <td>
                                      <?php
                                        $kle = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $us->id_kelas ")->row();
                                        ?>
                                      <?= $kle->sub_kelas ?>

                                  </td>

                                  <?php

                                    $tahun = date('Y'); //Mengambil tahun saat ini
                                    $bulan = date('m'); //Mengambil bulan saat ini
                                    $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

                                    for ($i = 1; $i < $tanggal + 1; $i++) {
                                        $cari_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis' AND DAY(tanggal) = '$i' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal)")->num_rows();
                                        if ($cari_absen > 0) {
                                            echo "<td><i class='bi bi-check'></i></td> ";
                                        } else {
                                            echo "<td>-</td> ";
                                        }
                                    }

                                    ?>
                                  <td>
                                      <?php
                                        $jumlah_absen = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal)")->row();
                                        echo $jumlah_absen->jumlah;
                                        ?>
                                  </td>

                              </tr>
                          <?php endforeach; ?>

                      </tbody>
                  </table>
                  <!-- End Table with stripped rows -->


              </div>



          </div>
      </section>

  </main><!-- End #main -->