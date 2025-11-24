<?php
// ==============================================
// File: includes/fungsivalidasi.php
// ==============================================

// Bersihkan input teks
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Input wajib
function required($data) {
    return !empty(trim($data));
}

// Min length
function min_length($data, $min) {
    return strlen(trim($data)) >= $min;
}

// Valid angka (untuk NIS)
function valid_number($data) {
    return ctype_digit($data);
}
