<?php
$userList = [
    ['nama' => 'Andi Sanjaya', 'email' => 'andisanjaya@gmail.com'],
    ['nama' => 'Andi Sanjaya', 'email' => 'andisanjaya@gmail.com'],
    ['nama' => 'Andi Sanjaya', 'email' => 'andisanjaya@gmail.com'],
];
?>

<div class="container">

    <h1 class="title-header">Daftar User</h1>

    <div class="action-bar">
        <a href="/perusahaan/create">
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </a>

    </div>
    <div class="spacer"></div>

    <!-- Table -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($userList as $user) : ?>
                    <tr>
                        <td><?= $user['nama'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td>
                            <a href="#">
                                <button class="btn btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>