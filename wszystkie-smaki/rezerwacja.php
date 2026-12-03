<?php

header('Content-Type: text/plain; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Wyślij rezerwację za pomocą formularza.');
}

$data = filter_input(INPUT_POST, 'data');
$liczbaOsob = filter_input(INPUT_POST, 'liczba_osob', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 4294967295],
]);
$telefon = trim(filter_input(INPUT_POST, 'telefon') ?: '');

if (!$data || !$liczbaOsob || $telefon === '') {
    http_response_code(400);
    exit('Wypełnij wszystkie pola rezerwacji.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $polaczenie = new mysqli('localhost', 'root', '', 'baza');
    $polaczenie->set_charset('utf8mb4');
    $zapytanie = $polaczenie->prepare(
        'INSERT INTO rezerwacje (data_rez, liczba_osob, telefon) VALUES (?, ?, ?)'
    );
    $zapytanie->bind_param('sis', $data, $liczbaOsob, $telefon);
    $zapytanie->execute();
    $zapytanie->close();
    $polaczenie->close();

    echo 'Dodano rezerwację do bazy';
} catch (mysqli_sql_exception $blad) {
    error_log($blad->getMessage());
    http_response_code(500);
    echo 'Nie udało się dodać rezerwacji do bazy.';
}
