<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="zgloszenia.css">
</head>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zgłoszenia</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <h1>Zgłoszenia wydarzeń</h1>
</header>

<main>

    <section id="lewy">
        <h2>Personel</h2>

        <form method="POST" action="#">
            <p>
                <input type="radio" name="rola" value="policjant" checked>
                <label>Policjant</label>

                <input type="radio" name="rola" value="ratownik">
                <label>Ratownik</label>
            </p>

            <input type="submit" value="Pokaż">
        </form>

        <table>
            <tr>
                <th>Id</th>
                <th>Imię</th>
                <th>Nazwisko</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Jan</td>
                <td>Kowalski</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Anna</td>
                <td>Nowak</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Piotr</td>
                <td>Wiśniewski</td>
            </tr>
        </table>
    </section>

    <section id="prawy">
        <h2>Nowe zgłoszenie</h2>

        <form method="POST" action="#">
            <p>
                <label>Wybierz id osoby:
                    <input type="number" name="id">
                </label>
            </p>

            <p>
                <label>Opis zdarzenia:
                    <input type="text" name="opis">
                </label>
            </p>

            <input type="submit" value="Dodaj zgłoszenie">
        </form>

        <h3>Wykaz zgłoszeń</h3>
        <ol>
            <li>Kolizja drogowa</li>
            <li>Pożar budynku</li>
            <li>Wypadek rowerowy</li>
        </ol>
    </section>

</main>

<footer>
    <p>Stronę wykonał: 00000000000</p>
</footer>

</body>
</html>
<body>
    <?php
$_SERVER='localhost';
$user='root';
$password='';
$database='zgloszenia';

$connection = mysqli_connect($_SERVER, $user, $password, $database); 
if(!$connection){
    echo "Błąd połączenia z bazą danych";
}
?>

</body>
</html>

