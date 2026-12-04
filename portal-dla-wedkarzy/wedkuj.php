<?php
$rybyRzeczne = [];
$rybyDrapiezne = [];
$bladDanych = false;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $polaczenie = new mysqli('localhost', 'root', '', 'wedkowanie');
    try {
        $polaczenie->set_charset('utf8mb4');

        $rybyRzeczne = $polaczenie->query(
            'SELECT ryby.nazwa, lowisko.akwen, lowisko.wojewodztwo
             FROM ryby
             JOIN lowisko ON ryby.id = lowisko.Ryby_id
             WHERE lowisko.rodzaj = 3
             ORDER BY lowisko.id'
        )->fetch_all(MYSQLI_ASSOC);

        $rybyDrapiezne = $polaczenie->query(
            'SELECT id, nazwa, wystepowanie
             FROM ryby
             WHERE styl_zycia = 1
             ORDER BY id'
        )->fetch_all(MYSQLI_ASSOC);
    } finally {
        $polaczenie->close();
    }
} catch (mysqli_sql_exception $wyjatek) {
    error_log($wyjatek->getMessage());
    $bladDanych = true;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wędkowanie</title>
    <link rel="stylesheet" href="styl_1.css">
</head>
<body>
    <header>
        <h1>Portal dla wędkarzy</h1>
    </header>

    <?php if ($bladDanych): ?>
        <p role="status">Nie udało się odczytać danych. Sprawdź, czy baza wedkowanie jest zaimportowana i MySQL działa w XAMPP.</p>
    <?php endif; ?>

    <main>
        <section class="rzeki">
            <h3>Ryby zamieszkujące rzeki</h3>
            <ol>
                <?php foreach ($rybyRzeczne as $ryba): ?>
                    <li><?= htmlspecialchars($ryba['nazwa'] ?? '') ?> pływa w rzece <?= htmlspecialchars($ryba['akwen'] ?? '') ?>, <?= htmlspecialchars($ryba['wojewodztwo'] ?? '') ?></li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="drapiezne">
            <h3>Ryby drapieżne naszych wód</h3>
            <table>
                <thead>
                    <tr>
                        <th scope="col">L.p.</th>
                        <th scope="col">Gatunek</th>
                        <th scope="col">Występowanie</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rybyDrapiezne as $ryba): ?>
                        <tr>
                            <td><?= (int) $ryba['id'] ?></td>
                            <td><?= htmlspecialchars($ryba['nazwa'] ?? '') ?></td>
                            <td><?= htmlspecialchars($ryba['wystepowanie'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="grafika" aria-label="Grafika i kwerendy">
            <img src="ryba1.jpg" alt="Sum" width="400" height="320"><br>
            <a href="kwerendy.txt" download>Pobierz kwerendy</a>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: Paweł Kopniewicz</p>
    </footer>
</body>
</html>
