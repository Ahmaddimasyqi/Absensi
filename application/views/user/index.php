  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman user</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">User</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->
      <small><?= $this->session->flashdata('pesan'); ?></small>

      <a href="<?= base_url('data/user/tambah/') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah User</a>
      <section class="section">
          <br>
          <div class="row">

              <div class="col-lg-12 bg-white p-3">
                  <table class="table datatable">
                      <thead>
                          <tr>
                              <th scope="col">#</th>
                              <th scope="col">Name</th>
                              <th scope="col">Usename</th>
                              <th scope="col">Jabatan</th>
                              <th scope="col">Hakakses</th>
                              <th scope="col">Status</th>
                              <th scope="col">Aksi</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php $no = 1; ?>
                          <?php foreach ($user as $us) : ?>
                              <tr>
                                  <th scope="row"><?= $no++ ?></th>
                                  <td><?= $us->nama ?></td>
                                  <td><?= $us->username ?></td>
                                  <td><?= $us->jabatan ?></td>
                                  <td><?= $us->hakakses ?></td>
                                  <td><?= $us->status ?></td>
                                  <td>
                                      <a href="<?= base_url('data/user/lihat/') . $us->id_user ?>" class="btn btn-primary"><i class="bi bi-eye"></i> Lihat</a>
                                      <a href="<?= base_url('data/user/edit/') . $us->id_user ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                                      <a href="<?= base_url('data/user/hapus/') . $us->id_user ?>" class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</a>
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