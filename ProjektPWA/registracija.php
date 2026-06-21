<?php
session_start();
require_once "db.php";

$greska = '';
$uspjeh = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime']);
    $prezime = trim($_POST['prezime']);
    $korisnickoIme = trim($_POST['korisnicko_ime']);
    $lozinka = $_POST['lozinka'];
    $lozinkaPotvrda = $_POST['lozinka_potvrda'];

    if ($ime === '' || $prezime === '' || $korisnickoIme === '' || $lozinka === '') {
        $greska = "Sva polja su obavezna.";
    } elseif ($lozinka !== $lozinkaPotvrda) {
        $greska = "Unesene lozinke se ne podudaraju.";
    } elseif (strlen($lozinka) < 6) {
        $greska = "Lozinka mora imati barem 6 znakova.";
    } else {
        $upitProvjera = $konekcija->prepare("SELECT id FROM korisnik WHERE korisnicko_ime = ?");
        $upitProvjera->bind_param("s", $korisnickoIme);
        $upitProvjera->execute();
        $upitProvjera->store_result();

        if ($upitProvjera->num_rows > 0) {
            $greska = "Korisničko ime već postoji. Odaberite drugo.";
        }
        $upitProvjera->close();

        if ($greska === '') {
            $lozinkaHash = password_hash($lozinka, PASSWORD_BCRYPT);
            $razina = 0;

            $upitUnos = $konekcija->prepare(
                "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)"
            );
            $upitUnos->bind_param("ssssi", $ime, $prezime, $korisnickoIme, $lozinkaHash, $razina);

            if ($upitUnos->execute()) {
                $uspjeh = "Registracija uspješna. Sada se možete prijaviti na administracijskoj stranici.";
            } else {
                $greska = "Greška prilikom registracije. Pokušajte ponovno.";
            }
            $upitUnos->close();
        }
    }
}

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - debate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="site-header">
        <div class="logo-row">
            <a href="index.php" class="logo">
                <span class="logo-icon"></span>
                <span>debate</span>
            </a>
        </div>

        <nav class="site-nav">
            <ul>
                <li><a href="index.php">HOME</a></li>
                <li><a href="kategorija.php?kat=Mundo">MUNDO</a></li>
                <li><a href="kategorija.php?kat=Deporte">DEPORTE</a></li>
                <li><a href="administrator.php">ADMINISTRACIJA</a></li>
                <li><a href="unos.html">UNOS VIJESTI</a></li>
            </ul>
        </nav>
    </header>

    <main class="content">
        <div class="container">
            <div class="form-wrapper">

                <h1>Registracija korisnika</h1>

                <?php if ($greska !== ''): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($greska); ?></div>
                <?php endif; ?>

                <?php if ($uspjeh !== ''): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($uspjeh); ?></div>
                    <a class="back-link" href="administrator.php">&larr; Idi na prijavu</a>
                <?php else: ?>

                    <form class="news-form" action="registracija.php" method="post">

                        <div class="form-group">
                            <label for="ime">Ime</label>
                            <input type="text" id="ime" name="ime" value="<?php echo isset($_POST['ime']) ? htmlspecialchars($_POST['ime']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="prezime">Prezime</label>
                            <input type="text" id="prezime" name="prezime" value="<?php echo isset($_POST['prezime']) ? htmlspecialchars($_POST['prezime']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="korisnicko_ime">Korisničko ime</label>
                            <input type="text" id="korisnicko_ime" name="korisnicko_ime" value="<?php echo isset($_POST['korisnicko_ime']) ? htmlspecialchars($_POST['korisnicko_ime']) : ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="lozinka">Lozinka</label>
                            <input type="password" id="lozinka" name="lozinka" required>
                        </div>

                        <div class="form-group">
                            <label for="lozinka_potvrda">Potvrda lozinke</label>
                            <input type="password" id="lozinka_potvrda" name="lozinka_potvrda" required>
                        </div>

                        <div class="form-actions">
                            <button type="reset" class="btn">Poništi</button>
                            <button type="submit" class="btn btn-primary">Registriraj se</button>
                        </div>

                    </form>

                <?php endif; ?>

            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-content">
            <p>© Copyright EL DEBATE. Todos los derechos reservados.</p>
            <p>Autor: Luka Grdak | Kontakt: lgrdak@tvz.hr | Godina izrade: 2026.</p>
        </div>
    </footer>

</body>
</html>
