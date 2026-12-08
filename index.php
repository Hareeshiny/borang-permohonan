
<?php
session_start();

// ERROR MESSAGE FUNCTION
function showError($errors, $field) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small mt-1">'
            . htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8')
            . '</div>';
    }
}

// SAFE OUTPUT
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "politeknik_cuti");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

// SELECT STORAGE
$view = $_GET['view'] ?? 'session';

if (!in_array($view, ['session', 'cookies', 'mysql'], true)) {
    $view = 'session';
}

// SESSION DATA
$sessionData = $_SESSION['permohonan'] ?? [];

// COOKIES DATA
$cookieData = [];

if (isset($_COOKIE['permohonan'])) {

    $decoded = json_decode($_COOKIE['permohonan'], true);

    if (is_array($decoded)) {
        $cookieData = $decoded;
    }

}

// MYSQL: GET ALL RECORDS
$mysqlRecords = [];

$result = $conn->query(
    "SELECT * FROM permohonan_cuti ORDER BY id DESC"
);

if ($result) {

    while ($row = $result->fetch_assoc()) {
        $mysqlRecords[] = $row;
    }

}

// SELECT DATA TO DISPLAY
if ($view == 'session') {

    $displayData = $sessionData;

} elseif ($view == 'cookies') {

    $displayData = $cookieData;

} else {

    $displayData = [];

}

// GET ERRORS
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';

unset($_SESSION['errors']);
unset($_SESSION['old']);
unset($_SESSION['success']);

// PRESERVE INPUT AFTER ERROR
if (!empty($old)) {
    $displayData = $old;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow p-4">

        <!-- THREE BUTTONS -->

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="index.php?view=session"
               class="btn btn-primary btn-sm">
                Session
            </a>

            <a href="index.php?view=cookies"
               class="btn btn-success btn-sm">
                Cookies
            </a>

            <a href="index.php?view=mysql"
               class="btn btn-danger btn-sm">
                MySQL
            </a>

        </div>

        <?php if ($view == 'mysql'): ?>

            <!-- MYSQL HISTORY -->

            <h2 class="text-primary mb-3">
                Rekod Permohonan Cuti (MySQL)
            </h2>

            <div class="alert alert-info">
                Semua rekod permohonan yang disimpan secara kekal dalam database.
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Nama Pelajar</th>
                            <th>No. Matrik</th>
                            <th>Jabatan</th>
                            <th>Tarikh Mula</th>
                            <th>Tarikh Akhir</th>
                            <th>Sebab Permohonan</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($mysqlRecords) > 0): ?>

                        <?php foreach ($mysqlRecords as $row): ?>

                            <tr>

                                <td><?= e($row['id']) ?></td>

                                <td><?= e($row['nama']) ?></td>

                                <td><?= e($row['no_matrik']) ?></td>

                                <td><?= e($row['jabatan']) ?></td>

                                <td><?= e($row['tarikh_mula']) ?></td>

                                <td><?= e($row['tarikh_akhir']) ?></td>

                                <td><?= e($row['sebab']) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Tiada rekod permohonan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p>
                Jumlah rekod:
                <strong><?= count($mysqlRecords) ?></strong>
            </p>

            <a href="index.php?view=session"
               class="btn btn-primary">
                Kembali ke Borang
            </a>

        <?php else: ?>

            <!-- SESSION AND COOKIES FORM -->

            <h2 class="text-center mb-4">
                Borang Permohonan Cuti
            </h2>

            <!-- SUCCESS MESSAGE -->

            <?php if ($success != ''): ?>

                <div class="alert alert-success">
                    <?= e($success) ?>
                </div>

            <?php endif; ?>

            <!-- APPLICATION FORM -->

            <form action="proses.php"
                  method="POST"
                  novalidate>

                <!-- NAMA -->

                <div class="mb-3">

                    <label class="form-label">
                        Nama Pelajar <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= e($displayData['nama'] ?? '') ?>">

                    <?php showError($errors, 'nama'); ?>

                </div>

                <!-- NO MATRIK -->

                <div class="mb-3">

                    <label class="form-label">
                        No. Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_matrik"
                           class="form-control"
                           value="<?= e($displayData['no_matrik'] ?? '') ?>">

                    <?php showError($errors, 'no_matrik'); ?>

                </div>

                <!-- JABATAN -->

                <div class="mb-3">

                    <label class="form-label">
                        Jabatan <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="jabatan"
                           class="form-control"
                           value="<?= e($displayData['jabatan'] ?? '') ?>">

                    <?php showError($errors, 'jabatan'); ?>

                </div>

                <!-- TARIKH MULA -->

                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Mula Cuti <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_mula"
                           class="form-control"
                           value="<?= e($displayData['tarikh_mula'] ?? '') ?>">

                    <?php showError($errors, 'tarikh_mula'); ?>

                </div>

                <!-- TARIKH AKHIR -->

                <div class="mb-3">

                    <label class="form-label">
                        Tarikh Akhir Cuti <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tarikh_akhir"
                           class="form-control"
                           value="<?= e($displayData['tarikh_akhir'] ?? '') ?>">

                    <?php showError($errors, 'tarikh_akhir'); ?>

                </div>

                <!-- SEBAB -->

                <div class="mb-3">

                    <label class="form-label">
                        Sebab Permohonan Cuti <span class="text-danger">*</span>
                    </label>

                    <textarea name="sebab"
                              class="form-control"
                              rows="3"><?= e($displayData['sebab'] ?? '') ?></textarea>

                    <?php showError($errors, 'sebab'); ?>

                </div>

                <!-- SUBMIT -->

                <button type="submit"
                        class="btn btn-primary w-100">
                    Submit
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
