<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Data Buku - DataTables</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>

<div class="container mt-5">

<h3 class="text-center mb-4">Data Buku Fantasi</h3>

<div class="card shadow">
<div class="card-body">

<table id="tabelBuku" class="table table-bordered table-hover">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Tahun</th>
</tr>
</thead>

<tbody>

<tr>
<td>1</td>
<td>The Shadow of London</td>
<td>Arthur Blackwood</td>
<td>2015</td>
</tr>

<tr>
<td>2</td>
<td>Mystic Thames Chronicles</td>
<td>Eliza Ravenscroft</td>
<td>2018</td>
</tr>

<tr>
<td>3</td>
<td>London Arcane Society</td>
<td>Henry Nightingale</td>
<td>2020</td>
</tr>

<tr>
<td>4</td>
<td>The Wizard of Westminster</td>
<td>Charles Moonfall</td>
<td>2017</td>
</tr>

<tr>
<td>5</td>
<td>Secrets of Tower Bridge</td>
<td>Victoria Holloway</td>
<td>2019</td>
</tr>

<tr>
<td>6</td>
<td>The Enchanted Fog of London</td>
<td>Oliver Grimshaw</td>
<td>2016</td>
</tr>

<tr>
<td>7</td>
<td>Guardians of Buckingham Realm</td>
<td>Edward Silverthorn</td>
<td>2021</td>
</tr>

<tr>
<td>8</td>
<td>The Phantom of Hyde Park</td>
<td>Margaret Duskwood</td>
<td>2014</td>
</tr>

<tr>
<td>9</td>
<td>The Crystal Crown of London</td>
<td>Jonathan Stormrider</td>
<td>2022</td>
</tr>

<tr>
<td>10</td>
<td>The Underground Sorcerers</td>
<td>Isabella Nightbloom</td>
<td>2023</td>
</tr>

</tbody>

</table>

<a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

</div>
</div>

</div>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabelBuku').DataTable({
        pageLength: 3
    });
});
</script>

</body>
</html>
