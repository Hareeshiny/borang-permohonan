
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "politeknik_cuti");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_matrik" => trim($_POST["no_matrik"] ?? ""),
    "jabatan" => trim($_POST["jabatan"] ?? ""),
    "tarikh_mula" => trim($_POST["tarikh_mula"] ?? ""),
    "tarikh_akhir" => trim($_POST["tarikh_akhir"] ?? ""),
    "sebab" => trim($_POST["sebab"] ?? "")
];

$paparan = $_POST["paparan"] ?? "session";

if (!in_array($paparan, ["session", "cookies", "mysql"], true)) {
    $paparan = "session";
}

$errors = [];

// Semakan ruangan wajib
if ($data["nama"] === "") {
    $errors["nama"] = "Sila isi nama penuh.";
}

if ($data["no_matrik"] === "") {
    $errors["no_matrik"] = "Sila isi nombor matrik.";
}

if ($data["jabatan"] === "") {
    $errors["jabatan"] = "Sila isi jabatan.";
}

if ($data["tarikh_mula"] === "") {
    $errors["tarikh_mula"] = "Sila pilih tarikh mula cuti.";
}

if ($data["tarikh_akhir"] === "") {
    $errors["tarikh_akhir"] = "Sila pilih tarikh akhir cuti.";
}

if ($data["sebab"] === "") {
    $errors["sebab"] = "Sila isi sebab permohonan.";
}

// Semakan susunan tarikh
if (
    $data["tarikh_mula"] !== "" &&
    $data["tarikh_akhir"] !== "" &&
    $data["tarikh_akhir"] < $data["tarikh_mula"]
) {
    $errors["tarikh_akhir"] = "Tarikh akhir mestilah sama atau selepas tarikh mula.";
}

// Jika ada ralat, kembali ke borang
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $data;

    header("Location: index.php?view=" . urlencode($paparan));
    exit();
}

// Simpan ke Session
$_SESSION["permohonan"] = $data;

// Simpan ke Cookies selama 60 saat
setcookie(
    "permohonan",
    json_encode($data),
    time() + 60,
    "/"
);

// Semak sama ada rekod sudah wujud
$check = $conn->query(
    "SELECT id FROM permohonan_cuti ORDER BY id ASC LIMIT 1"
);

if ($check && $check->num_rows > 0) {

    // Rekod sudah wujud: UPDATE rekod yang sama
    $row = $check->fetch_assoc();
    $id = (int)$row["id"];

    $stmt = $conn->prepare(
        "UPDATE permohonan_cuti
         SET nama = ?, no_matrik = ?, jabatan = ?,
             tarikh_mula = ?, tarikh_akhir = ?, sebab = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssssi",
        $data["nama"],
        $data["no_matrik"],
        $data["jabatan"],
        $data["tarikh_mula"],
        $data["tarikh_akhir"],
        $data["sebab"],
        $id
    );

    $stmt->execute();
    $stmt->close();

    $_SESSION["success"] = "Data berjaya dikemaskini (UPDATE).";

} else {

    // Belum ada rekod: INSERT kali pertama
    $stmt = $conn->prepare(
        "INSERT INTO permohonan_cuti
         (nama, no_matrik, jabatan, tarikh_mula, tarikh_akhir, sebab)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssssss",
        $data["nama"],
        $data["no_matrik"],
        $data["jabatan"],
        $data["tarikh_mula"],
        $data["tarikh_akhir"],
        $data["sebab"]
    );

    $stmt->execute();
    $stmt->close();

    $_SESSION["success"] = "Data berjaya disimpan (INSERT).";
}

$conn->close();

header("Location: index.php?view=" . urlencode($paparan));
exit();
