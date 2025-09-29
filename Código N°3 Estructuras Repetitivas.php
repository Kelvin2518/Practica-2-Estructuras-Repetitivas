<?php
include("clases/setting.inc.php");
include("comunes/libreria_Curriculum.php");
$sql = new mod_db();

//echo "Hola como estas";
$certificacion = $_POST['certificacion'];
$calificacion = $_POST['calificacion'];
$idSesion = $_POST['idSesion'];

foreach ($certificacion as $key => $value) {
    $sql_query = "update capacitaciones_participantes set CodigoCertificacion = '$value' where id = '$key' ";
    $sql->query($sql_query);
    //echo "el ide es: ".$key." el valor es: ".$value.".<br>";
}
foreach ($calificacion as $key => $value) {
    $sql_query_cali = "update capacitaciones_participantes set Calificacion = '$value' where id = '$key' ";
    $sql->query($sql_query_cali);
    //echo "el ide es: ".$key." el valor es: ".$value.".<br>";
}
redireccionar("capacitacionesParticipantesSesion.php?idSesion=$idSesion");
?>