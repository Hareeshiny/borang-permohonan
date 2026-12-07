
<?php

session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "politeknik_cuti");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// CHECK FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// GET FORM DATA
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_matrik' => trim($_POST['no_matrik'] ?? ''),
    'jabatan' => trim($_POST['jabatan'] ?? ''),
    'tarikh_mula' => $_POST['tarikh_mula'] ?? '',
    'tarikh_akhir' => $_POST['tarikh_akhir'] ?? '',
    'sebab' => trim($_POST['sebab'] ?? '')
];

// VALIDATION
$errors = [];

if ($data['nama'] == '') {
    $errors['nama'] = "Please fill in Nama Pelajar.";
}

if ($data['no_matrik'] == '') {
    $errors['no_matrik'] = "Please fill in No. Matrik.";
}

if ($data['jabatan'] == '') {
    $errors['jabatan'] = "Please fill in Jabatan.";
}

if ($data['tarikh_mula'] == '') {
    $errors['tarikh_mula'] = "Please select Tarikh Mula Cuti.";
}

if ($data['tarikh_akhir'] == '') {
    $errors['tarikh_akhir'] = "Please select Tarikh Akhir Cuti.";
}

if ($data['sebab'] == '') {
    $errors['sebab'] = "Please enter Sebab Permohonan Cuti.";
}

// CHECK DATE
if (
    $data['tarikh_mula'] != '' &&
    $data['tarikh_akhir'] != '' &&
    $data['tarikh_akhir'] < $data['tarikh_mula']
) {
    $errors['tarikh_akhir'] =
        "Tarikh akhir cannot be earlier than Tarikh mula.";
}

// DISPLAY ERROR MESSAGES
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;

    $conn->close();

    header("Location: index.php?view=session");
    exit();
}

// SAVE INTO MYSQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan_cuti
    (nama, no_matrik, jabatan, tarikh_mula,
     tarikh_akhir, sebab)
    VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param(
    "ssssss",
    $data['nama'],
    $data['no_matrik'],
    $data['jabatan'],
    $data['tarikh_mula'],
    $data['tarikh_akhir'],
    $data['sebab']
);

// EXECUTE
if ($stmt->execute()) {

    // 1. SESSION
    $_SESSION['permohonan'] = $data;

    // 2. COOKIES (1 MINUTE)
    setcookie(
        "permohonan",
        json_encode($data),
        time() + 60,
        "/"
    );

    // SUCCESS MESSAGE
    $_SESSION['success'] =
        "Permohonan cuti berjaya dihantar!";

    $stmt->close();
    $conn->close();

    header("Location: index.php?view=session");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>
