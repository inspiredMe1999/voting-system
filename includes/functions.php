<?php
require("config.php");

function encryptor($action, $string)
{
    $output = false;
    $encrypt_method = "AES-256-CBC";

    $secret_key = "D.king Tobiloba";
    $secret_iv = "d.kingTobilobaIsaiah_0987654321@";
    $key = hash("sha256", $secret_key);
    $iv = substr(hash("sha256", $secret_iv), 0, 16);

    if ($action == "encrypt") {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } elseif ($action == "decrypt") {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}

// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function truncateString($string, $length){
    if(strlen($string) > $length) {
        return substr($string, 0, $length).'...';
    }
    return $string;
}

function generateUniqueCode($conn) {
    do {
        $code = rand(100000, 999999);
        $check = mysqli_query($conn, "SELECT student_id FROM students WHERE verification_code = '$code'");
    } while (mysqli_num_rows($check) > 0);
    return $code;
}