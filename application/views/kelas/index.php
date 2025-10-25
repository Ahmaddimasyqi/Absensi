  <main id="main" class="main">

      <div class="pagetitle">
          <h1>Halaman Kelas</h1>
          <nav>
              <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item">Pages</li>
                  <li class="breadcrumb-item active">Kelas</li>
              </ol>
          </nav>
      </div><!-- End Page Title -->

      <a href="<?= base_url('data/kelas/tambah/')?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Kelas</a>
      <section class="section">
          <br>
          <div class="row">

              <div class="col-lg-12 bg-white p-3">
                  <table class="table datatable">
                      <thead>
                          <tr>
                              <th scope="col">#</th>
                              <th scope="col">Kode Kelas</th>
                              <th scope="col">Kelas</th>
                              <th scope="col">Sub Kelas</th>                     
                              <th scope="col">Aksi</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php $no = 1; ?>
                          <?php foreach ($kelas as $us) : ?>
                              <tr>
                                  <th scope="row"><?= $no++ ?></th>
                                  <td><?= $us->id_kelas ?></td>
                                  <td><?= $us->kelas ?></td>
                                  <td><?= $us->sub_kelas ?></td>
                              
                                  <td>
                                      <!-- <a href="<?= base_url('data/kelas/lihat/') . $us->id_kelas ?>" class="btn btn-primary"><i class="bi bi-eye"></i> Lihat</a> -->
                                      <a href="<?= base_url('data/kelas/edit/') . $us->id_kelas ?>" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                                      <!-- <a href="<?= base_url('data/kelas/hapus/') . $us->id_kelas ?>" class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</a> -->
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