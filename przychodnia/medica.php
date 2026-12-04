<?php
$nazwySekcji = [1 => 'Standardowy', 2 => 'Premium', 3 => 'Dziecko'];
$abonamenty = [];
$cechyAbonamentow = [1 => [], 2 => [], 3 => []];
$bladOdczytu = false;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $polaczenie = new mysqli('localhost', 'root', '', 'medica');
    try {
        $polaczenie->set_charset('utf8mb4');

        $abonamenty = $polaczenie->query(
            'SELECT nazwa, cena, opis FROM abonamenty ORDER BY id'
        )->fetch_all(MYSQLI_ASSOC);

        $zapytanieCech = $polaczenie->prepare(
            'SELECT abonamenty.nazwa, cechy.cecha
             FROM abonamenty
             JOIN szczegolyabonamentu ON szczegolyabonamentu.Abonamenty_id = abonamenty.id
             JOIN cechy ON cechy.id = szczegolyabonamentu.Cechy_id
             WHERE abonamenty.id = ?
             ORDER BY szczegolyabonamentu.id'
        );
        $zapytanieCech->bind_param('i', $idAbonamentu);
        foreach (array_keys($nazwySekcji) as $idAbonamentu) {
            $zapytanieCech->execute();
            $wynik = $zapytanieCech->get_result();
            $cechyAbonamentow[$idAbonamentu] = array_column($wynik->fetch_all(MYSQLI_ASSOC), 'cecha');
            $wynik->free();
        }
        $zapytanieCech->close();
    } finally {
        $polaczenie->close();
    }
} catch (mysqli_sql_exception $blad) {
    error_log($blad->getMessage());
    $bladOdczytu = true;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przychodnia Medica</title>
    <link rel="icon" type="image/png" sizes="32x32" href="obraz2.png">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Abonamenty w przychodni Medica</h1>
    </header>

    <article aria-label="Opisy pakietów">
        <?php if ($bladOdczytu): ?>
            <p role="status">Nie udało się odczytać pakietów. Sprawdź, czy MySQL działa i czy do bazy medica zaimportowano baza.sql.</p>
        <?php endif; ?>

        <?php foreach ($abonamenty as $abonament): ?>
            <h3>Pakiet <?= htmlspecialchars($abonament['nazwa'] ?? '') ?> - cena <?= htmlspecialchars($abonament['cena'] ?? '') ?> zł</h3>
            <p><?= htmlspecialchars($abonament['opis'] ?? '') ?></p>
        <?php endforeach; ?>

        <a href="opis.html">Dowiedz się więcej</a>
    </article>

    <main>
        <?php foreach ($nazwySekcji as $idAbonamentu => $nazwaSekcji): ?>
            <section aria-labelledby="pakiet-<?= $idAbonamentu ?>">
                <h2 id="pakiet-<?= $idAbonamentu ?>"><?= $nazwaSekcji ?></h2>
                <ul>
                    <?php foreach ($cechyAbonamentow[$idAbonamentu] as $cecha): ?>
                        <li><?= htmlspecialchars($cecha ?? '') ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </main>

    <footer>
        <p><img src="obraz2.png" alt="przychodnia" width="32" height="32"> Stronę przygotował: Paweł Kopniewicz</p>
    </footer>
</body>
</html>
