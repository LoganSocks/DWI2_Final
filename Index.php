<!-- start php -->
<?php
// connect to the database using PDO
include 'Db.php';
$featured = $pdo->query('SELECT * FROM beats ORDER BY id DESC LIMIT 3')->fetchAll(PDO::FETCH_ASSOC);
?>
<!-- set it to htmml -->
<!DOCTYPE html>
<!-- set the language to english -->
<html lang="en">
<head>
    <!-- meta data for the browsers -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- title of the page -->
    <title>LGN Beats</title>
    <!-- link to the css -->
    <link rel="stylesheet" href="Main.css">
</head>
<body>
<header>
    <!-- creates the logo -->
    <a href="Index.php" class="logo">LGN<span>Beats</span></a>
    <nav>
        <!-- link to this page -->
        <a href="Index.php" class="active">Home</a>
        <!-- link to the beats page -->
        <a href="Beats.php">Beats</a>
        <!-- link to the about page -->
        <a href="About.php">About</a>
        <!-- link to the contact page -->
        <a href="Contact.php">Contact</a>
    </nav>
</header>
<main>
    <!-- section for the hero banner -->
    <section class="hero">
        <!-- heading -->
        <h1>Beats with soul. Drums that knock.</h1>
        <!-- text under the heading -->
        <p>Browse and license original.</p>
        <!-- button to go to the beats page -->
        <a href="Beats.php" class="button">Browse beats</a>
    </section>
    <!-- section for the featured beats -->
    <h2>Featured beats</h2>
    <!-- grid for the featured beats -->
    <div class="grid">
        <!-- card for each featured beat -->
        <?php foreach ($featured as $beat): ?>
            <!-- content of the cards -->
            <div class="card">
                <!-- image for the beat -->
                <div class="cover"><?php echo $beat['title'][0]; ?></div>
                <!-- title of the beat -->
                <h3><?php echo htmlspecialchars($beat['title']); ?></h3>
                <!-- bpm and key -->
                <p><?php echo $beat['bpm']; ?> BPM · <?php echo $beat['music_key']; ?></p>
                <!-- price of the beat -->
                <p class="price">$<?php echo $beat['price']; ?></p>
            </div>
        <!-- end of the card -->
        <?php endforeach; ?>
    </div>
</main>
<!-- footer -->
<footer>&copy; 2026 LGN Beats</footer>
<script src="Main.js"></script>
</body>
</html>