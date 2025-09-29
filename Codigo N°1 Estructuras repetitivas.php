<?php
$cont = 1;
$list_query = $sql->query($consulta2);
while($row = $sql->objects('', $list_query)){

    $AccionMod = "Modificar";
    $AccionGuardar = "Guardar";

    // Calificación
    if ($row->Calificacion > 0)
        $cali = $row->Calificacion;
    else 
        $cali = 0;

    if ($row->CodigoCertificacion > 0)
        $cert = $row->CodigoCertificacion;
    else 
        $cert = 0;
?>
<tr id="fila-<?php echo $row->id; ?>" class="even">
    <input name="idSesion" id="idSesion" type="hidden" value="<?php echo $row->idSesion; ?>" />
    <td><?php echo $cont++; ?></td>
    <td><?php echo $row->Nombre; ?></td>
    <td><?php echo $row->Apellido; ?></td>
    <td><?php echo $row->Cedula; ?></td>
    <td align="center"><input type="text" name="certificacion[<?php echo $row->id;?>]" id="certificacion[<?php echo $row->id;?>]" value="<?php echo $cert; ?>"></td>
    <td align="center"><input type="text" name="calificacion[<?php echo $row->id;?>]" id="calificacion[<?php echo $row->id;?>]" value="<?php echo $cali; ?>"></td>
</tr>
<?php
}
?>
