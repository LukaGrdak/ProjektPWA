<?php

require_once "db.php";

function dohvatiVijesti($konekcija, $kategorija, $limit = 4) {
    $upit = $konekcija->prepare(
        "SELECT id, datum, naslov, sazetak, slika, kategorija
         FROM vijesti
         WHERE kategorija = ? AND arhiva = 0
         ORDER BY id DESC
         LIMIT ?"
    );
    $upit->bind_param("si", $kategorija, $limit);
    $upit->execute();
    $rezultat = $upit->get_result();
    $vijesti = $rezultat->fetch_all(MYSQLI_ASSOC);
    $upit->close();
    return $vijesti;
}

$mundoVijesti   = dohvatiVijesti($konekcija, "Mundo");
$deporteVijesti = dohvatiVijesti($konekcija, "Deporte");

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>debate - Naslovna stranica</title>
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

            <h2 class="section-title"><span class="dots"></span>MUNDO</h2>
            <div class="news-grid">

                <?php if (count($mundoVijesti) === 0): ?>
                    <p>Trenutno nema objavljenih vijesti u ovoj kategoriji.</p>
                <?php else: ?>
                    <?php foreach ($mundoVijesti as $vijest): ?>
                        <article class="news-card">
                            <?php if ($vijest['slika'] !== ''): ?>
                                <img class="thumb" src="<?php echo htmlspecialchars($vijest['slika']); ?>" alt="<?php echo htmlspecialchars($vijest['naslov']); ?>">
                            <?php else: ?>
                                <img class="thumb" src="img/placeholder.jpg" alt="<?php echo htmlspecialchars($vijest['naslov']); ?>">
                            <?php endif; ?>
                            <span class="category"><?php echo htmlspecialchars($vijest['kategorija']); ?></span>
                            <h3><a href="clanak.php?id=<?php echo $vijest['id']; ?>"><?php echo htmlspecialchars($vijest['naslov']); ?></a></h3>
                            <p class="meta"><?php echo htmlspecialchars($vijest['datum']); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <hr class="section-divider">

            <h2 class="section-title"><span class="dots"></span>DEPORTE</h2>
            <div class="news-grid">

                <?php if (count($deporteVijesti) === 0): ?>
                    <p>Trenutno nema objavljenih vijesti u ovoj kategoriji.</p>
                <?php else: ?>
                    <?php foreach ($deporteVijesti as $vijest): ?>
                        <article class="news-card">
                            <?php if ($vijest['slika'] !== ''): ?>
                                <img class="thumb" src="<?php echo htmlspecialchars($vijest['slika']); ?>" alt="<?php echo htmlspecialchars($vijest['naslov']); ?>">
                            <?php else: ?>
                                <img class="thumb" src="img/placeholder.jpg" alt="<?php echo htmlspecialchars($vijest['naslov']); ?>">
                            <?php endif; ?>
                            <span class="category"><?php echo htmlspecialchars($vijest['kategorija']); ?></span>
                            <h3><a href="clanak.php?id=<?php echo $vijest['id']; ?>"><?php echo htmlspecialchars($vijest['naslov']); ?></a></h3>
                            <p class="meta"><?php echo htmlspecialchars($vijest['datum']); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <hr class="section-divider">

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
