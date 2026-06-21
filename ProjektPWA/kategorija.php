<?php

require_once "db.php";

$kategorija = isset($_GET['kat']) ? trim($_GET['kat']) : '';

$vijesti = [];

if ($kategorija !== '') {
    $upit = $konekcija->prepare(
        "SELECT id, datum, naslov, sazetak, slika, kategorija
         FROM vijesti
         WHERE kategorija = ? AND arhiva = 0
         ORDER BY id DESC"
    );
    $upit->bind_param("s", $kategorija);
    $upit->execute();
    $rezultat = $upit->get_result();
    $vijesti = $rezultat->fetch_all(MYSQLI_ASSOC);
    $upit->close();
}

$konekcija->close();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $kategorija !== '' ? htmlspecialchars($kategorija) : 'Kategorija'; ?> - debate</title>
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
                <li><a href="kategorija.php?kat=Mundo" class="<?php echo $kategorija === 'Mundo' ? 'active' : ''; ?>">MUNDO</a></li>
                <li><a href="kategorija.php?kat=Deporte" class="<?php echo $kategorija === 'Deporte' ? 'active' : ''; ?>">DEPORTE</a></li>
                <li><a href="administrator.php">ADMINISTRACIJA</a></li>
                <li><a href="unos.html">UNOS VIJESTI</a></li>
            </ul>
        </nav>
    </header>

    <main class="content">
        <div class="container">

            <h2 class="section-title"><span class="dots"></span><?php echo $kategorija !== '' ? htmlspecialchars(strtoupper($kategorija)) : 'KATEGORIJA'; ?></h2>

            <div class="news-grid">

                <?php if ($kategorija === ''): ?>
                    <p>Kategorija nije odabrana.</p>
                <?php elseif (count($vijesti) === 0): ?>
                    <p>Trenutno nema objavljenih vijesti u ovoj kategoriji.</p>
                <?php else: ?>
                    <?php foreach ($vijesti as $vijest): ?>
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
