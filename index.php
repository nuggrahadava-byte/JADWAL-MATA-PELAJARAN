
<?php
$conn = new mysqli("localhost","root","","jadwal_sekolah");

if ($conn->connect_error) {
    die("Koneksi database gagal!");
}

if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $hari = $_POST['hari'];
    $mapel = $_POST['mapel'];
    $guru = $_POST['guru'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $kelas = $_POST['kelas'];

    if ($selesai <= $mulai) {
        die("Jam selesai harus setelah jam mulai!");
    }

    if ($id) {
        $stmt = $conn->prepare("UPDATE jadwal SET hari=?, mapel=?, guru=?, jam_mulai=?, jam_selesai=?, kelas=? WHERE id=?");
        $stmt->bind_param("ssssssi",$hari,$mapel,$guru,$mulai,$selesai,$kelas,$id);
    } else {
        $stmt = $conn->prepare("INSERT INTO jadwal (hari,mapel,guru,jam_mulai,jam_selesai,kelas) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss",$hari,$mapel,$guru,$mulai,$selesai,$kelas);
    }

    $stmt->execute();
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $conn->query("DELETE FROM jadwal WHERE id=$id");
    header("Location: index.php");
    exit;
}

$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $edit = $conn->query("SELECT * FROM jadwal WHERE id=$id")->fetch_assoc();
}

$hari = $_GET['hari'] ?? 'Senin';

$stmt = $conn->prepare("SELECT * FROM jadwal WHERE hari=? ORDER BY jam_mulai");
$stmt->bind_param("s",$hari);
$stmt->execute();
$data = $stmt->get_result();

$daftarHari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Jadwal Mata Pelajaran</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>📚 Jadwal Mata Pelajaran</h1>
<p>Daftar Jadwal Pelajaran Sekolah</p>

<div class="card">
<h2><?= $edit ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<label>Hari</label>
<select name="hari" required>
<?php foreach ($daftarHari as $h): ?>
<option value="<?= $h ?>"
<?= ($edit['hari'] ?? $hari) == $h ? 'selected' : '' ?>>
<?= $h ?>
</option>
<?php endforeach; ?>
</select>

<label>Mata Pelajaran</label>
<input type="text" name="mapel"
value="<?= htmlspecialchars($edit['mapel'] ?? '') ?>" required>

<label>Nama Guru</label>
<input type="text" name="guru"
value="<?= htmlspecialchars($edit['guru'] ?? '') ?>" required>

<label>Jam Mulai Pelajaran</label>
<input type="time" name="jam_mulai"
value="<?= $edit['jam_mulai'] ?? '' ?>" required>

<label>Jam Selesai Pelajaran</label>
<input type="time" name="jam_selesai"
value="<?= $edit['jam_selesai'] ?? '' ?>" required>

<label>Kelas</label>
<input type="text" name="kelas"
value="<?= htmlspecialchars($edit['kelas'] ?? '') ?>" required>

<button type="submit" name="simpan">Simpan Jadwal</button>

<?php if ($edit): ?>
<a href="index.php" class="batal">Batal</a>
<?php endif; ?>
</form>
</div>

<div class="card">
<h2>Jadwal Pelajaran</h2>

<div class="hari">
<?php foreach ($daftarHari as $h): ?>
<a href="?hari=<?= $h ?>"
class="<?= $hari == $h ? 'active' : '' ?>">
<?= $h ?>
</a>
<?php endforeach; ?>
</div>

<div class="table-wrap">
<table>
<tr>
<th>No</th>
<th>Jam Mulai</th>
<th>Jam Selesai</th>
<th>Mata Pelajaran</th>
<th>Guru</th>
<th>Kelas</th>
<th>Aksi</th>
</tr>

<?php $no=1; ?>
<?php if ($data->num_rows > 0): ?>
<?php while ($row=$data->fetch_assoc()): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= substr($row['jam_mulai'],0,5) ?></td>
<td><?= substr($row['jam_selesai'],0,5) ?></td>
<td><?= htmlspecialchars($row['mapel']) ?></td>
<td><?= htmlspecialchars($row['guru']) ?></td>
<td><?= htmlspecialchars($row['kelas']) ?></td>
<td>
<a class="edit" href="?edit=<?= $row['id'] ?>">Edit</a>
<a class="hapus" href="?hapus=<?= $row['id'] ?>"
onclick="return confirm('Yakin hapus jadwal?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="7">Belum ada jadwal pelajaran.</td>
</tr>
<?php endif; ?>

</table>
</div>
</div>

</div>
</body>
</html>