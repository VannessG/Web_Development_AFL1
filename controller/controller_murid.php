<?php
include("../db.php");
include("../model/model_murid.php");

function getAllMurid($conn) {
    return $conn->query("SELECT * FROM murid");
}

function getMuridById($conn, $id) {
    $result = $conn->query("SELECT * FROM murid WHERE id=$id");
    return $result->fetch_assoc();
}

function insertMurid($conn, $nama, $nisn, $alamat, $telepon, $email) {
    $sql = "INSERT INTO murid (nama, nisn, alamat, telepon, email) VALUES ('$nama','$nisn','$alamat','$telepon','$email')";
    return $conn->query($sql);
}

function updateMurid($conn, $id, $nama, $nisn, $alamat, $telepon, $email) {
    $sql = "UPDATE murid SET nama='$nama', nisn='$nisn', alamat='$alamat', telepon='$telepon', email='$email' WHERE id=$id";
    return $conn->query($sql);
}

function deleteMurid($conn, $id) {
    return $conn->query("DELETE FROM murid WHERE id=$id");
}

if (isset($_POST['tambah_murid'])) {
    insertMurid($conn, $_POST['nama'], $_POST['nisn'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: ../view/view_murid.php");
    exit();
}

if (isset($_POST['update_murid'])) {
    updateMurid($conn, $_POST['id'], $_POST['nama'], $_POST['nisn'], $_POST['alamat'], $_POST['telepon'], $_POST['email']);
    header("Location: ../view/view_murid.php");
    exit();
}

if (isset($_GET['hapus'])) {
    deleteMurid($conn, $_GET['hapus']);
    header("Location: ../view/view_murid.php");
    exit();
}
?>