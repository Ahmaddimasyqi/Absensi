  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman Absensi</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">Absensi</li>
              </ol>
          </nav>
      </div>

      <!-- <a href="<?= base_url('data/siswa/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah siswa</a> -->
      <section class="section">
          <br>
          <div class="row">
              <?php
                // $tanggal = cal_days_in_month(CAL_GREGORIAN, '02', '2021');
                // echo $tanggal+1;

                // $orgDate = "2019-09-15";
                // $newDate = date("d-m-Y", strtotime($orgDate));
                // echo "New date format is: " . $newDate . " (MM-DD-YYYY)";  
                ?>

              <div class="col-lg-4 ">
                  <div class="card">
                      <div class="card-body">
                          <h5 class="card-title">Laporan <span>| Harian</span></h5>
                          <div class="activity">
                              <form action="<?= base_url('data/absensi/index') ?>" method="POST" enctype="multipart/form-data">
                                  <div class="row mb-3">
                                      <input type="hidden" value="harian" name="pilihan">
                                      <input type="hidden" value="<?= set_value('pil') ?>1" name="pil">

                                      <label class="col-sm-4 col-form-label">Kelas</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="harian_kelas" aria-label="Default select example" name="id_kelas">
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
                                      <label class="col-sm-4 col-form-label">Tanggal</label>
                                      <div class="col-sm-8">
                                          <input type="date" id="harian_tanggal" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" id="tanggal">
                                      </div>
                                  </div>

                                  <div class="row mb-3">
                                      <label class="col-sm-4 col-form-label">
                                          <!-- <a href="<?= base_url('data/siswa/') ?>" class="btn btn-secondary"><i class="bi bi-chevron-double-left"></i> Kembali</a> -->
                                      </label>
                                      <div class="col-sm-8">
                                          <button type="submit" class="btn btn-primary">Kirim</button>
                                          <div id="harian" class="btn btn-warning"><i class="bi bi-printer"> Excel</i></div>
                                      </div>
                                  </div>

                              </form>



                          </div>

                      </div>
                  </div>
              </div>
              <div class="col-lg-4 ">
                  <div class="card">


                      <div class="card-body">
                          <h5 class="card-title">Laporan <span>| Bulan</span></h5>

                          <div class="activity">
                              <form action="<?= base_url('data/absensi/index') ?>" method="POST" enctype="multipart/form-data">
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
                                      <label class="col-sm-4 col-form-label">Bulan</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="bulan_bulan" aria-label="Default select example" name="bulan">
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
                                          <select class="form-select" id="bulan_tahun" aria-label="Default select example" name="tahun">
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
                                          <button type="submit" class="btn btn-primary">Kirim</button>
                                          <div id="bulan" class="btn btn-warning"><i class="bi bi-printer"> Excel</i></div>

                                      </div>
                                  </div>

                              </form>



                          </div>

                      </div>
                  </div>
              </div>
              <div class="col-lg-4 ">
                  <div class="card">

                      <div class="card-body">
                          <h5 class="card-title">Laporan <span>| Tahunan</span></h5>

                          <div class="activity">
                              <form action="<?= base_url('data/absensi/index') ?>" method="POST" enctype="multipart/form-data">
                                  <div class="row mb-3">
                                      <input type="hidden" value="tahun" name="pilihan">
                                      <input type="hidden" value="<?= set_value('pil') ?>1" name="pil">

                                      <label class="col-sm-4 col-form-label">Kelas</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="tahun_kelas" aria-label="Default select example" name="id_kelas">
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
                                      <label class="col-sm-4 col-form-label">Tahun</label>
                                      <div class="col-sm-8">
                                          <select class="form-select" id="tahun_tahun" aria-label="Default select example" name="tahun">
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
                                          <button type="submit" class="btn btn-primary">Kirim</button>
                                          <div id="tahun" class="btn btn-warning"><i class="bi bi-printer"> Excel</i></div>

                                      </div>
                                  </div>

                              </form>



                          </div>

                      </div>
                  </div>
              </div>
              <script type="text/javascript">
                  $(document).ready(function() {

                      $("#harian").on('click', function() {
                          //   var keyword = $(this).val();
                          var id_kelas = document.getElementById("harian_kelas").value;
                          var tanggal = document.getElementById("harian_tanggal").value;

                          var gab = id_kelas + "/" + tanggal;
                          //   alert(gab);
                          url = '<?= '/absensi/data/absensi/download_harian/' ?>' + gab;
                          window.open(location.origin + url, '_blank');
                      })
                      $("#bulan").on('click', function() {
                          //   var keyword = $(this).val();
                          //   alert("OK");
                          var bulan_kelas = document.getElementById("bulan_kelas").value;
                          var bulan_bulan = document.getElementById("bulan_bulan").value;
                          var bulan_tahun = document.getElementById("bulan_tahun").value;
                          var gab = bulan_kelas + "/" + bulan_bulan + "/" + bulan_tahun;


                          url = '<?= '/absensi/data/absensi/download_bulan/' ?>' + gab;
                          window.open(location.origin + url, '_blank');
                      })
                      $("#tahun").on('click', function() {
                          //   var keyword = $(this).val();
                          var tahun_kelas = document.getElementById("tahun_kelas").value;
                          var tahun_tahun = document.getElementById("tahun_tahun").value;
                          var gab = tahun_kelas + "/" + tahun_tahun;
                          url = '<?= '/absensi/data/absensi/download_tahun/' ?>' + gab;
                          window.open(location.origin + url, '_blank');
                      })

                  });
              </script>


              <div class="col-lg-12 ">
                  <?php if ($hasil[0] == 'index') { ?>
                      <div class="card p-3">


                          <table class="table ">
                              <thead>
                                  <tr>
                                      <th scope="col">#</th>
                                      <th scope="col">NIS</th>
                                      <th scope="col">Nama</th>
                                      <th scope="col">Kelas</th>
                                      <th scope="col">Absen</th>
                                      <th scope="col">Masuk pada</th>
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
                                          <td>
                                              <?= $us->status_absensi ?>
                                          </td>
                                          <td>
                                              <?= $us->masuk_absensi ?>
                                          </td>
                                      </tr>
                                  <?php endforeach; ?>

                              </tbody>
                          </table>
                      </div>
                  <?php } elseif ($hasil[0] == 'harian') { ?>
                      <div class="card p-3">
                          Kelas :
                          <?php
                            if ($id_kelas[0] == 123) {
                                echo "Semua Kelas";
                            } elseif ($id_kelas[0] == 111) {
                                echo "7";
                            } elseif ($id_kelas[0] == 222) {
                                echo "8";
                            } elseif ($id_kelas[0] == 333) {
                                echo "8";
                            } else {
                                $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas[0] ")->row();
                                echo $t_kelas->sub_kelas;
                            }
                            ?>
                          <br>
                          Tanggal : <?= longdate_indo($tanggal[0]) ?>
                          <table class="table ">
                              <thead>
                                  <tr>
                                      <th scope="col">#</th>
                                      <th scope="col">NIS</th>
                                      <th scope="col">Nama</th>
                                      <th scope="col">Kelas</th>
                                      <th scope="col">Absen</th>
                                      <th scope="col">Keterangan</th>
                                      <th scope="col">Masuk pada</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  <?php $no = 1; ?>
                                  <?php foreach ($siswa as $us) : ?>
                                      <tr>
                                          <td scope="row"><?= $no++ ?></td>
                                          <td><?= $us->nis ?></td>
                                          <td>
                                              
                                              <?= $us->nama ?>
                                          </td>
                                          <td>
                                              <?php
                                                $kle = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $us->id_kelas ")->row();
                                                ?>
                                              <?= $kle->sub_kelas ?>
                                          </td>
                                          <td>
                                              <?= $us->status_absensi ?>
                                          </td>
                                          <td>
                                              <?= $us->keterangan ?>
                                          </td>
                                          <td>
                                              <?= $us->masuk_absensi ?>
                                          </td>
                                      </tr>
                                  <?php endforeach; ?>
                              </tbody>
                          </table>
                      </div>

                  <?php } elseif ($hasil[0] == 'bulan') { ?>
                      <div class="card p-3">
                          Kelas :
                          <?php
                            if ($id_kelas[0] == 123) {
                                echo "Semua Kelas";
                            } elseif ($id_kelas[0] == 111) {
                                echo "7";
                            } elseif ($id_kelas[0] == 222) {
                                echo "8";
                            } elseif ($id_kelas[0] == 333) {
                                echo "9";
                            } else {
                                $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas[0] ")->row();
                                echo $t_kelas->sub_kelas;
                            }
                            ?>
                          <!-- <?= $id_kelas[0] ?> -->
                          <br>
                          Bulan :
                          <?php
                            if ($bulan_pilih[0] == "01") {
                                echo "Januari";
                            } elseif ($bulan_pilih[0] == "02") {
                                echo "Februari";
                            } elseif ($bulan_pilih[0] == "03") {
                                echo "Maret";
                            } elseif ($bulan_pilih[0] == "04") {
                                echo "April";
                            } elseif ($bulan_pilih[0] == "05") {
                                echo "Mei";
                            } elseif ($bulan_pilih[0] == "06") {
                                echo "Juni";
                            } elseif ($bulan_pilih[0] == "07") {
                                echo "Juli";
                            } elseif ($bulan_pilih[0] == "08") {
                                echo "Agustus";
                            } elseif ($bulan_pilih[0] == "09") {
                                echo "September";
                            } elseif ($bulan_pilih[0] == "10") {
                                echo "Oktober";
                            } elseif ($bulan_pilih[0] == "11") {
                                echo "November";
                            } elseif ($bulan_pilih[0] == "12") {
                                echo "Desember";
                            }
                            ?>
                          <?= $tahun_pilih[0] ?>
                          <div class="table-responsive">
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
                                          <!-- <th scope="col">Jumlah</th> -->
                                          <th scope="col">M</th>
                                          <th scope="col">T</th>
                                          <th scope="col">S</th>
                                          <th scope="col">I</th>
                                          <th scope="col">A</th>
                                      </tr>

                                      </tr>
                                  </thead>
                                  <tbody>
                                      <?php $no = 1; ?>
                                      <?php foreach ($siswa as $us) : ?>
                                          <tr>
                                              <th scope="row"><?= $no++ ?></th>
                                              <td><?= $us->nis ?></td>
                                              <td>
                                                  
                                                  <?= $us->nama ?>
                                              </td>
                                              <td>
                                                  <?php
                                                    $kle = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $us->id_kelas ")->row();
                                                    ?>
                                                  <?= $kle->sub_kelas ?>
                                              </td>
                                              <?php
                                                $tahun = $tahun_pilih[0]; //Mengambil tahun saat ini
                                                $bulan = $bulan_pilih[0]; //Mengambil bulan saat ini
                                                $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
                                                for ($i = 1; $i < $tanggal + 1; $i++) {
                                                    $cari_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis' AND DAY(tanggal) = '$i' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' ")->num_rows();
                                                    
                                                    if ($cari_absen > 0) {
                                                        $ket_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis' AND DAY(tanggal) = '$i' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' ")->row();
                                                        if ($ket_absen->keterangan == 'M') {
                                                            // echo "<td><i class='bi bi-check'></i></td> ";
                                                            echo "<td>M</td> ";
                                                        } elseif ($ket_absen->keterangan == 'T') {
                                                            echo "<td>T</td> ";
                                                        } elseif ($ket_absen->keterangan == 'S') {
                                                            echo "<td>S</td> ";
                                                        } elseif ($ket_absen->keterangan == 'I') {
                                                            echo "<td>I</td> ";
                                                        } elseif ($ket_absen->keterangan == 'A') {
                                                            echo "<td>A</td> ";
                                                        }
                                                    } else {

                                                        // $tanggal_hari_ini = date($tahun-$bulan-$i);
                                                        $tanggal_hari_ini = $tahun . "-" . $bulan . "-" . $i;
                                                        $hari = hari($tanggal_hari_ini);
                                                        // cari hari
                                                        $cari_hari = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'hari' AND status = 'aktif' AND hari = '$hari' ")->num_rows();

                                                        // cari tanggal libur
                                                        $cari_tanggal_libur = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal' AND DAY(tanggal_libur) = '$i' AND MONTH(tanggal_libur) = '$bulan' AND YEAR(tanggal_libur) = '$tahun' ")->num_rows();

                                                        // cari tanggal awal libur
                                                        $cari_tanggal_libur_lama = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal_lama' AND DAY(tanggal_awal_libur) <= '$i' AND DAY(tanggal_akhir_libur) >= '$i' AND MONTH(tanggal_awal_libur) = '$bulan' AND YEAR(tanggal_awal_libur) = '$tahun' ")->num_rows();
                                                        
                                                        if ($cari_hari > 0) {
                                                            echo "<td class='bg-danger'></td> ";
                                                            // echo "<td class='bg-warning'></td>";

                                                        } elseif ($cari_tanggal_libur > 0) {
                                                            echo "<td class='bg-danger'></td> ";

                                                        } elseif ($cari_tanggal_libur_lama > 0) {
                                                            echo "<td class='bg-danger'></td> ";

                                                        } else {
                                                        // echo "<td class='bg-primary'></td>";
                                                        echo "<td></td> ";
                                                        }
                                                    }
                                                }
                                                ?>

                                              <!-- <td>
                                                  <?php
                                                    $jumlah_absen = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun'")->row();
                                                    echo $jumlah_absen->jumlah;
                                                    ?>
                                              </td>  -->

                                              <td>
                                                  <?php
                                                    $jumlah_M = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->row();
                                                    echo $jumlah_M->jumlah;
                                                    ?>

                                              </td>
                                              <td>
                                                  <?php
                                                    $jumlah_T = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->row();
                                                    echo $jumlah_T->jumlah;
                                                    ?>
                                              </td>
                                              <td>
                                                  <?php
                                                    $jumlah_S = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->row();
                                                    echo $jumlah_S->jumlah;
                                                    ?>
                                              </td>
                                              <td>
                                                  <?php
                                                    $jumlah_I = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->row();
                                                    echo $jumlah_I->jumlah;
                                                    ?>
                                              </td>
                                              <td>
                                                  <?php
                                                    $jumlah_A = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$us->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->row();
                                                    echo $jumlah_A->jumlah;
                                                    ?>
                                              </td>
                                          </tr>
                                      <?php endforeach; ?>
                                  </tbody>
                              </table>
                              <!-- End Table with stripped rows -->
                          </div>
                      </div>
                  <?php } elseif ($hasil[0] == 'tahun') { ?>
                      <div class="card p-3">
                          Kelas :
                          <?php
                            if ($id_kelas[0] == 123) {
                                echo "Semua Kelas";
                            } elseif ($id_kelas[0] == 111) {
                                echo "7";
                            } elseif ($id_kelas[0] == 222) {
                                echo "8";
                            } elseif ($id_kelas[0] == 333) {
                                echo "8";
                            } else {
                                $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas[0] ")->row();
                                echo $t_kelas->sub_kelas;
                            }
                            ?>

                          <!-- <?= $id_kelas[0] ?> -->
                          <br>
                          Tahun :
                          <?= $tahun_pilih[0] ?>
                          <div class="table-responsive">
                              <table class="table ">
                                  <thead>
                                      <tr>
                                          <th scope="col" rowspan="2">#</th>
                                          <th scope="col" rowspan="2">NIS</th>
                                          <th scope="col" rowspan="2">Nama</th>
                                          <th scope="col" rowspan="2">Kelas</th>
                                          <?php
                                            $bln = 12;
                                            for ($i = 1; $i < $bln + 1; $i++) {
                                                if ($i == 1) {
                                                    echo "<th colspan='5' class='text-center'>Januari</th>";
                                                } elseif ($i == 2) {
                                                    echo "<th colspan='5' class='text-center'>Februari</th>";
                                                } elseif ($i == 3) {
                                                    echo "<th colspan='5' class='text-center'>Maret</th>";
                                                } elseif ($i == 4) {
                                                    echo "<td colspan='5' class='text-center'>April";
                                                } elseif ($i == 5) {
                                                    echo "<th colspan='5' class='text-center'>Mei</th>";
                                                } elseif ($i == 6) {
                                                    echo "<th colspan='5' class='text-center'>Juni</th>";
                                                } elseif ($i == 7) {
                                                    echo "<th colspan='5' class='text-center'>Juli</th>";
                                                } elseif ($i == 8) {
                                                    echo "<th colspan='5' class='text-center'>Agustus</th>";
                                                } elseif ($i == 9) {
                                                    echo "<th colspan='5' class='text-center'>September</th>";
                                                } elseif ($i == 10) {
                                                    echo "<th colspan='5' class='text-center'>Oktober</th>";
                                                } elseif ($i == 11) {
                                                    echo "<th colspan='5' class='text-center'>November</th>";
                                                } elseif ($i == 12) {
                                                    echo "<th colspan='5' class='text-center'>Desember</th>";
                                                }
                                            }
                                            ?>
                                          <!-- <th scope="col">Jumlah</th> -->
                                      </tr>
                                      <!-- Baris 2 -->
                                      <tr>
                                          <!-- <th scope="col"></th>
                                          <th scope="col"></th>
                                          <th scope="col"></th>
                                          <th scope="col"></th> -->
                                          <?php
                                            $bln = 12;
                                            for ($i = 1; $i < $bln + 1; $i++) {
                                                if ($i % 2 == 0) { //Kondisi
                                                    echo "<th class='bg-info'>M</th>";
                                                    echo "<th class='bg-info'>T</th>";
                                                    echo "<th class='bg-info'>S</th>";
                                                    echo "<th class='bg-info'>I</th>";
                                                    echo "<th class='bg-info'>A</th>";
                                                } else {
                                                    echo "<th class='bg-danger'>M</th>";
                                                    echo "<th class='bg-danger'>T</th>";
                                                    echo "<th class='bg-danger'>S</th>";
                                                    echo "<th class='bg-danger'>I</th>";
                                                    echo "<th class='bg-danger'>A</th>";
                                                }
                                            }
                                            ?>
                                          <!-- <th scope="col">Jumlah</th> -->
                                      </tr>
                                  </thead>
                                  <tbody>
                                      <?php $no = 1; ?>
                                      <?php foreach ($siswa as $us) : ?>
                                          <tr>
                                              <th scope="row"><?= $no++ ?></th>
                                              <td><?= $us->nis ?></td>
                                              <td>
                                                  
                                                  <?= $us->nama ?>
                                              </td>
                                              <td>
                                                  <?php
                                                    $kle = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $us->id_kelas ")->row();
                                                    ?>
                                                  <?= $kle->sub_kelas ?>
                                              </td>

                                              <?php
                                                $bln = 12; //Mengambil tahun saat ini
                                                for ($i = 1; $i < $bln + 1; $i++) {
                                                    $cari_M = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun_pilih[0]' AND keterangan = 'M' ")->num_rows();
                                                    $cari_T = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun_pilih[0]' AND keterangan = 'T' ")->num_rows();
                                                    $cari_S = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun_pilih[0]' AND keterangan = 'S' ")->num_rows();
                                                    $cari_I = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun_pilih[0]' AND keterangan = 'I' ")->num_rows();
                                                    $cari_A = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun_pilih[0]' AND keterangan = 'A' ")->num_rows();
                                                    // if ($cari_absen > 0) {
                                                    //     echo "<td class='text-center'>" . $cari_absen . "</i></td> ";
                                                    // } else {
                                                    //     echo "<td class='text-center'>-</td> ";
                                                    // }


                                                    if ($i % 2 == 0) { //Kondisi
                                                        echo "<td class='bg-info'>" . $cari_M . "</td>";
                                                        echo "<td class='bg-info'>" . $cari_T . "</td>";
                                                        echo "<td class='bg-info'>" . $cari_S . "</td>";
                                                        echo "<td class='bg-info'>" . $cari_I . "</td>";
                                                        echo "<td class='bg-info'>" . $cari_A . "</td>";
                                                    } else {
                                                        echo "<td class='bg-danger'>" . $cari_M . "</td>";
                                                        echo "<td class='bg-danger'>" . $cari_T . "</th>";
                                                        echo "<td class='bg-danger'>" . $cari_S . "</td>";
                                                        echo "<td class='bg-danger'>" . $cari_I . "</td>";
                                                        echo "<td class='bg-danger'>" . $cari_A . "</td>";
                                                    }
                                                }
                                                ?>
                                              <!-- <td>
                                                  <?php
                                                    $jumlah_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$us->nis'  AND YEAR(tanggal) = '$tahun_pilih[0]' ")->num_rows();
                                                    echo $jumlah_absen;
                                                    ?>
                                              </td> -->

                                          </tr>
                                      <?php endforeach; ?>

                                  </tbody>
                              </table>
                              <!-- End Table with stripped rows -->
                          </div>
                      </div>
                  <?php } ?>
              </div>
          </div>
      </section>

  </main><!-- End #main -->