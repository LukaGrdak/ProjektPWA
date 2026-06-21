<?php
session_start();
require_once "db.php";

$prijavaGreska = '';

if (isset($_POST['prijava'])) {
    $korisnickoIme = trim($_POST['korisnicko_ime']);
    $lozinka = $_POST['lozinka'];

    $upit = $konekcija->prepare("SELECT id, ime, prezime, korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?");
    $upit->bind_param("s", $korisnickoIme);
    $upit->execute();
    $rezultat = $upit->get_result();
    $korisnik = $rezultat->fetch_assoc();
    $upit->close();

    if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
        $_SESSION['korisnik_id'] = $korisnik['id'];
        $_SESSION['korisnik_ime'] = $korisnik['ime'];
        $_SESSION['korisnik_prezime'] = $korisnik['prezime'];
        $_SESSION['korisnicko_ime'] = $korisnik['korisnicko_ime'];
        $_SESSION['razina'] = $korisnik['razina'];
    } else {
        $prijavaGreska = "neispravno";
    }
}

if (isset($_GET['odjava'])) {
    session_unset();
    session_destroy();
    header("Location: administrator.php");
    exit;
}

$prijavljen = isset($_SESSION['korisnik_id']);
$jeAdmin = $prijavljen && (int) $_SESSION['razina'] === 1;

$poruka = '';
$tipPoruke = '';

if ($jeAdmin) {

    if (isset($_GET['obrisi'])) {
        $idZaBrisanje = (int) $_GET['obrisi'];

        $upitSlika = $konekcija->prepare("SELECT slika FROM vijesti WHERE id = ?");
        $upitSlika->bind_param("i", $idZaBrisanje);
        $upitSlika->execute();
        $rezSlika = $upitSlika->get_result()->fetch_assoc();
        $upitSlika->close();

        $upitBrisanje = $konekcija->prepare("DELETE FROM vijesti WHERE id = ?");
        $upitBrisanje->bind_param("i", $idZaBrisanje);

        if ($upitBrisanje->execute()) {
            if ($rezSlika && $rezSlika['slika'] !== '' && file_exists(__DIR__ . '/' . $rezSlika['slika'])) {
                unlink(__DIR__ . '/' . $rezSlika['slika']);
            }
            $poruka = "Vijest je uspješno obrisana.";
            $tipPoruke = "success";
        } else {
            $poruka = "Greška prilikom brisanja vijesti.";
            $tipPoruke = "error";
        }
        $upitBrisanje->close();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['uredi_id'])) {
        $idZaUredi = (int) $_POST['uredi_id'];
        $noviNaslov = trim($_POST['naslov']);
        $noviSazetak = trim($_POST['sazetak']);
        $noviTekst = trim($_POST['tekst']);
        $novaKategorija = trim($_POST['kategorija']);
        $novaArhiva = isset($_POST['arhiva']) ? 1 : 0;

        $upitUredi = $konekcija->prepare(
            "UPDATE vijesti SET naslov = ?, sazetak = ?, tekst = ?, kategorija = ?, arhiva = ? WHERE id = ?"
        );
        $upitUredi->bind_param("ssssii", $noviNaslov, $noviSazetak, $noviTekst, $novaKategorija, $novaArhiva, $idZaUredi);

        if ($upitUredi->execute()) {
            $poruka = "Vijest je uspješno ažurirana.";
            $tipPoruke = "success";
        } else {
            $poruka = "Greška prilikom ažuriranja vijesti.";
            $tipPoruke = "error";
        }
        $upitUredi->close();
    }

    $vijestZaUredi = null;
    if (isset($_GET['uredi'])) {
        $idUredi = (int) $_GET['uredi'];
        $upitJedan = $konekcija->prepare("SELECT * FROM vijesti WHERE id = ?");
        $upitJedan->bind_param("i", $idUredi);
        $upitJedan->execute();
        $vijestZaUredi = $upitJedan->get_result()->fetch_assoc();
        $upitJedan->close();
    }

    $sveVijesti = $konekcija->query("SELECT * FROM vijesti ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
}

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracija - debate</title>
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
                <li><a href="administrator.php" class="active">ADMINISTRACIJA</a></li>
                <li><a href="unos.html">UNOS VIJESTI</a></li>
            </ul>
        </nav>
    </header>

    <main class="content">
        <div class="container">

            <?php if (!$prijavljen): ?>

                <h2 class="section-title"><span class="dots"></span>PRIJAVA</h2>

                <div class="form-wrapper">

                    <?php if ($prijavaGreska === 'neispravno'): ?>
                        <div class="alert alert-error">
                            Neispravno korisničko ime i/ili lozinka. Ako još nemate korisnički račun, prvo se morate registrirati.
                        </div>
                        <p style="margin-bottom: 20px;">
                            <a class="back-link" href="registracija.php">Idi na formu za registraciju</a>
                        </p>
                    <?php endif; ?>

                    <form class="news-form" action="administrator.php" method="post">

                        <div class="form-group">
                            <label for="korisnicko_ime">Korisničko ime</label>
                            <input type="text" id="korisnicko_ime" name="korisnicko_ime" required>
                        </div>

                        <div class="form-group">
                            <label for="lozinka">Lozinka</label>
                            <input type="password" id="lozinka" name="lozinka" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="prijava" value="1" class="btn btn-primary">Prijavi se</button>
                        </div>

                    </form>

                </div>

            <?php elseif (!$jeAdmin): ?>

                <h2 class="section-title"><span class="dots"></span>PRISTUP ODBIJEN</h2>

                <div class="form-wrapper">
                    <div class="alert alert-error">
                        Bok, <?php echo htmlspecialchars($_SESSION['korisnik_ime']); ?> <?php echo htmlspecialchars($_SESSION['korisnik_prezime']); ?>. Nemate administratorska prava za pristup ovoj stranici.
                    </div>
                    <a class="back-link" href="administrator.php?odjava=1">Odjava</a>
                </div>

            <?php else: ?>

                <h2 class="section-title"><span class="dots"></span>ADMINISTRACIJA VIJESTI</h2>

                <p style="margin-bottom: 20px; font-family: Arial, sans-serif; font-size: 0.9rem;">
                    Prijavljeni ste kao <strong><?php echo htmlspecialchars($_SESSION['korisnik_ime']); ?> <?php echo htmlspecialchars($_SESSION['korisnik_prezime']); ?></strong>
                    (<?php echo htmlspecialchars($_SESSION['korisnicko_ime']); ?>) &nbsp;|&nbsp;
                    <a class="back-link" href="administrator.php?odjava=1">Odjava</a>
                </p>

                <?php if ($poruka !== ''): ?>
                    <div class="alert alert-<?php echo $tipPoruke; ?>"><?php echo htmlspecialchars($poruka); ?></div>
                <?php endif; ?>

                <?php if ($vijestZaUredi): ?>

                    <div class="form-wrapper">
                        <h1>Uredi vijest #<?php echo $vijestZaUredi['id']; ?></h1>

                        <form class="news-form" action="administrator.php" method="post">
                            <input type="hidden" name="uredi_id" value="<?php echo $vijestZaUredi['id']; ?>">

                            <div class="form-group">
                                <label for="naslov">Naslov vjesti</label>
                                <input type="text" id="naslov" name="naslov" value="<?php echo htmlspecialchars($vijestZaUredi['naslov']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="sazetak">Kratki sadržaj vjesti (do 50 znakova)</label>
                                <textarea id="sazetak" name="sazetak" class="short-text" maxlength="50" required><?php echo htmlspecialchars($vijestZaUredi['sazetak']); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="tekst">Sadržaj vjesti</label>
                                <textarea id="tekst" name="tekst" class="long-text" required><?php echo htmlspecialchars($vijestZaUredi['tekst']); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="kategorija">Kategorija vjesti</label>
                                <select id="kategorija" name="kategorija">
                                    <option value="Mundo" <?php echo $vijestZaUredi['kategorija'] === 'Mundo' ? 'selected' : ''; ?>>Mundo</option>
                                    <option value="Deporte" <?php echo $vijestZaUredi['kategorija'] === 'Deporte' ? 'selected' : ''; ?>>Deporte</option>
                                </select>
                            </div>

                            <div class="form-group checkbox-group">
                                <input type="checkbox" id="arhiva" name="arhiva" value="da" <?php echo $vijestZaUredi['arhiva'] == 1 ? 'checked' : ''; ?>>
                                <label for="arhiva">Spremiti u arhivu:</label>
                            </div>

                            <div class="form-actions">
                                <a href="administrator.php" class="btn">Odustani</a>
                                <button type="submit" class="btn btn-primary">Spremi izmjene</button>
                            </div>
                        </form>
                    </div>

                <?php endif; ?>

                <div class="admin-table-wrapper">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Slika</th>
                                <th>Naslov</th>
                                <th>Kategorija</th>
                                <th>Datum</th>
                                <th>Status</th>
                                <th>Akcije</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($sveVijesti) === 0): ?>
                                <tr>
                                    <td colspan="7">Trenutno nema unesenih vijesti u bazi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($sveVijesti as $v): ?>
                                    <tr>
                                        <td><?php echo $v['id']; ?></td>
                                        <td>
                                            <?php if ($v['slika'] !== ''): ?>
                                                <img class="thumb-small" src="<?php echo htmlspecialchars($v['slika']); ?>" alt="">
                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($v['naslov']); ?></td>
                                        <td><?php echo htmlspecialchars($v['kategorija']); ?></td>
                                        <td><?php echo htmlspecialchars($v['datum']); ?></td>
                                        <td>
                                            <?php if ($v['arhiva'] == 1): ?>
                                                <span class="badge badge-archived">Arhivirano</span>
                                            <?php else: ?>
                                                <span class="badge badge-active">Objavljeno</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="col-actions">
                                                <a class="btn btn-small" href="clanak.php?id=<?php echo $v['id']; ?>">Pregled</a>
                                                <a class="btn btn-small" href="administrator.php?uredi=<?php echo $v['id']; ?>">Uredi</a>
                                                <a class="btn btn-small btn-danger" href="administrator.php?obrisi=<?php echo $v['id']; ?>" onclick="return confirm('Jeste li sigurni da želite obrisati ovu vijest?');">Obriši</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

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
