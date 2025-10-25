  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <li class="nav-item">
              <a class="nav-link collapsed" href="<?= base_url('data/dashboard') ?>">
                  <i class="bi bi-grid"></i>
                  <span>Dashboard</span>
              </a>
          </li><!-- End Dashboard Nav -->

          <?php if ($this->session->userdata('hakakses') == 'petugas') { ?>
              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#absensi-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-ui-checks-grid"></i><span>Absensi</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="absensi-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/absensi') ?>">
                              <i class="bi bi-circle"></i><span>Data Absensi</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/absensi/ijin') ?>">
                              <i class="bi bi-circle"></i><span>Form Ijin</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/absensi/kunci') ?>">
                              <i class="bi bi-circle"></i><span>Kunci Absensi</span>
                          </a>
                      </li>
                  </ul>
              </li>
          <?php } elseif ($this->session->userdata('hakakses') == 'admin') { ?>
              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#absensi-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-ui-checks-grid"></i><span>Absensi</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="absensi-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/absensi') ?>">
                              <i class="bi bi-circle"></i><span>Data Absensi</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/absensi/ijin') ?>">
                              <i class="bi bi-circle"></i><span>Form Ijin</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/absensi/kunci') ?>">
                              <i class="bi bi-circle"></i><span>Kunci Absensi</span>
                          </a>
                      </li>
                  </ul>
              </li>


              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#siswa-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-file-person"></i><span>Siswa</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="siswa-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/siswa') ?>">
                              <i class="bi bi-circle"></i><span>Data Siswa</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/siswa/excel') ?>">
                              <i class="bi bi-circle"></i><span>Import / Export</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/siswa/hapus_siswa') ?>">
                              <i class="bi bi-circle"></i><span>Hapus Siswa</span>
                          </a>
                      </li>

                  </ul>
              </li><!-- End Icons Nav -->

              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#waktu-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-clock-history"></i><span>Waktu</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="waktu-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/waktu') ?>">
                              <i class="bi bi-circle"></i><span>Waktu</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/waktu/hari_libur') ?>">
                              <i class="bi bi-circle"></i><span>Hari Libur</span>
                          </a>
                      </li>

                  </ul>
              </li><!-- End Icons Nav -->

              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#kelas-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-diagram-3"></i><span>Kelas</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="kelas-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/kelas') ?>">
                              <i class="bi bi-circle"></i><span>Kelas</span>
                          </a>
                      </li>

                  </ul>
              </li><!-- End Icons Nav -->
              <li class="nav-item">
                  <a class="nav-link collapsed" data-bs-target="#user-nav" data-bs-toggle="collapse" href="#">
                      <i class="bi bi-people"></i><span>User</span><i class="bi bi-chevron-down ms-auto"></i>
                  </a>
                  <ul id="user-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                      <li>
                          <a href="<?= base_url('data/user') ?>">
                              <i class="bi bi-circle"></i><span>User</span>
                          </a>
                      </li>
                      <li>
                          <a href="<?= base_url('data/user/excel') ?>">
                              <i class="bi bi-circle"></i><span>Import / Export</span>
                          </a>
                      </li>
                      <!-- <li>
                      <a href="icons-boxicons.html">
                          <i class="bi bi-circle"></i><span>Output</span>
                      </a>
                  </li> -->
                  </ul>
              </li><!-- End Icons Nav -->
          <?php } ?>


          <li class="nav-heading">Pages</li>

          <!-- <li class="nav-item">
              <a class="nav-link collapsed" href="pages-register.html">
                  <i class="bi bi-card-list"></i>
                  <span>Register</span>
              </a>
          </li> -->

          <li class="nav-item bottom">
              <a class="nav-link collapsed" href="<?= base_url('auth/logout') ?>">
                  <i class="bi bi-box-arrow-left"></i>
                  <span>Logout</span>
              </a>
          </li><!-- End Login Page Nav -->

      </ul>

  </aside><!-- End Sidebar-->