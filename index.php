
<?php
session_start();

// ERROR MESSAGE FUNCTION
function showError($errors, $field) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small mt-1"><i>'
            . htmlspecialchars($errors[$field])
            . '</i></div>';
    }
}

// SAFE OUTPUT FUNCTION
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "politeknik_cuti");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SELECT STORAGE TYPE
$view = $_GET['view'] ?? 'session';

if (!in_array($view, ['session', 'cookies', 'mysql'])) {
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

// MYSQL DATA
$mysqlData = [];

$result = $conn->query(
    "SELECT * FROM permohonan_cuti ORDER BY id DESC LIMIT 1"
);

if ($result && $result->num_rows > 0) {
    $mysqlData = $result->fetch_assoc();
}

// DISPLAY SELECTED DATA
if ($view == 'session') {
    $displayData = $sessionData;
} elseif ($view == 'cookies') {
    $displayData = $cookieData;
} else {
    $displayData = $mysqlData;
}

// GET ERRORS
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';

unset($_SESSION['errors']);
unset($_SESSION['old']);
unset($_SESSION['success']);

// PRESERVE OLD INPUT
if (!empty($old)) {
    $displayData = $old;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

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

        <!-- TITLE -->

        <h2 class="text-center mb-4">
            Borang Permohonan
        </h2>

        <!-- SUCCESS MESSAGE -->

        <?php if ($success != ''): ?>

            <div class="alert alert-success">
                <?= e($success) ?>
            </div>

        <?php endif; ?>

        <!-- FORM -->

        <form action="proses.php" method="POST" novalidate>

            <!-- NAMA PELAJAR -->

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

            <!-- TARIKH MULA CUTI -->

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

            <!-- TARIKH AKHIR CUTI -->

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

            <!-- SEBAB CUTI -->

            <div class="mb-3">

                <label class="form-label">
                    Sebab Permohonan Cuti <span class="text-danger">*</span>
                </label>

                <textarea name="sebab"
                          class="form-control"
                          rows="3"><?= e($displayData['sebab'] ?? '') ?></textarea>

                <?php showError($errors, 'sebab'); ?>

            </div>

            <!-- SUBMIT BUTTON -->

            <button type="submit"
                    class="btn btn-primary w-100">

                Hantar Permohonan

            </button>

        </form>

    </div>

</div>

</body>
</html>
