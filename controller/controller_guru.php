<?php
include_once("../db.php");
include_once("../model/model_guru.php");

function getAllGuru($conn) {
    return $conn->query("SELECT * FROM guru");
}

function getGuruById($conn, $id) {
    $result = $conn->query("SELECT * FROM guru WHERE id=$id");
    return $result->fetch_assoc();
}

function insertGuru($conn, $nama, $nuptk, $alamat, $telepon, $email) {
    $sql = "INSERT INTO guru (nama, nuptk, alamat, telepon, email) VALUES ('$nama','$nuptk','$alamat','$telepon','$email')";
    return $conn->query($sql);
}

function updateGuru($conn, $id, $nama, $nuptk, $alamat, $telepon, $email) {
    $sql = "UPDATE guru SET nama='$nama', nuptk='$nuptk', alamat='$alamat', telepon='$telepon', email='$email' WHERE id=$id";
    return $conn->query($sql);
}

function deleteGuru($conn, $id){
    return $conn->query("DELETE FROM guru WHERE id=$id");
}

if (isset($_POST['tambah_guru'])) {
    insertGuru($conn, $_POST['nama'], $_POST['nuptk'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: ../view/view_guru.php");
    exit();
}

if (isset($_POST['update_guru'])) {
    updateGuru($conn, $_POST['id'], $_POST['nama'], $_POST['nuptk'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: ../view/view_guru.php");
    exit();
}

if (isset($_GET['hapus'])) {
    deleteGuru($conn, $_GET['hapus']);
    header("Location: ../view/view_guru.php");
    exit();
}
?>