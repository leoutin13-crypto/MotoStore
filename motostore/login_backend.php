<?php
session_start();
include("conexion.php");

$user = $_POST['user'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM usuarios WHERE user='$user' AND pass='$pass'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $_SESSION['user'] = $user;

    $codigo = rand(100000,999999);
    $_SESSION['codigo'] = $codigo;

    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
    require 'PHPMailer/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'TU_CORREO@gmail.com';
    $mail->Password = 'TU_PASSWORD';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('TU_CORREO@gmail.com');
    $mail->addAddress('correo_usuario@gmail.com');

    $mail->Subject = 'Codigo de verificacion';
    $mail->Body = "Tu codigo es: $codigo";

    $mail->send();

    header("Location: mfa.php");

}else{
    echo "Datos incorrectos";
}
?>