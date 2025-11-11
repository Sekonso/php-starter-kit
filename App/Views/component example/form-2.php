<div class="medium-container" style="padding: 1rem 0;">
    <a href="/customer">
        <button class="btn btn-primary">
            <i class="fas fa-chevron-left"></i> Kembali
        </button>
    </a>
</div>

<div class="form-container">
    <h1 class="form-title">Tambah Penjualan</h1>

    <form action="/penjualan" method="post">
        <!-- Input Barang -->
        <div class="input-group">
            <label>Daftar Barang</label>

            <div id="barang-container">
                <div class="sub-input-group">
                    <select name="barang_id[]" required>
                        <option value="" disabled selected>Pilih Barang</option>
                        <?php foreach ($barangList as $b): ?>
                            <option value="<?= $b['id'] ?>"><?= html($b['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input type="number" name="jumlah[]" min="1" value="1" required>

                    <button type="button" class="btn btn-danger remove-row"><i class="fas fa-trash"></i></button>
                </div>
            </div>

            <button type="button" id="add-barang" class="btn btn-primary">
                <i class="fas fa-plus"></i>
            </button>

            <?php if (isset($errors['barang'])): ?>
                <div class="input-error">
                    <?= html($errors['barang']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Customer -->
        <div class="input-group">
            <label for="customer_id">Kustomer</label>

            <select id="customer_id" name="customer_id">
                <option value="" disabled selected>Pilih Kustomer</option>
                <?php foreach ($customerList as $customer) : ?>
                    <option value="<?= $customer['id'] ?>" <?= $prev['customer_id'] === $customer['id'] ? 'selected' : '' ?>>
                        <?= $customer['nama'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($errors['customer_id'])): ?>
                <div class="input-error">
                    <?= html($errors['customer_id']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <label for="kasir">Nama Kasir</label>
            <input type="text" id="kasir" name="kasir" value="<?= $prev['kasir'] ?>" placeholder="Masukkan nama kasir...">

            <?php if (isset($errors['kasir'])): ?>
                <div class="input-error">
                    <?= html($errors['kasir']) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Metode Pembayaran -->
        <div class="input-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>

            <select id="metode_pembayaran" name="metode_pembayaran">
                <option value="cash" <?= $prev['metode_pembayaran'] === 'cash' ? 'selected' : '' ?>>
                    Cash
                </option>
                <option value="transfer" <?= $prev['metode_pembayaran'] === 'transfer' ? 'selected' : '' ?>>
                    Transfer
                </option>
                <option value="qris" <?= $prev['metode_pembayaran'] === 'qris' ? 'selected' : '' ?>>
                    QRIS
                </option>
                <option value="debit" <?= $prev['metode_pembayaran'] === 'debit' ? 'selected' : '' ?>>
                    Debit
                </option>
            </select>

            <?php if (isset($errors['metode_pembayaran'])): ?>
                <?= html($errors['metode_pembayaran']) ?>
            <?php endif; ?>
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

<script>
    document.getElementById('add-barang').addEventListener('click', () => {
        const container = document.getElementById('barang-container');
        const firstRow = container.firstElementChild;
        const clone = firstRow.cloneNode(true);

        clone.querySelectorAll('input, select').forEach(el => {
            if (el.tagName === 'INPUT') el.value = 1;
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
        });

        container.appendChild(clone);
    });

    document.addEventListener('click', e => {
        const btn = e.target.closest('.remove-row');
        if (btn) {
            const rows = document.querySelectorAll('#barang-container .sub-input-group');
            if (rows.length > 1) btn.closest('.sub-input-group').remove();
        }
    });
</script>