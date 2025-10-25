  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Halaman Hari Libur</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Pages</li>
          <li class="breadcrumb-item active">Hari Libur</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- <a href="<?= base_url('data/waktu/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Waktu</a> -->
    <section class="section">
      <br>
      <div class="row">
        <div class="col-lg-2">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Hari Libur </h5>
              <?php
              // $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
              $hari = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'hari' ORDER BY id_hari_libur ASC")->result();
              ?>
              <ul class="list-group">
                <?php foreach ($hari as $har) : ?>
                  <li class="list-group-item">
                    <input class="form-check-input me-1" id="cek<?= $har->hari ?>" type="checkbox" data-id="<?= $har->id_hari_libur ?>" value="<?= $har->hari ?>" aria-label="..." <?php if ($har->status == 'aktif') { ?> checked="checked" <?php } else { ?> <?php } ?>>
                    <?= $har->hari ?>
                  </li>
                  <script>
                    $("#cek<?= $har->hari  ?>").change(function() {
                      var cek = $(this).val();
                      const id = $(this).data('id');

                      // alert(cek);
                      $.ajax({
                        url: "<?= base_url('data/waktu/cek_hari'); ?>",
                        type: 'POST',
                        data: {
                          // id_barang_transaksi: id_barang_transaksi,
                          cek: cek,
                          id: id
                        },
                        dataType: 'json',
                        success: function(data) {
                          alert(data);
                          location.reload();
                        },
                        error: function() {
                          alert('cek salah');
                        }
                      })
                    });
                  </script>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>




        <div class="col-lg-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tanggal Libur

                <br>
                <br>
                <button type="button" class="btn btn-primary modaltambahtanggal_libur" data-bs-toggle="modal" data-bs-target="#tanggal_libur">
                  <span class="badge bg-white text-primary">+</span>
                  Tambah
                </button></h5>

              <div class="modal fade" id="tanggal_libur" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Form Tambah Tanggal Libur</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="formtanggallibur" action="<?= base_url('data/waktu/hari_libur_tanggal_aksi') ?>" method="POST" enctype="multipart/form-data">
                      <div class="modal-body">
                        <div class="row mb-3">
                          <label class="col-sm-4 col-form-label">
                            Tanggal
                          </label>
                          <div class="col-sm-8">
                            <input type="date" id="tanggal" name="tanggal_libur" class="form-control" required>
                            <input type="hidden" id="keterangan" name="keterangan" class="form-control" value="tanggal">
                            <input type="hidden" id="id" name="id_hari_libur" class="form-control">
                          </div>
                        </div>

                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>


              <?php
              $no_tanggal = 1;
              $tanggal_libur = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal' ORDER BY id_hari_libur DESC")->result();
              ?>
              <ul class="list-group">
                <?php foreach ($tanggal_libur as $har) : ?>
                  <li class="list-group-item">
                    <!-- <?= $no_tanggal++ ?> -->
                    <?= date_indo($har->tanggal_libur) ?> |
                    <button href="<?= base_url('data/waktu/tanggal_libur_edit/') . $har->id_hari_libur ?>" class="btn badge bg-warning tampilModalUbah" data-bs-toggle="modal" data-bs-target="#tanggal_libur" data-id="<?= $har->id_hari_libur ?>">Edit</button>
                    <a href="http://"><span class="badge bg-danger">Hapus</span></a>

                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tanggal Libur Selang

                <br>
                <br>
                <button type="button" class="btn btn-primary modaltambahtanggal_libur_lama" data-bs-toggle="modal" data-bs-target="#tanggallama">
                  <span class="badge bg-white text-primary">+</span>
                  Tambah
                </button></h5>

              <div class="modal fade" id="tanggallama" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title t_lama">Form Tambah Tanggal Libur</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form id="formtanggallama" action="<?= base_url('data/waktu/hari_libur_tanggal_lama_aksi') ?>" method="POST" enctype="multipart/form-data">
                      <input type="hidden" id="keterangan" name="keterangan" class="form-control" value="tanggal_lama">
                      <input type="hidden" id="id_lama" name="id_hari_libur" class="form-control">
                      <div class="modal-body">
                        <div class="row mb-3">
                          <label class="col-sm-4 col-form-label">
                            Tanggal Mulai
                          </label>
                          <div class="col-sm-8">
                            <input type="date" id="tanggalawallibur" name="tanggal_awal_libur" class="form-control" required>
                          </div>
                        </div>
                        <div class="row mb-3">
                          <label class="col-sm-4 col-form-label">
                            Tanggal Selesai
                          </label>
                          <div class="col-sm-8">
                            <input type="date" id="tanggalakhirlibur" name="tanggal_akhir_libur" class="form-control" required>

                          </div>
                        </div>
                      </div>


                      <div class="modal-footer mt_lama">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

              </h5>
              <?php
              // $no_lama = 1;
              $tanggal_lama = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal_lama' ORDER BY id_hari_libur DESC")->result();

              ?>
              <ul class="list-group">
                <?php foreach ($tanggal_lama as $har) : ?>
                  <li class="list-group-item">
                     <?= date_indo($har->tanggal_awal_libur) ?> sampai <?= date_indo($har->tanggal_akhir_libur) ?> |

                    <button class="btn badge bg-warning tampilModalUbahlama" data-bs-toggle="modal" data-bs-target="#tanggallama" data-id="<?= $har->id_hari_libur ?>">Edit</button>
                    <a href="http://"><span class="badge bg-danger">Hapus</span></a>
                    <!-- <?= $har ?> -->
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>


      </div>
    </section>

  </main><!-- End #main -->