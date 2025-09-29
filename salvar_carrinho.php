<?php
include "db.php";

if (isset($_GET['id'])) {
    $produto_id = intval($_GET['id']);

    // Aqui é preciso verificar se o produto já existe
    $check = $mysqli->query("SELECT * FROM carrinho WHERE session_id='$session_id' AND produto_id='$produto_id'");
    if ($check->num_rows > 0) {
        $mysqli->query("UPDATE carrinho SET quantidade = quantidade + 1 WHERE session_id='$session_id' AND produto_id='$produto_id'");
    } else {
        $mysqli->query("INSERT INTO carrinho (session_id, produto_id, quantidade) VALUES ('$session_id', '$produto_id', 1)");
    }
}
header("Location: carrinho.php");
exit;
?>
