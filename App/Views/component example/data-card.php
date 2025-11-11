<?php
$user = [
    'id' => 1,
    'nama' => 'John Doe',
    'email' => 'johndoe@gmail.com'
];
?>

<div class="container">
    <a href="/" style="margin-bottom: 1rem;">
        <button class="btn btn-primary">
            <i class="fas fa-chevron-left"></i> Kembali
        </button>
    </a>

    <div class="data-card">
        <h1 class="data-title">Data User</h1>

        <table class="data-table">
            <tr>
                <th>Nama</th>
                <td><?= html($user['nama']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= html($user['email']) ?></td>
            </tr>
        </table>

        <div class="data-actions">
            <a href="#">
                <button class="btn btn-warning">
                    <i class="fas fa-pen-to-square"></i> Edit
                </button>
            </a>

            <form action="/" method="post">
                <input type="text" name="_method" value="DELETE" hidden>
                <input type="number" name="id" value="<?= $user['id'] ?>" hidden>

                <a href="#">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </a>
            </form>
        </div>
    </div>
</div>