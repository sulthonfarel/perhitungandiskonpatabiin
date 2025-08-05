<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container p-3">
        <div class="card">
            <div class="card-header p-2">
                <h2>Toko 88</h2>
                Jl. Raya No. 88, Jakarta
            </div>
            <div class="card-body p-2">
                <input type="text" name="np" placeholder="Nama pembeli" class="form-control  mb-2" required>
                <input type="text" name="nb" placeholder="Nama barang" class="form-control  mb-2" required>
                <input type="number" name="hb" placeholder="Harga" class="form-control  mb-2" min = "0" required>
                <input type="number" name="diskon" placeholder="Diskon" class="form-control  mb-2" max="100" min = "0" required>
            </div>
            <div class="card-footer p-2">
                <input type="submit" name="hitung" value="Proses" class="btn btn-primary">
            </div>
        </div>
    </div>
</body>
</html>