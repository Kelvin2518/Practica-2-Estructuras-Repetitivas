/* JavaScript Document */
function saveMuch(form) {
    var msg = "Desea salvar los registros modificados";
    if (confirm(msg)) {
        form.action = "capacitacionesParticipantesGuardar.php";
        form.submit();
    }
} /*fin del if*/

function saveMuchVacaciones(form) {
    var msg = "Desea crear las vacaciones de los colaborados ";
    if (confirm(msg)) {
        form.action = "VacacionesGrupales.php";
        form.submit();
    }
} /*fin del if*/