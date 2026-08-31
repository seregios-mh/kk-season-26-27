<!doctype html>
<html lang="en">
<?php
include 'koneksi.php';
include 'navbar.php';

$sql = "SELECT users.*,
COALESCE(siswa.nama, guru.nama) AS nama
FROM users
LEFT JOIN siswa ON users.id = siswa.user_id
LEFT JOIN guru ON users.id = guru.user_id
ORDER BY users.id DESC;
"
;
  
//untuk menjalankan perintah query
$hasil = mysqli_query($koneksi, $sql);


//mysqli_num_rows digunakan untuk menghitung jumlah baris dari hasil query
if (mysqli_num_rows($hasil) > 0) {
  //jika hasil query memiliki baris atau data, maka lakukan pengulangan untuk mengambil setiap datanya, dan ubah datanya menjadi array asosiatif
  while($row = mysqli_fetch_assoc($hasil)) {
    //$data[] berfungsi untuk menanmpung data dari hasil while atau pengulangan diatas, yang akan digunakan atau di implementasikan pada tabel html
    $data[] = $row;
  }
} else {
  echo "tidak ada data";
}
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>


<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered border-secondary">
                    <thead class="table-primary">

                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Username</th>
                            <th scope="col">Role</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      foreach ($data as $user) {
                        
                      
                      ?>
                        <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?= $user['username']?></td>
                        <td><?= $user['role']?></td>
                        <td><?= $user['nama']?></td>
                        <td><a href="edit_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-info text-white">Edit</a>

<a href="delete.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a></td>

                        </tr>
                        
                        
                        
                        <?php } ?>
                        
                    </tbody>
                </table>