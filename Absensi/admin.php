<?php
session_start();

// Proteksi halaman: hanya admin yang boleh masuk
if (!isset($_SESSION['log']) || $_SESSION['log'] !== 'true') {
    header('Location: login.php');
    exit;
}

require 'function.php';

// Proses Hapus
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $hapusdata = mysqli_query($conn, "DELETE FROM kehadiran WHERE id='$id'");
    if ($hapusdata) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Gagal menghapus data.";
    }
}

// Proses Edit
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $Nama = $_POST['Nama'];
    $Kepentingan = $_POST['Kepentingan'];
    $No_Telp = $_POST['No_Telp'];
    $TGL_Pencatatan = $_POST['TGL_Pencatatan'];

    $updatedata = mysqli_query($conn, "UPDATE kehadiran SET Nama='$Nama', Kepentingan='$Kepentingan', No_Telp='$No_Telp', TGL_Pencatatan='$TGL_Pencatatan' WHERE id='$id'");
    if ($updatedata) {
        header("Location: admin.php");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Simple Datatables -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />

    <!-- Custom Styles -->
    <link href="css/styles.css" rel="stylesheet" />

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand -->
        <a class="navbar-brand ps-3" href="index.html">Kelompok 3 PWEB</a>

        <!-- Sidebar Toggle -->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Navbar -->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                   <i class="fas fa-user fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Admin Tools</div>
                        <a class="nav-link" href="admin.php">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </div>
                            Index Admin
                        </a>

                        <div class="sb-sidenav-menu-heading">User Utility</div>
                        <a class="nav-link active" href="index.php">
                            <div class="sb-nav-link-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            Pencatatan Tamu
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as: Admin</div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Buku Tamu</h1>

                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Tambah Buku Tamu
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Kepentingan</th>
                                            <th>No_Telpon</th>
                                            <th>Tanggal Pencatatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ambildata = mysqli_query($conn, "SELECT * FROM kehadiran ORDER BY id DESC");
                                        while ($data = mysqli_fetch_array($ambildata)) {
                                            $id = $data['id'];
                                            $Nama = htmlspecialchars($data['Nama']);
                                            $Kepentingan = htmlspecialchars($data['Kepentingan']);
                                            $NO_telp = htmlspecialchars($data['No_Telp']);
                                            $Tanggal = htmlspecialchars($data['TGL_Pencatatan']);
                                        ?>
                                        <tr>
                                            <td><?= $Nama; ?></td>
                                            <td><?= $Kepentingan; ?></td>
                                            <td><?= $NO_telp; ?></td>
                                            <td><?= $Tanggal; ?></td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $id; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <form method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                    <input type="hidden" name="id" value="<?= $id; ?>">
                                                    <button type="submit" name="hapus" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal<?= $id; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $id; ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel<?= $id; ?>">Edit Tamu</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form method="post">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?= $id; ?>">
                                                            <input type="text" name="Nama" value="<?= $Nama; ?>" class="form-control mb-2" required>
                                                            <input type="number" name="No_Telp" value="<?= $NO_telp; ?>" class="form-control mb-2" required>
                                                            <input type="text" name="Kepentingan" value="<?= $Kepentingan; ?>" class="form-control mb-2" required>
                                                            <input type="date" name="TGL_Pencatatan" value="<?= $Tanggal; ?>" class="form-control mb-2" required>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success" name="update">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <!-- Simple Datatables -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>

    <!-- Custom Scripts -->
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <!-- Modal Tambah -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Tambah Buku Tamu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="function.php">
                    <div class="modal-body">
                        <input type="text" name="Nama" placeholder="Nama Tamu" class="form-control mb-2" required>
                        <input type="number" name="No_Telp" placeholder="No Telepon" class="form-control mb-2" required>
                        <input type="text" name="Kepentingan" placeholder="Kepentingan" class="form-control mb-2" required>
                        <input type="date" name="TGL_Pencatatan" placeholder="Tanggal Pencatatan" class="form-control mb-2" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>