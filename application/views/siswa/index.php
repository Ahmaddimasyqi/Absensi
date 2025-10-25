  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman siswa</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">siswa</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->
      <small><?= $this->session->flashdata('pesan'); ?></small>

      <a href="<?= base_url('data/siswa/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah siswa</a>
      <section class="section">
          <br>
          <div class="row">

              <div class="col-lg-12 bg-white p-3">
                  <table class="table datatable">
                      <thead>
                          <tr>
                              <th scope="col">#</th>
                              <th scope="col">NIS</th>
                              <th scope="col">Nama</th>
                              <th scope="col">Kelas</th>

                              <th scope="col">Aksi</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php $no = 1; ?>
                          <?php foreach ($siswa as $us) : ?>
                              <tr>
                                  <th scope="row"><?= $no++ ?></th>
                                  <td><?= $us->nis ?></td>
                                  <td><?= $us->nama ?></td>
                                  <td>
                                      <?php
                                        $kle = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $us->id_kelas ")->row();

                                        ?>
                                      <?= $kle->sub_kelas ?>

                                  </td>
                                  <td>
                                      <a href="<?= base_url('data/siswa/lihat/') . $us->id_siswa ?>" class="btn btn-primary"><i class="bi bi-eye"></i> Lihat</a>
                                      <a href="<?= base_url('data/siswa/edit/') . $us->id_siswa ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                                      <a href="<?= base_url('data/siswa/hapus/') . $us->id_siswa ?>" class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</a>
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