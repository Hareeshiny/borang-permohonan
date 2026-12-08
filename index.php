
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "politeknik_cuti");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

$view = $_GET["view"] ?? "session";

if (!in_array($view, ["session", "cookies", "mysql"], true)) {
    $view = "session";
}

$data = [
    "nama" => "",
    "no_matrik" => "",
    "jabatan" => "",
    "tarikh_mula" => "",
    "tarikh_akhir" => "",
    "sebab" => ""
];

if ($view === "session" && isset($_SESSION["permohonan"])) {
    $data = array_merge($data, $_SESSION["permohonan"]);
}

if ($view === "cookies" && isset($_COOKIE["permohonan"])) {
    $cookieData = json_decode($_COOKIE["permohonan"], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

if ($view === "mysql") {
    $result = $conn->query(
        "SELECT * FROM permohonan_cuti ORDER BY id ASC LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];
$success = $_SESSION["success"] ?? "";

unset($_SESSION["errors"], $_SESSION["old"], $_SESSION["success"]);

if (!empty($old)) {
    $data = array_merge($data, $old);
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Cuti Pelajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="index.php?view=session" class="btn btn-primary">Session</a>
        <a href="index.php?view=cookies" class="btn btn-primary">Cookies</a>
        <a href="index.php?view=mysql" class="btn btn-primary">MySQL</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h3 class="text-center mb-4">Borang Permohonan Cuti Pelajar</h3>

            <?php if ($success !== ""): ?>
                <div class="alert alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($view === "session"): ?>
                <p class="text-muted">Paparan data daripada Session.</p>
            <?php elseif ($view === "cookies"): ?>
                <p class="text-muted">Paparan data daripada Cookies.</p>
            <?php else: ?>
                <p class="text-muted">Paparan data daripada MySQL.</p>
            <?php endif; ?>

            <form action="proses.php" method="POST" novalidate>

                <input type="hidden" name="paparan" value="<?= e($view) ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= e($data["nama"]) ?>">
                    <?php if (isset($errors["nama"])): ?>
                        <div class="text-danger small"><?= e($errors["nama"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                    <input type="text" name="no_matrik" class="form-control"
                           value="<?= e($data["no_matrik"]) ?>">
                    <?php if (isset($errors["no_matrik"])): ?>
                        <div class="text-danger small"><?= e($errors["no_matrik"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" class="form-control"
                           value="<?= e($data["jabatan"]) ?>">
                    <?php if (isset($errors["jabatan"])): ?>
                        <div class="text-danger small"><?= e($errors["jabatan"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarikh Mula Cuti <span class="text-danger">*</span></label>
                    <input type="date" name="tarikh_mula" class="form-control"
                           value="<?= e($data["tarikh_mula"]) ?>">
                    <?php if (isset($errors["tarikh_mula"])): ?>
                        <div class="text-danger small"><?= e($errors["tarikh_mula"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarikh Akhir Cuti <span class="text-danger">*</span></label>
                    <input type="date" name="tarikh_akhir" class="form-control"
                           value="<?= e($data["tarikh_akhir"]) ?>">
                    <?php if (isset($errors["tarikh_akhir"])): ?>
                        <div class="text-danger small"><?= e($errors["tarikh_akhir"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                    <textarea name="sebab" class="form-control" rows="3"><?= e($data["sebab"]) ?></textarea>
                    <?php if (isset($errors["sebab"])): ?>
                        <div class="text-danger small"><?= e($errors["sebab"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
