<!DOCTYPE html>
<html>
<head>
<title>Form Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center">
Form Mahasiswa
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>NIM</label>
<input type="text" name="nim" class="form-control" required>
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Prodi</label>
<select name="prodi" class="form-control" required>
<option>Teknik Informatika</option>
<option>Sistem Informasi</option>
<option>Manajemen</option>
</select>
</div>

<div class="text-center">
<button type="submit" class="btn btn-success">Submit</button>
<button type="reset" class="btn btn-danger">Reset</button>
</div>

</form>

</div>
</div>

</div>

</body>
</html>
