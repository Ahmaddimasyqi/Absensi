<html>

<head>
    <title>Absensi</title>

    <script type="text/javascript">
        function FocusOnInput() {
            document.getElementById("PasswordInput").focus();
        }
    </script>

    <!-- Favicons -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= base_url('assets/assets/') ?>img/LOGO-SMP-1-HEBAT-BERKARAKTER.png" rel="icon">
    <link href="<?= base_url('assets/assets/') ?>img/apple-touch-icon.png" rel="apple-touch-icon">

    <script src="<?= base_url('assets/absen/') ?>js/jquery.js"></script>
    <!-- <link rel="stylesheet" href="<?= base_url('assets/absen/') ?>css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->
    <link href="<?= base_url('assets/absen/') ?>css/bootstrap.min.css" rel="stylesheet">
    <style type="text/css" media="screen">
        body,
        html {
            height: 100%;
            padding: 0px;
            margin: 0px;
        }

        #outer {
            width: 100%;
            height: 100%;
            overflow: visible;
            padding: 0px;
            margin: 0px;
        }

        #middle {
            vertical-align: middle
        }

        #nama {
            color: yellowgreen;
        }

        #cobalagi {
            color: red;
        }

        #centered {
            width: 280px;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }


        #hero123 {
            width: 100%;
            height: 100vh;
            background: url("<?= base_url('assets/absen/') ?>img/smp-1-kudus.jpg") top center;
            background-size: cover;
            position: relative;
        }

        #hero123:before {
            content: "";
            background: rgba(0, 0, 0, 0.6);
            position: absolute;
            bottom: 0;
            top: 0;
            left: 0;
            right: 0;
        }

        #hero123 .hero-container {
            position: absolute;
            bottom: 0;
            top: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            padding: 0 15px;
        }

        #hero123 h3 {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 26px;
            padding: 10px 30px;
            margin-bottom: 30px;
            border-radius: 50px;
        }

        #hero123 h1 {
            margin: 0 0 10px 0;
            font-size: 48px;
            font-weight: 700;
            line-height: 56px;
            text-transform: uppercase;
            color: #fff;
        }

        #hero123 h2 {
            color: #eee;
            margin-bottom: 40px;
            font-size: 24px;
        }

        #hero123 .btn-get-started {
            font-family: "Poppins", sans-serif;
            text-transform: uppercase;
            font-weight: 400;
            font-size: 13px;
            letter-spacing: 1px;
            display: inline-block;
            padding: 8px 30px 9px 30px;
            border-radius: 50px;
            transition: 0.5s;
            border: 2px solid #fff;
            color: #fff;
        }

        #hero123 .btn-get-started:hover {
            background: #e43c5c;
            border: 2px solid #e43c5c;
        }

        @media (min-width: 1024px) {
            #hero123 {
                background-attachment: fixed;
            }
        }

        @media (max-width: 768px) {
            #hero123 h3 {
                font-size: 22px;
            }

            #hero123 h1 {
                font-size: 28px;
                line-height: 36px;
            }

            #hero123 h2 {
                font-size: 18px;
                line-height: 24px;
                margin-bottom: 30px;
            }
        }

        @media (max-height: 500px) {
            #hero123 {
                height: 150vh;
            }
        }
    </style>


</head>

<body onload="FocusOnInput()">

    <section id="hero123">
        <div class="hero-container">
            <a href="<?= base_url('auth/login') ?>">
                <img src="<?= base_url('assets/assets/') ?>img/LOGO-SMP-1-HEBAT-BERKARAKTER-PUTIH.png" alt="" width="200px" srcset="">
            </a>
            <h3>Selamat Datang di <strong>SMP 1 Kudus</strong></h3>
            <h1 style="font-size: 120px; font-family: arial;" id="jam"></h1>
            <script type="text/javascript">
                window.onload = function() {
                    jam();
                }

                function jam() {
                    var e = document.getElementById('jam'),
                        d = new Date(),
                        h, m, s;
                    h = d.getHours();
                    m = set(d.getMinutes());
                    s = set(d.getSeconds());
                    e.innerHTML = h + ':' + m + ':' + s;
                    setTimeout('jam()', 1000);
                }

                function set(e) {
                    e = e < 10 ? '0' + e : e;
                    return e;
                }
            </script>

            <?php
            // echo $tanggal_hari_ini = date('Y-m-d H:i:s');
            // echo gmdate("Y-m-d H:i:s.u", time() + 60 * 60 * 7);
            // echo $tanggal_hari_ini = date('Y-m-d');

            // hari libur

            $tanggal_hari_ini = date('Y-m-d');
            $hari = hari($tanggal_hari_ini);

            // cari hari
            $cari_hari = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'hari' AND status = 'aktif' AND hari = '$hari' ")->num_rows();
            // echo "<br>";
            // cari tanggal libur
            $cari_tanggal_libur = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal' AND tanggal_libur = '$tanggal_hari_ini' ")->num_rows();
            // echo "<br>";

            // cari tanggal awal libur
            $cari_tanggal_libur_lama = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal_lama' AND tanggal_awal_libur <= '$tanggal_hari_ini' AND tanggal_akhir_libur >= '$tanggal_hari_ini' ")->num_rows();
            echo "<br>";

            // cari tanggal akhir libur
            // echo $cari_tanggal_awal_libur = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal_lama' AND tanggal_akhir_libur >= '$tanggal_hari_ini' ")->num_rows();
            // echo "<br>";


            ?>

            <?php
            if ($cari_hari > 0) { ?>
                <h1>
                    Hari ini libur
                </h1>
            <?php } elseif ($cari_tanggal_libur > 0) { ?>
                <h1>
                    Hari ini libur
                </h1>

            <?php } elseif ($cari_tanggal_libur_lama > 0) { ?>
                <h1>
                    Hari ini libur
                </h1>
            <?php } else { ?>
                <h1 id="hasil_cari">
                    <?php
                    echo $siswa[0];
                    foreach ($ada as $ad) : ?>
                        <?= $ad ?>
                    <?php endforeach; ?>
                </h1>
                <h2>
                    Silahkan melakukan absensi dengan mengisi NIS di form bawah ini.
                    <div id="centered">
                        <!-- <form action="<?= base_url('t/index') ?>" method="post"> -->
                        <div class="form-group mt-3">
                            <input id="PasswordInput" type="text" class="form-control" style="width: 300px;" name="nis" placeholder="NIS" required="" autofocus / required>
                        </div>
                        <!-- </form> -->
                    </div>

                    <!-- <div id="hasil_cari">
                </div> -->
                    <div id="tunggu">
                    </div>
                    <!-- <div id="hasil_cari">
                </div> -->
                </h2>

            <?php }
            ?>


            <audio id="terima_kasih">
                <!-- <source src="horse.ogg" type="audio/ogg"> -->
                <source src="<?= base_url('assets/voice/') ?>terima_kasih.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
            <audio id="coba_lagi">
                <!-- <source src="horse.ogg" type="audio/ogg"> -->
                <source src="<?= base_url('assets/voice/') ?>coba_lagi.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
            <audio id="data_tidak_terdaftar">
                <!-- <source src="horse.ogg" type="audio/ogg"> -->
                <source src="<?= base_url('assets/voice/') ?>data_tidak_terdaftar.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>


    </section><!-- End Hero -->
    <script type="text/javascript">
        $(document).ready(function() {

            $("#PasswordInput").change(function() {
                var keyword = $(this).val();

                //   var pembeli = document.getElementById("id_pembeli").value;
                // $("#hasil_cari").html(keyword);
                $.ajax({
                    type: "POST",
                    url: "<?= site_url('t/cari'); ?>",
                    data: {
                        keyword: keyword,
                        //   pembeli: pembeli
                    },
                    // async: true,
                    dataType: 'json',
                    beforeSend: function() {
                        $("#hasil_cari").hide();
                        $("#tunggu").html('<div class="spinner-border" role="status"> <span class = "visually-hidden" >  </span> </div>');
                    },
                    success: function(html) {
                        $("#tunggu").html('');
                        $("#hasil_cari").show();
                        $("#hasil_cari").html(html[1]);
                        $("#PasswordInput").val("");
                        // alert(html[0]);
                        if (html[0] == 'terima_kasih') {
                            document.getElementById("terima_kasih").play();
                        } else if (html[0] == 'coba_lagi') {
                            document.getElementById("coba_lagi").play();

                        } else if (html[0] == 'data_tidak_terdaftar') {
                            document.getElementById("data_tidak_terdaftar").play();

                        } else {

                        }
                    }
                });
                return false;
            });
            setInterval("location.reload(true)", 180000);

        });
    </script>

</body>

</html>