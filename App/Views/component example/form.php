<div class="medium-container" style="padding: 1rem 0;">
    <a href="/">
        <button class="btn btn-primary">
            <i class="fas fa-chevron-left"></i> Kembali
        </button>
    </a>
</div>

<div class="form-container">
    <h1 class="form-title">Tambah User</h1>

    <form action="/" method="post">
        <div class="input-group">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= $prev['nama'] ?>" placeholder="Masukkan nama...">

            <?php if (isset($errors['nama'])): ?>
                <div class="input-error">
                    <?= html($errors['nama']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= $prev['email'] ?>" placeholder="Masukkan email...">

            <?php if (isset($errors['email'])): ?>
                <div class="input-error">
                    <?= html($errors['email']) ?>
                </div>
            <?php endif ?>
        </div>

        <?php if (isset($errors['form'])): ?>
            <div class="form-error">
                <?= html($errors['form']) ?>
            </div>
        <?php endif ?>

        <div class="input-group">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-save"></i>
                Simpan
            </button>
    </form>
</div>