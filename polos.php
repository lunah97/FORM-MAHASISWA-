<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Mahasiswa</title>

    <!-- Bootstrap CSS dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4 class="mb-0">Form Penilaian Mahasiswa</h4>
        </div>

        <div class="card-body">

            <!-- FORM INPUT -->
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Kehadiran (10%)</label>
                    <input type="number" name="kehadiran" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Tugas (20%)</label>
                    <input type="number" name="tugas" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai UTS (30%)</label>
                    <input type="number" name="uts" class="form-control" min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai UAS (40%)</label>
                    <input type="number" name="uas" class="form-control" min="0" max="100" required>
                </div>

                <button type="submit" name="proses" class="btn btn-primary w-100">
                    Proses Nilai
                </button>
            </form>

            <!-- PROSES PHP -->
            <?php
            if (isset($_POST['proses'])) {

                // Ambil data dari form
                $nama = $_POST['nama'];
                $nim = $_POST['nim'];
                $kehadiran = $_POST['kehadiran'];
                $tugas = $_POST['tugas'];
                $uts = $_POST['uts'];
                $uas = $_POST['uas'];

                // Hitung nilai akhir
                $nilai_akhir =
                    ($kehadiran * 0.10) +
                    ($tugas * 0.20) +
                    ($uts * 0.30) +
                    ($uas * 0.40);

                // Validasi kelulusan
                if (
                    $nilai_akhir >= 60 &&
                    $kehadiran >= 70 &&
                    $tugas >= 40 &&
                    $uts >= 40 &&
                    $uas >= 40
                ) {
                    $status = "LULUS";
                    $warna = "success";
                } else {
                    $status = "TIDAK LULUS";
                    $warna = "danger";
                }

                // Tampilkan hasil
                echo "
                <div class='card mt-4 border-$warna'>
                    <div class='card-header bg-$warna text-white'>
                        Hasil Penilaian
                    </div>
                    <div class='card-body'>
                        <p>Nama: <strong>$nama</strong></p>
                        <p>NIM: <strong>$nim</strong></p>
                        <p>Nilai Akhir: <strong>" . number_format($nilai_akhir, 2) . "</strong></p>
                        <h5 class='text-$warna'>$status</h5>
                    </div>
                </div>
                ";
            }
            ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
