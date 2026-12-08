
<?php

session_start();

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

    $errors['nama'] = "Sila isi nama penuh.";

}

if ($data['no_matrik'] == '') {

    $errors['no_matrik'] = "Sila isi nombor matrik.";

}

if ($data['jabatan'] == '') {

    $errors['jabatan'] = "Sila isi jabatan.";

}

if ($data['tarikh_mula'] == '') {

    $errors['tarikh_mula'] = "Sila pilih tarikh mula cuti.";

}

if ($data['tarikh_akhir'] == '') {

    $errors['tarikh_akhir'] = "Sila pilih tarikh akhir cuti.";

}

if ($data['sebab'] == '') {

    $errors['sebab'] = "Sila nyatakan sebab permohonan cuti.";

}

// CHECK DATE
if (
    $data['tarikh_mula'] != '' &&
    $data['tarikh_akhir'] != '' &&
    $data['tarikh_akhir'] < $data['tarikh_mula']
) {

    $errors['tarikh_akhir'] =
        "Tarikh akhir tidak boleh lebih awal daripada tarikh mula.";

}

// IF VALIDATION FAILS
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = $data;

    header("Location: index.php?view=session");

    exit();

}

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "politeknik_cuti");

if ($conn->connect_error) {

    die("Database connection failed.");

}

$conn->set_charset("utf8mb4");

// INSERT DATA INTO MYSQL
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

// EXECUTE INSERT
if ($stmt->execute()) {

    // 1. SAVE DATA IN SESSION

    $_SESSION['permohonan'] = $data;


    // 2. SAVE DATA IN COOKIES (1 MINUTE)

    setcookie(

        "permohonan",

        json_encode($data),

        time() + 60,

        "/"

    );


    // 3. SUCCESS MESSAGE

    $_SESSION['success'] =
        "Permohonan cuti berjaya dihantar!";


    $stmt->close();

    $conn->close();


    // RETURN TO INDEX.PHP

    header("Location: index.php?view=session");

    exit();

} else {

    die("Error saving data: " . $stmt->error);

}

$stmt->close();

$conn->close();

?>
