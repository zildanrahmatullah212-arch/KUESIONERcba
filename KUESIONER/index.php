<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Kepuasan Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-rs { background: #008080; color: white; padding: 20px; text-align: center; border-radius: 0 0 20px 20px; }
        .card { border: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .table-rating th { font-size: 0.8rem; text-align: center; }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid p-0">
    <div class="header-rs mb-4">
        <h3>KUESIONER KEPUASAN</h3>
        <p>Layanan Rawat Inap</p>
    </div>
</div>

<div class="container mb-5">
    <form action="proses.php" method="POST">
        <div class="card p-3">
            <h5 class="border-bottom pb-2">Identitas Pasien</h5>
            <div class="mb-3">
                <label>Nama Inisial Pasien</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Kamar</label>
                <input type="text" name="kamar" class="form-control" placeholder="Contoh: 310" required>
            </div>
        </div>

        <div class="card p-3">
            <h5 class="bg-dark text-white p-2 rounded">PELAYANAN DOKTER</h5>
            <div class="table-responsive">
                <table class="table table-bordered mt-2 table-rating">
                    <thead class="table-secondary">
                        <tr>
                            <th>Pertanyaan</th>
                            <th>Sangat Puas</th>
                            <th>Puas</th>
                            <th>Tidak Puas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Keteraturan Visite Dokter</td>
                            <td><input type="radio" name="visite_reguler" value="Sangat Puas" required></td>
                            <td><input type="radio" name="visite_reguler" value="Puas"></td>
                            <td><input type="radio" name="visite_reguler" value="Tidak Puas"></td>
                        </tr>
                        <tr>
                            <td>Penjelasan dokter mengenai penyakit</td>
                            <td><input type="radio" name="penjelasan_dr" value="Sangat Puas" required></td>
                            <td><input type="radio" name="penjelasan_dr" value="Puas"></td>
                            <td><input type="radio" name="penjelasan_dr" value="Tidak Puas"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <label class="small text-muted">Jika Tidak Puas, berikan alasan:</label>
            <textarea name="alasan_dr" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100 btn-lg">Kirim Penilaian</button>
    </form>
</div>

</body>
</html>