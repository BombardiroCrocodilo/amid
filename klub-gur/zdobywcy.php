<?php
$dostepneFunkcje = ['uczestnik', 'przewodnik', 'zaopatrzeniowiec', 'organizator', 'ratownik'];
$uczestnicy = [];
$komunikat = '';
$dodanoOsobe = false;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $polaczenie = new mysqli('localhost', 'root', '', 'zdobywcy');
    try {
        $polaczenie->set_charset('utf8mb4');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nazwisko = trim(filter_input(INPUT_POST, 'nazwisko') ?? '');
            $imie = trim(filter_input(INPUT_POST, 'imie') ?? '');
            $funkcja = filter_input(INPUT_POST, 'funkcja');
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

            if ($nazwisko !== '' && $imie !== '' && in_array($funkcja, $dostepneFunkcje, true) && $email) {
                $zapis = $polaczenie->prepare(
                    'INSERT INTO osoby (nazwisko, imie, funkcja, email) VALUES (?, ?, ?, ?)'
                );
                $zapis->bind_param('ssss', $nazwisko, $imie, $funkcja, $email);
                $zapis->execute();
                $zapis->close();
                $dodanoOsobe = true;
            } else {
                $komunikat = 'Uzupełnij wszystkie pola i podaj poprawny adres email.';
            }
        }

        if (!$dodanoOsobe) {
            $uczestnicy = $polaczenie->query(
                'SELECT nazwisko, imie, funkcja, email FROM osoby ORDER BY id_osoby'
            )->fetch_all(MYSQLI_ASSOC);
        }
    } finally {
        $polaczenie->close();
    }

    if ($dodanoOsobe) {
        header('Location: zdobywcy.php', true, 303);
        exit;
    }
} catch (mysqli_sql_exception $blad) {
    error_log($blad->getMessage());
    $komunikat = 'Wystąpił błąd bazy danych. Sprawdź, czy MySQL działa i czy baza zdobywcy została zaimportowana.';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZDOBYWCY GÓR</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Klub zdobywców gór polskich</h1>
    </header>

    <nav aria-label="Zrzuty kwerend">
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>

    <main>
        <section class="lewy" aria-labelledby="razem">
            <img src="logo.png" alt="logo zdobywcy" width="600" height="500">
            <h3 id="razem">razem z nami:</h3>
            <ul>
                <li>wyjazdy</li>
                <li>szkolenia</li>
                <li>rekreacja</li>
                <li>wypoczynek</li>
                <li>wyzwania</li>
            </ul>
        </section>

        <section class="prawy" aria-labelledby="dolacz">
            <h2 id="dolacz">Dołącz do naszego zespołu!</h2>
            <p>Wpisz swoje dane do formularza:</p>

            <form action="zdobywcy.php" method="post">
                <label>Nazwisko: <input type="text" name="nazwisko" required></label>
                <label>Imię: <input type="text" name="imie" required></label>
                <label>Funkcja:
                    <select name="funkcja">
                        <?php foreach ($dostepneFunkcje as $opcja): ?>
                            <option><?= htmlspecialchars($opcja) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Email: <input type="email" name="email" required></label>
                <button type="submit">Dodaj</button>
            </form>

            <?php if ($komunikat !== ''): ?>
                <p role="status"><?= htmlspecialchars($komunikat) ?></p>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th scope="col">Nazwisko</th>
                        <th scope="col">Imię</th>
                        <th scope="col">Funkcja</th>
                        <th scope="col">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($uczestnicy as $osoba): ?>
                        <tr>
                            <td><?= htmlspecialchars($osoba['nazwisko'] ?? '') ?></td>
                            <td><?= htmlspecialchars($osoba['imie'] ?? '') ?></td>
                            <td><?= htmlspecialchars($osoba['funkcja'] ?? '') ?></td>
                            <td><?= htmlspecialchars($osoba['email'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: Paweł Kopniewicz</p>
    </footer>
</body>
</html>
