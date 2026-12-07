<?php require 'proses.php'; ?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Borang Permohonan Cuti - Politeknik</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
<div class="col-lg-10 mx-auto">

<form method="post" action="index.php" novalidate>
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <div class="d-flex justify-content-end gap-2 mb-2">
        <button type="submit" name="kaedah" value="session" class="btn btn-light btn-sm">Session</button>
        <button type="submit" name="kaedah" value="cookies" class="btn btn-light btn-sm">Cookies</button>
        <button type="submit" name="kaedah" value="mysql" class="btn btn-light btn-sm">MySQL</button>
      </div>
      <h4 class="mb-0 text-center">Borang Permohonan Cuti</h4>
      <div class="text-center small">Politeknik</div>
    </div>

    <div class="card-body">
      <?php if ($mesej): ?><div class="alert alert-success"><?= e($mesej) ?></div><?php endif; ?>
      <?php if ($ralat_db): ?><div class="alert alert-danger"><?= e($ralat_db) ?></div><?php endif; ?>
      <?php if ($errors): ?><div class="alert alert-warning">Sila betulkan ruangan bertanda merah.</div><?php endif; ?>

      <h6 class="text-primary border-bottom pb-1">Maklumat Pemohon</h6>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" value="<?= e($old['nama']) ?>">
          <div class="invalid-feedback"><?= e($errors['nama'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">No. Kad Pengenalan <span class="text-danger">*</span></label>
          <input type="text" name="nokp" maxlength="12" placeholder="010203040506" class="form-control <?= isset($errors['nokp']) ? 'is-invalid' : '' ?>" value="<?= e($old['nokp']) ?>">
          <div class="invalid-feedback"><?= e($errors['nokp'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
          <input type="text" name="matrik" class="form-control <?= isset($errors['matrik']) ? 'is-invalid' : '' ?>" value="<?= e($old['matrik']) ?>">
          <div class="invalid-feedback"><?= e($errors['matrik'] ?? '') ?></div>
        </div>
        <div class="col-md-6">
          <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
          <input type="text" name="telefon" placeholder="0123456789" class="form-control <?= isset($errors['telefon']) ? 'is-invalid' : '' ?>" value="<?= e($old['telefon']) ?>">
          <div class="invalid-feedback"><?= e($errors['telefon'] ?? '') ?></div>
        </div>
        <div class="col-12">
          <label class="form-label">Program <span class="text-danger">*</span></label>
          <select name="program" class="form-select <?= isset($errors['program']) ? 'is-invalid' : '' ?>">
            <option value="">-- Pilih program --</option>
            <?php foreach ($programList as $p): ?>
              <option value="<?= e($p) ?>" <?= $old['program'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($errors['program'] ?? '') ?></div>
        </div>
      </div>

      <h6 class="text-primary border-bottom pb-1">Maklumat Cuti</h6>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Jenis Cuti <span class="text-danger">*</span></label>
          <select name="jenis" class="form-select <?= isset($errors['jenis']) ? 'is-invalid' : '' ?>">
            <option value="">-- Pilih --</option>
            <?php foreach ($jenisList as $j): ?>
              <option value="<?= e($j) ?>" <?= $old['jenis'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($errors['jenis'] ?? '') ?></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tarikh Mula <span class="text-danger">*</span></label>
          <input type="date" name="mula" class="form-control <?= isset($errors['mula']) ? 'is-invalid' : '' ?>" value="<?= e($old['mula']) ?>">
          <div class="invalid-feedback"><?= e($errors['mula'] ?? '') ?></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tarikh Tamat <span class="text-danger">*</span></label>
          <input type="date" name="tamat" class="form-control <?= isset($errors['tamat']) ? 'is-invalid' : '' ?>" value="<?= e($old['tamat']) ?>">
          <div class="invalid-feedback"><?= e($errors['tamat'] ?? '') ?></div>
        </div>
        <div class="col-12">
          <label class="form-label">Sebab Memohon Cuti <span class="text-danger">*</span></label>
          <textarea name="sebab" rows="3" class="form-control <?= isset($errors['sebab']) ? 'is-invalid' : '' ?>"><?= e($old['sebab']) ?></textarea>
          <div class="invalid-feedback"><?= e($errors['sebab'] ?? '') ?></div>
        </div>
      </div>
      <p class="text-muted small mt-3 mb-0">Klik salah satu butang di atas (Session / Cookies / MySQL) untuk menyimpan permohonan.</p>
    </div>
  </div>
</form>

<!-- Senarai permohonan -->
<div class="card shadow-sm mt-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <strong>Senarai Permohonan<?= $paparan ? ' (' . e(strtoupper($paparan)) . ')' : '' ?></strong>
    <div class="btn-group btn-group-sm">
      <a href="?lihat=session" class="btn btn-outline-primary">Lihat Session</a>
      <a href="?lihat=cookies" class="btn btn-outline-primary">Lihat Cookies</a>
      <a href="?lihat=mysql" class="btn btn-outline-primary">Lihat MySQL</a>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-striped table-sm mb-0 align-middle">
      <thead class="table-light">
        <tr><th>#</th><th>Nama</th><th>No. Matrik</th><th>Jenis</th><th>Mula</th><th>Tamat</th><th>Hari</th><th>Sebab</th></tr>
      </thead>
      <tbody>
      <?php if (!$data): ?>
        <tr><td colspan="8" class="text-center text-muted py-3">
          <?= $paparan === 'cookies' ? 'Tiada data (cookies telah tamat tempoh atau belum disimpan).' : 'Tiada data.' ?>
        </td></tr>
      <?php else: foreach ($data as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= e($r['nama']) ?></td>
          <td><?= e($r['matrik']) ?></td>
          <td><?= e($r['jenis']) ?></td>
          <td><?= e($r['mula']) ?></td>
          <td><?= e($r['tamat']) ?></td>
          <td><?= e($r['hari']) ?></td>
          <td><?= e($r['sebab']) ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

</div>
</div>
</body>
</html>