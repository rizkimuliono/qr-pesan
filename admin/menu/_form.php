<?php
/** Form bersama tambah/edit. Butuh: $data, $errors, $tombol */
$inv = fn($k) => isset($errors[$k]) ? 'is-invalid' : '';
?>
<form method="post" enctype="multipart/form-data" novalidate>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label">Nama Menu <span class="text-danger">*</span></label>
            <input type="text" name="nama_menu" maxlength="200" class="form-control <?= $inv('nama_menu') ?>"
                   value="<?= e($data['nama_menu']) ?>" placeholder="mis. Nasi Goreng Spesial">
            <div class="invalid-feedback"><?= e($errors['nama_menu'] ?? '') ?></div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="harga_menu" min="0" class="form-control <?= $inv('harga_menu') ?>"
                   value="<?= e($data['harga_menu']) ?>" placeholder="25000">
            <div class="invalid-feedback"><?= e($errors['harga_menu'] ?? '') ?></div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Jenis Menu <span class="text-danger">*</span></label>
            <select name="jenis_menu" class="form-select <?= $inv('jenis_menu') ?>">
                <option value="">-- Pilih Jenis --</option>
                <?php foreach (JENIS_MENU as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $data['jenis_menu'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($errors['jenis_menu'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
            <label class="form-label d-block">Status <span class="text-danger">*</span></label>
            <?php foreach (STATUS_MENU as $val => $label): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input <?= $inv('status_menu') ?>" type="radio" name="status_menu" id="st<?= $val ?>"
                           value="<?= $val ?>" <?= $data['status_menu'] === (string) $val ? 'checked' : '' ?>>
                    <label class="form-check-label" for="st<?= $val ?>"><?= $label ?></label>
                </div>
            <?php endforeach; ?>
            <?php if (isset($errors['status_menu'])): ?><div class="text-danger small"><?= e($errors['status_menu']) ?></div><?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label">Foto Menu <small class="text-muted">(JPG/PNG/WEBP/GIF, maks 2 MB<?= !empty($data['foto_menu']) ? ', kosongkan jika tidak diganti' : '' ?>)</small></label>
            <div class="d-flex gap-3 align-items-start">
                <img id="preview" src="<?= e(foto_src($data['foto_menu'] ?? null) ?? '') ?>" alt=""
                     class="rounded border" style="width:96px;height:96px;object-fit:cover;<?= empty($data['foto_menu']) ? 'display:none' : '' ?>">
                <div class="flex-grow-1">
                    <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp,image/gif"
                           class="form-control <?= $inv('foto_menu') ?>"
                           onchange="if(this.files[0]){const p=document.getElementById('preview');p.src=URL.createObjectURL(this.files[0]);p.style.display='';}">
                    <div class="invalid-feedback"><?= e($errors['foto_menu'] ?? '') ?></div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> <?= $tombol ?></button>
    </div>
</form>
