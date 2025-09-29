<?php
include "db.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $mysqli->query("DELETE FROM carrinho WHERE id=$id AND session_id='$session_id'");
}
header("Location: carrinho.php");
exit;
?>
