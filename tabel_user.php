<!doctype html>
<html lang="en">
<?php include 'navbar.php'; ?>
<?php include 'koneksi.php'; ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB">
</head>

<body>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered border-secondary">
                    <thead class="table-dark">
                        <tr>
                          
                            <th scope="col">No</th>
                            <th scope="col">Username</th>
                            <th scope="col">Password</th>
                            <th scope="col">Role</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                     <?php
                      //* = semua data
                      //perintah query untuk menampilkan data dari tabel
                      $query = "SELECT * FROM users";
                      $users = mysqli_query($koneksi, $query);
                      
                      $no = 1;
                      //mengulangi data dari tabel user, kemudian kita ubah datanya menjadi array asosiatif
                      while ($user = mysqli_fetch_assoc($users)) {
                        
                      ?>
                        <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?= $user['username']?></td>
                        <td><?= $user['password']?></td>
                        <td><?= $user['role']?></td>
                        <td><?= $user['created_at']?></td>
                        <td><a href="edit_user.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-info text-white">Edit</a>

<a href="delete.php?id=<?= $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a></td>

                        </tr>
                        
                        
                        
                        <?php } ?>
                        
                    </tbody>
                </table>