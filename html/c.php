<?php
$servername = "b11gdbuhv0jihqndswlb-mysql.services.clever-cloud.com";
$username = "uvaowq48zhr6fsrt";
$password = "9ySOwklSbqLoOkjEeH2P";
$dbname = "b11gdbuhv0jihqndswlb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "Conectado exitosamente a la base de datos";

$conn->close();
?>
