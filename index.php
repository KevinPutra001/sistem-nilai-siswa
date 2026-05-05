<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Proses tambah data
if (isset($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mata_pelajaran'];
    $nilai = $_POST['nilai'];
    
    $query = "INSERT INTO siswa (nis, nama, kelas, mata_pelajaran, nilai) 
              VALUES ('$nis', '$nama', '$kelas', '$mapel', '$nilai')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id=$id");
    header("Location: index.php");
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

// Proses update data
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mata_pelajaran'];
    $nilai = $_POST['nilai'];
    
    $query = "UPDATE siswa SET nis='$nis', nama='$nama', kelas='$kelas', 
              mata_pelajaran='$mapel', nilai='$nilai' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: index.php");
}

// Ambil semua data siswa
$data_siswa = mysqli_query($conn, "SELECT * FROM siswa ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Nilai Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">Sistem Pengelolaan Nilai Siswa</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5><?= isset($edit_data) ? 'Edit Data Siswa' : 'Tambah Data Siswa' ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php if(isset($edit_data)): ?>
                                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label>NIS</label>
                                <input type="text" name="nis" class="form-control" required 
                                       value="<?= isset($edit_data) ? $edit_data['nis'] : '' ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label>Nama Siswa</label>
                                <input type="text" name="nama" class="form-control" required
                                       value="<?= isset($edit_data) ? $edit_data['nama'] : '' ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label>Kelas</label>
                                <select name="kelas" class="form-control" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php
                                    $kelas_list = ['X', 'XI', 'XII'];
                                    foreach($kelas_list as $k):
                                    ?>
                                    <option value="<?= $k ?>" <?= (isset($edit_data) && $edit_data['kelas']==$k) ? 'selected' : '' ?>>
                                        Kelas <?= $k ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label>Mata Pelajaran</label>
                                <select name="mata_pelajaran" class="form-control" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <?php
                                    $mapel_list = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS'];
                                    foreach($mapel_list as $m):
                                    ?>
                                    <option value="<?= $m ?>" <?= (isset($edit_data) && $edit_data['mata_pelajaran']==$m) ? 'selected' : '' ?>>
                                        <?= $m ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label>Nilai</label>
                                <input type="number" step="0.01" name="nilai" class="form-control" required
                                       value="<?= isset($edit_data) ? $edit_data['nilai'] : '' ?>">
                            </div>
                            
                            <?php if(isset($edit_data)): ?>
                                <button type="submit" name="update" class="btn btn-warning">Update</button>
                                <a href="index.php" class="btn btn-secondary">Batal</a>
                            <?php else: ?>
                                <button type="submit" name="tambah" class="btn btn-success">Simpan</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>Data Nilai Siswa</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabelSiswa" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Nilai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; while($row = mysqli_fetch_assoc($data_siswa)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['nis'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= $row['kelas'] ?></td>
                                        <td><?= $row['mata_pelajaran'] ?></td>
                                        <td>
                                            <?php
                                            $nilai = $row['nilai'];
                                            if($nilai >= 85) $bg = 'success';
                                            elseif($nilai >= 70) $bg = 'info';
                                            elseif($nilai >= 60) $bg = 'warning';
                                            else $bg = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $bg ?>"><?= $nilai ?></span>
                                        </td>
                                        <td>
                                            <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Yakin hapus data?')">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tabelSiswa').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                }
            });
        });
    </script>
</body>
</html>