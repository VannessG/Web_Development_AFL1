<?php
include("../db.php");
include("../model/model_relasi.php");

function getAllRelasi($conn) {
    $sql = "SELECT m.id as murid_id, m.nama as murid_nama, g.id as guru_id, g.nama as guru_nama  FROM murid m  JOIN guru g ON m.guru_id = g.id";
    return $conn->query($sql);
}

function getAllGuru($conn) {
    return $conn->query("SELECT * FROM guru");
}

function getMuridNoGuru($conn) {
    return $conn->query("SELECT * FROM murid WHERE guru_id IS NULL");
}

function getMuridById($conn, $id) {
    return $conn->query("SELECT * FROM murid WHERE id=$id")->fetch_assoc();
}

function tambahRelasi($conn, $murid_id, $guru_id) {
    return $conn->query("UPDATE murid SET guru_id=$guru_id WHERE id=$murid_id AND guru_id IS NULL");
}

function updateRelasi($conn, $murid_id, $guru_id) {
    return $conn->query("UPDATE murid SET guru_id=$guru_id WHERE id=$murid_id AND guru_id IS NOT NULL");
}

function deleteRelasi($conn, $murid_id) {
    return $conn->query("UPDATE murid SET guru_id=NULL WHERE id=$murid_id");
}

if (isset($_POST['tambah_relasi'])) {
    tambahRelasi($conn, $_POST['murid_id'], $_POST['guru_id']);
    header("Location: ../view/view_relasi.php");
    exit();
}

if (isset($_POST['update_relasi'])) {
    updateRelasi($conn, $_POST['murid_id'], $_POST['guru_id']);
    header("Location: ../view/view_relasi.php");
    exit();
}

if (isset($_GET['hapus_relasi'])) {
    deleteRelasi($conn, $_GET['hapus_relasi']);
    header("Location: ../view/view_relasi.php");
    exit();
}
?>