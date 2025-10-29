<?php
session_start();
require 'configs/connect.php';

// ambil data jumlah user di database
$count_user = $conn->query("SELECT COUNT(*) AS total_users FROM users")->fetch_assoc()['total_users'];
$count_reports = $conn->query("SELECT COUNT(*) AS total_reports FROM reports")->fetch_assoc()['total_reports'];
$count_reports_sent = $conn->query("SELECT COUNT(*) AS total_reports_sent FROM reports WHERE status IN ('sent', 'prosess')")->fetch_assoc()['total_reports_sent'];
$count_reports_done = $conn->query("SELECT COUNT(*) AS total_reports_done FROM reports WHERE status IN ('responded')")->fetch_assoc()['total_reports_done'];

$isLogged = isset($_SESSION['login']);
$user_id = $isLogged ? $_SESSION['user_id'] : null;
$nama_user = $isLogged ? $_SESSION['username'] : " ";

if (isset($_POST['submit'])) {
    $nama  = mysqli_real_escape_string($conn, htmlspecialchars($_POST['nama'] ?: $nama_user));
    $judul = mysqli_real_escape_string($conn, htmlspecialchars($_POST['judul']));
    $isi   = mysqli_real_escape_string($conn, htmlspecialchars($_POST['isi']));

    $foto = $_FILES['foto']['name'];
    $temp = $_FILES['foto']['tmp_name'];

    if (empty($foto)) {
        echo "<script>alert('Foto harus diisi!');document.location.href='index.php';</script>";
        exit;
    }

    $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed)) {
        echo "<script>alert('Yang Anda upload bukan gambar!');document.location.href='index.php';</script>";
        exit;
    }

    $uniq_foto = uniqid() . '_' . $foto;
    move_uploaded_file($temp, 'uploads/' . $uniq_foto);

    $user_id_sql = is_null($user_id) ? "NULL" : "'" . mysqli_real_escape_string($conn, $user_id) . "'";
    $query = "INSERT INTO reports VALUES (NULL, $user_id_sql, '$nama', '$judul', '$uniq_foto', '$isi', 'sent')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>alert('Data berhasil ditambahkan!');document.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Data gagal ditambahkan!');</script>";
        echo mysqli_error($conn);
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar-landing.php'; ?>

<div class="content-wrapper container">
    <div class="page-heading">
        <h3>Dashboard Pengaduan</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <!-- KIRI: Statistik & Form -->
            <div class="col-12 col-lg-9">
                <div class="row">
                    <!-- Kartu Statistik -->
                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex align-items-center">
                                <div class="stats-icon purple me-3"><i class="iconly-boldShow"></i></div>
                                <div>
                                    <h6 class="text-muted font-semibold">Jumlah User</h6>
                                    <h6 class="font-extrabold mb-0"><?= $count_user; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex align-items-center">
                                <div class="stats-icon blue me-3"><i class="iconly-boldProfile"></i></div>
                                <div>
                                    <h6 class="text-muted font-semibold">Semua Laporan</h6>
                                    <h6 class="font-extrabold mb-0"><?= $count_reports; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex align-items-center">
                                <div class="stats-icon green me-3"><i class="iconly-boldAdd-User"></i></div>
                                <div>
                                    <h6 class="text-muted font-semibold">Laporan Diproses</h6>
                                    <h6 class="font-extrabold mb-0"><?= $count_reports_sent; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5 d-flex align-items-center">
                                <div class="stats-icon red me-3"><i class="iconly-boldBookmark"></i></div>
                                <div>
                                    <h6 class="text-muted font-semibold">Laporan Selesai</h6>
                                    <h6 class="font-extrabold mb-0"><?= $count_reports_done; ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pengaduan -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Form Pengaduan</h4>
                    </div>
                    <div class="card-body">
                        <form class="form form-vertical" action="" method="post" enctype="multipart/form-data">
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="nama">Nama</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" id="nama" name="nama"
                                                class="form-control"
                                                placeholder="Nama"
                                                value="<?= htmlspecialchars($nama_user); ?>"
                                                <?= $isLogged ? 'readonly' : ''; ?>>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="foto">Foto</label>
                                        <input class="form-control" type="file" id="foto" name="foto" required>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="judul">Judul</label>
                                        <input type="text" id="judul" name="judul" class="form-control" placeholder="Judul" required>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="isi">Isi Pengaduan</label>
                                        <textarea class="form-control" id="isi" name="isi" rows="3" required></textarea>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-2" name="submit">Submit</button>
                                        <button type="reset" class="btn btn-light-secondary">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- KANAN: Profil & Chart -->
            <div class="col-12 col-lg-3">
                <div class="card mb-3">
                    <div class="card-body py-4 px-5 d-flex align-items-center">
                        <div class="avatar avatar-xl">
                            <img src="./assets/compiled/jpg/1.jpg" alt="Face 1">
                        </div>
                        <div class="ms-3 name">
                            <h5 class="font-bold">John Duck</h5>
                            <h6 class="text-muted mb-0">@johnducky</h6>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Visitors Profile</h4>
                    </div>
                    <div class="card-body">
                        <div id="chart-visitors-profile"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
