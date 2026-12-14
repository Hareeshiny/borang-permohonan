
<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "politeknik_cuti");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Sambungan MySQL gagal: " . $conn->connect_error);
}

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

// Ambil data daripada borang
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "no_matrik" => trim($_POST["no_matrik"] ?? ""),
    "jabatan" => trim($_POST["jabatan"] ?? ""),
    "tarikh_mula" => trim($_POST["tarikh_mula"] ?? ""),
    "tarikh_akhir" => trim($_POST["tarikh_akhir"] ?? ""),
    "sebab" => trim($_POST["sebab"] ?? "")
];

// Tentukan paparan
$paparan = $_POST["paparan"] ?? "session";

if (!in_array($paparan, ["session", "cookies", "mysql"], true)) {
    $paparan = "session";
}

// Validasi data
$errors = [];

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

// Jika terdapat ralat
if (!empty($errors)) {

    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = $data;

    $conn->close();

    header("Location: index.php?view=" . urlencode($paparan));
    exit();
}

// Simpan data ke Session
$_SESSION["permohonan"] = $data;

// Simpan data ke Cookies selama 60 saat
setcookie(
    "permohonan",
    json_encode($data),
    time() + 60,
    "/"
);

// Semak rekod sedia ada dalam MySQL
$check = $conn->query(
    "SELECT id FROM permohonan_cuti ORDER BY id ASC LIMIT 1"
);

// Pastikan query berjaya
if (!$check) {
    die("Ralat MySQL: " . $conn->error);
}

// Jika rekod sudah wujud, UPDATE
if ($check->num_rows > 0) {

    $row = $check->fetch_assoc();
    $id = (int)$row["id"];

    $stmt = $conn->prepare(
        "UPDATE permohonan_cuti
         SET nama = ?,
             no_matrik = ?,
             jabatan = ?,
             tarikh_mula = ?,
             tarikh_akhir = ?,
             sebab = ?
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

    if (!$stmt->execute()) {
        die("Ralat UPDATE: " . $stmt->error);
    }

    $stmt->close();

    $_SESSION["success"] = "Data berjaya dikemaskini (UPDATE).";

} else {

    // Jika belum ada rekod, INSERT kali pertama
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

    if (!$stmt->execute()) {
        die("Ralat INSERT: " . $stmt->error);
    }

    $stmt->close();

    $_SESSION["success"] = "Data berjaya disimpan (INSERT).";
}

// Tutup sambungan
$conn->close();

// Kembali ke paparan asal
header("Location: index.php?view=" . urlencode($paparan));
exit();
