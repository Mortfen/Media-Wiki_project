<?php
if (isset($_POST["id"])) {
    $conn = new mysqli("localhost", "root", "", "wiki2");

    if ($conn->connect_error) {
        die("Ошибка подключения: " . $conn->connect_error);
    }

    $id = $conn->real_escape_string($_POST["id"]);
    $t = 'ms32';
    $sql = "DELETE FROM $t WHERE id = '$id'";



    $conn->close();
}
?>
