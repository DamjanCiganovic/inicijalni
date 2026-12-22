<?php
const PDV = 0.25;

function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

function formatirajCijenu1($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

function zvjezdice($ocjena, $najvise = 5) {
    $tekst="";
    for($i=1;$i<=$najvise;$i++){
        $tekst.=($i<=$ocjena)?"★":"☆";
    }
    return $tekst;

    // petljom od 1 do $najvise slaži tekst: "★" kad je $i <= $ocjena, inače "☆"
    // na kraju vrati cijeli tekst s return (u funkciji nema echo)
}

function jeOtvoreno($dan, $sat) {

    if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
        $poruka = "Otvoreno — radimo do 16:00";
        $klasa = "otvoreno";
        return true;
    } elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
        $poruka = "Otvoreno — radimo do 13:00";
        $klasa = "otvoreno";
        return true;
    }
    return false;
    // pon–pet od 8 do 16 i subota od 9 do 13: return true; inače return false
}
function pozdravPremaSatu($sat) {
    if ($sat < 12) {
        return "Dobro jutro";
    } elseif ($sat < 18) {
        return "Dobar dan";
    }
    return "Dobra večer";
}
?>