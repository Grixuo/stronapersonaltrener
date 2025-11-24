<?php
session_start(); 


if (isset($_COOKIE['licznik'])) {
    
    $licznik = intval($_COOKIE['licznik']) + 1;
} else {
    
    $licznik = 1;
}

setcookie("licznik", $licznik, time() + 3600*24*30);


function przywitaj($imie) {
    
    return '<div class="welcome">Witaj <b>'.$imie.'</b>!</div>';
}


$imie = isset($_COOKIE['imie_klienta']) ? $_COOKIE['imie_klienta'] : '';
$powitanie = $imie ? przywitaj($imie) : "";

$wiek = 29;
$waga = 87.6;
$specjalizacja = "Personalny Trener Siłowni";


$oferty = [
    ['title' => 'Indywidualny Plan Treningowy', 'description' => 'Dopasowany do Twoich potrzeb, poziomu i sprzętu.'],
    ['title' => 'Plan Żywieniowy', 'description' => 'Spersonalizowana dieta i wsparcie dietetyczne.'],
    ['title' => 'Prowadzenie Online', 'description' => 'Stały kontakt, monitoring i optymalizacja efektów.']
];


if (isset($_POST['imie_klienta']) && $_POST['imie_klienta'] != '') {
    setcookie("imie_klienta", $_POST['imie_klienta'], time()+3600);
    header('Location: strona.php'); 
    exit;
}


if (isset($_POST['komentarz']) && $_POST['komentarz'] != '') {
    $tekst = substr($_POST['komentarz'], 0, 255); 
    $tekst = strip_tags($tekst) . "\n"; 
    if($op = fopen('opinie.txt', 'a')){ 
        fwrite($op, $tekst); 
        fclose($op); 
    }
}


$opinie = '';
if (file_exists('opinie.txt')) {
    $opinie = file_get_contents('opinie.txt');
    $opinie = nl2br($opinie);
}

// Pobrzemy listę treningów z bazy danych MySQL
$lista_treningow = [];
$blad_bazy = "";
$polaczenie = mysqli_connect("localhost", "root", "", "trener"); // Połączenie z bazą danych
if ($polaczenie) {
    mysqli_query($polaczenie, "SET NAMES 'utf8'"); // Ustaw kodowanie na UTF-8 (wspiera polskie znaki)
    $wynik = mysqli_query($polaczenie, "SELECT * FROM treningi"); // Pobierz wszystkie treningi
    if ($wynik) {
        while($row = mysqli_fetch_assoc($wynik)){
            $lista_treningow[] = $row; // Dodaj trening do tablicy
        }
    }
    mysqli_close($polaczenie); // Zamknij połączenie z bazą
} else {
    // Jeśli nie udało się połączyć — wyświetl informację z komunikatem błędu
    $blad_bazy = "<p style='color:red;'><b>Błąd połączenia z bazą danych:</b> " . mysqli_connect_error() . "</p>";
}

// Przekaż wszystkie dane do pliku HTML (szablonu strony)
include 'strona.html';
?>





