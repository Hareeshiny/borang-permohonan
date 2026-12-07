<?php
// proses.php - logik borang permohonan cuti (disertakan oleh index.php)
session_start();

$jenisList   = ['Cuti Sakit', 'Cuti Kecemasan', 'Cuti Tahunan', 'Cuti Lain-lain'];
$programList = [
    'Diploma Teknologi Maklumat (Keselamatan Siber)',
    'Diploma Teknologi Maklumat (Rangkaian)',
    'Diploma Kejuruteraan Elektrik',
    'Diploma Kejuruteraan Mekanikal',
    'Diploma Perakaunan',
];

$old = ['nama'=>'','nokp'=>'','matrik'=>'','telefon'=>'','program'=>'','jenis'=>'','mula'=>'','tamat'=>'','sebab'=>''];
$errors = [];
$mesej  = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$ralat_db = '';
$paparan  = $_GET['lihat'] ?? '';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function sambungDB() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli('localhost', 'root', '');
    $db->query("CREATE DATABASE IF NOT EXISTS permohonan_db");
    $db->select_db('permohonan_db');
    $db->query("CREATE TABLE IF NOT EXISTS cuti (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100), nokp VARCHAR(12), matrik VARCHAR(30),
        telefon VARCHAR(15), program VARCHAR(100), jenis VARCHAR(30),
        mula DATE, tamat DATE, hari INT, sebab TEXT,
        masa DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    return $db;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim($_POST[$k] ?? '');
    }
    $kaedah = $_POST['kaedah'] ?? '';

    // Validasi
    if ($old['nama'] === '') $errors['nama'] = 'Nama penuh wajib diisi.';
    if (!preg_match('/^\d{12}$/', $old['nokp'])) $errors['nokp'] = 'No. KP mesti 12 digit tanpa tanda "-".';
    if ($old['matrik'] === '') $errors['matrik'] = 'No. matrik wajib diisi.';
    if (!preg_match('/^01\d{8,9}$/', $old['telefon'])) $errors['telefon'] = 'No. telefon tidak sah (contoh: 0123456789).';
    if (!in_array($old['program'], $programList, true)) $errors['program'] = 'Sila pilih program.';
    if (!in_array($old['jenis'], $jenisList, true)) $errors['jenis'] = 'Sila pilih jenis cuti.';

    $hari = 0;
    $d1 = DateTime::createFromFormat('Y-m-d', $old['mula']);
    $d2 = DateTime::createFromFormat('Y-m-d', $old['tamat']);
    if (!$d1) $errors['mula'] = 'Tarikh mula wajib diisi.';
    if (!$d2) $errors['tamat'] = 'Tarikh tamat wajib diisi.';
    if ($d1 && $d2) {
        if ($d2 < $d1) {
            $errors['tamat'] = 'Tarikh tamat tidak boleh sebelum tarikh mula.';
        } else {
            $hari = $d1->diff($d2)->days + 1;
        }
    }
    if (strlen($old['sebab']) < 10) $errors['sebab'] = 'Sebab cuti wajib diisi (sekurang-kurangnya 10 aksara).';
    if (!in_array($kaedah, ['session', 'cookies', 'mysql'], true)) $errors['kaedah'] = 'Kaedah simpan tidak sah.';

    if (!$errors) {
        $rekod = $old;
        $rekod['hari'] = $hari;
        $rekod['masa'] = date('Y-m-d H:i:s');

        try {
            if ($kaedah === 'session') {
                $_SESSION['cuti'][] = $rekod;
            } elseif ($kaedah === 'cookies') {
                $senarai = json_decode($_COOKIE['cuti'] ?? '[]', true) ?: [];
                $senarai[] = $rekod;
                $senarai = array_slice($senarai, -3); // cookie ada had saiz
                setcookie('cuti', json_encode($senarai), time() + 60, '/'); // hilang selepas 60 saat
            } else {
                $db = sambungDB();
                $st = $db->prepare("INSERT INTO cuti (nama,nokp,matrik,telefon,program,jenis,mula,tamat,hari,sebab) VALUES (?,?,?,?,?,?,?,?,?,?)");
                $st->bind_param('ssssssssis', $rekod['nama'], $rekod['nokp'], $rekod['matrik'], $rekod['telefon'],
                    $rekod['program'], $rekod['jenis'], $rekod['mula'], $rekod['tamat'], $rekod['hari'], $rekod['sebab']);
                $st->execute();
            }
            $_SESSION['flash'] = 'Permohonan berjaya disimpan menggunakan ' . strtoupper($kaedah) . '.';
            header('Location: index.php?lihat=' . $kaedah);
            exit;
        } catch (Throwable $ex) {
            $ralat_db = 'Gagal menyimpan: ' . $ex->getMessage();
        }
    }
}

// Ambil data untuk dipaparkan
$data = [];
try {
    if ($paparan === 'session') {
        $data = $_SESSION['cuti'] ?? [];
    } elseif ($paparan === 'cookies') {
        $data = json_decode($_COOKIE['cuti'] ?? '[]', true) ?: [];
    } elseif ($paparan === 'mysql') {
        $db = sambungDB();
        $data = $db->query("SELECT * FROM cuti ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
    }
} catch (Throwable $ex) {
    $ralat_db = 'Gagal membaca data: ' . $ex->getMessage() . ' (pastikan MySQL dihidupkan di XAMPP).';
}