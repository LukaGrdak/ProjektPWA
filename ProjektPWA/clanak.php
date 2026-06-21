<?php

require_once "db.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$vijest = null;

if ($id > 0) {
    $upit = $konekcija->prepare(
        "SELECT id, datum, naslov, sazetak, tekst, slika, kategorija, arhiva
         FROM vijesti
         WHERE id = ?"
    );
    $upit->bind_param("i", $id);
    $upit->execute();
    $rezultat = $upit->get_result();
    $vijest = $rezultat->fetch_assoc();
    $upit->close();
}

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $vijest ? htmlspecialchars($vijest['naslov']) : 'Vijest nije pronađena'; ?> - debate</title>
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

            <?php if (!$vijest): ?>

                <div class="form-wrapper">
                    <h1>Vijest nije pronađena</h1>
                    <div class="result-box">
                        <p>Tražena vijest ne postoji ili je uklonjena iz baze.</p>
                    </div>
                    <a class="back-link" href="index.php">&larr; Povratak na naslovnu</a>
                </div>

            <?php else: ?>

                <p class="breadcrumb-category">
                    <a href="kategorija.php?kat=<?php echo urlencode($vijest['kategorija']); ?>"><?php echo strtoupper(htmlspecialchars($vijest['kategorija'])); ?></a>
                </p>

                <h1 class="article-title"><?php echo htmlspecialchars($vijest['naslov']); ?></h1>

                <?php if ($vijest['sazetak'] !== ''): ?>
                    <p class="article-subtitle"><?php echo htmlspecialchars($vijest['sazetak']); ?></p>
                <?php endif; ?>

                <p class="article-date"><span><?php echo htmlspecialchars($vijest['datum']); ?></span></p>

                <?php if ($vijest['slika'] !== ''): ?>
                    <img class="article-image" src="<?php echo htmlspecialchars($vijest['slika']); ?>" alt="<?php echo htmlspecialchars($vijest['naslov']); ?>">
                <?php endif; ?>

                <div class="article-body">
                    <?php
                    $odlomci = preg_split('/\r\n|\r|\n/', $vijest['tekst']);
                    foreach ($odlomci as $odlomak) {
                        $odlomak = trim($odlomak);
                        if ($odlomak !== '') {
                            echo '<p>' . htmlspecialchars($odlomak) . '</p>' . PHP_EOL;
                        }
                    }
                    ?>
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
