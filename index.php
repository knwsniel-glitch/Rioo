<!DOCTYPE html>
<html>
<head>
<title>Home</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">

<div class="text-center mb-4">
<h1>Welcome Rio</h1>
<p>Mini Sistem Informasi</p>
</div>

<div class="card shadow">
<div class="card-header bg-dark text-white text-center">
Menu Utama
</div>

<div class="card-body">

<table class="table table-bordered table-hover text-center">
<thead class="table-dark">
<tr>
<th>No</th>
<th>Menu</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<tr>
<td>1</td>
<td>Form Mahasiswa</td>
<td><a href="form.php" class="btn btn-primary">Masuk</a></td>
</tr>

<tr>
<td>2</td>
<td>Pagination Database</td>
<td><a href="pagination.php" class="btn btn-warning">Masuk</a></td>
</tr>

</tbody>
</table>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
