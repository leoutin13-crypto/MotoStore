<?php
session_start();

if($_POST['codigo'] == $_SESSION['codigo']){
    $_SESSION['auth'] = true;
    header("Location: index.php");
}else{
    echo "Código incorrecto";
}
?>