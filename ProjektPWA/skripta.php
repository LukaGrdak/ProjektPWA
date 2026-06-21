<?php

require_once "db.php";

$naslov        = isset($_POST['naslov']) ? trim($_POST['naslov']) : '';
$kratkiSadrzaj = isset($_POST['kratki_sadrzaj']) ? trim($_POST['kratki_sadrzaj']) : '';
$sadrzaj       = isset($_POST['sadrzaj']) ? trim($_POST['sadrzaj']) : '';
$kategorija    = isset($_POST['kategorija']) ? trim($_POST['kategorija']) : '';
$arhiva        = isset($_POST['arhiva']) ? 1 : 0;
$datumUnosa    = date("d.m.Y. H:i");

$greska = '';
$spremljeno = false;
$slikaPutanja = '';

if ($naslov === '' || $sadrzaj === '') {
    $greska = "Naslov i sadržaj vijesti su obavezna polja.";
} else {

    if (isset($_FILES['slika']) && $_FILES['slika']['error'] === UPLOAD_ERR_OK) {
        $dozvoljeniTipovi = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $tipDatoteke = mime_content_type($_FILES['slika']['tmp_name']);

        if (in_array($tipDatoteke, $dozvoljeniTipovi)) {
            $uploadDir = __DIR__ . '/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ekstenzija = pathinfo($_FILES['slika']['name'], PATHINFO_EXTENSION);
            $noviNaziv  = uniqid('vijest_') . '.' . $ekstenzija;
            $odrediste  = $uploadDir . $noviNaziv;

            if (move_uploaded_file($_FILES['slika']['tmp_name'], $odrediste)) {
                $slikaPutanja = 'uploads/' . $noviNaziv;
            }
        }
    }

    $upit = $konekcija->prepare(
        "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $upit->bind_param("ssssssi", $datumUnosa, $naslov, $kratkiSadrzaj, $sadrzaj, $slikaPutanja, $kategorija, $arhiva);

    if ($upit->execute()) {
        $spremljeno = true;
    } else {
        $greska = "Greška prilikom spremanja u bazu: " . $konekcija->error;
    }

    $upit->close();
}

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $naslov !== '' ? htmlspecialchars($naslov) : 'Prikaz vijesti'; ?> - debate</title>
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

    <main class="article">
        <div class="article-wrapper">

            <?php if ($greska !== ''): ?>

                <div class="form-wrapper">
                    <h1>Greška</h1>
                    <div class="result-box">
                        <p><?php echo htmlspecialchars($greska); ?></p>
                    </div>
                    <a class="back-link" href="unos.html">&larr; Povratak na formu za unos</a>
                </div>

            <?php else: ?>

                <p class="breadcrumb-category">
                    <a href="kategorija.php?kat=<?php echo urlencode($kategorija); ?>"><?php echo strtoupper(htmlspecialchars($kategorija)); ?></a>
                </p>

                <h1 class="article-title"><?php echo htmlspecialchars($naslov); ?></h1>

                <?php if ($kratkiSadrzaj !== ''): ?>
                    <p class="article-subtitle"><?php echo htmlspecialchars($kratkiSadrzaj); ?></p>
                <?php endif; ?>

                <p class="article-date"><span><?php echo htmlspecialchars($datumUnosa); ?></span></p>

                <?php if ($slikaPutanja !== ''): ?>
                    <img class="article-image" src="<?php echo htmlspecialchars($slikaPutanja); ?>" alt="<?php echo htmlspecialchars($naslov); ?>">
                <?php endif; ?>

                <div class="article-body">
                    <?php
                    $odlomci = preg_split('/\r\n|\r|\n/', $sadrzaj);
                    foreach ($odlomci as $odlomak) {
                        $odlomak = trim($odlomak);
                        if ($odlomak !== '') {
                            echo '<p>' . htmlspecialchars($odlomak) . '</p>' . PHP_EOL;
                        }
                    }
                    ?>
                </div>

                <div class="result-box">
                    <p><strong>Vijest je uspješno spremljena u bazu.</strong></p>
                    <p><strong>Kategorija:</strong> <?php echo htmlspecialchars($kategorija); ?></p>
                    <p><strong>Spremljeno u arhivu:</strong> <?php echo $arhiva ? 'Da (vijest se neće prikazivati na stranici)' : 'Ne'; ?></p>
                </div>

                <a class="back-link" href="unos.html">&larr; Unesi novu vijest</a>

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
