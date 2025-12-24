<?php
session_start();

// --- Konfigurasi Database ---
$host = "localhost";
$user = "root";
$pass = "";
$db   = "biomas";

// --- Inisialisasi Koneksi ---
$koneksi = mysqli_connect($host, $user, $pass, $db);

// --- Cek Koneksi ---
if (!$koneksi) {
    die("<div style='color: red; font-weight: bold; font-family: sans-serif;'>Koneksi database gagal: " . mysqli_connect_error() . "</div>");
}