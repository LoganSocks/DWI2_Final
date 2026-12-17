<!-- start the php -->
<?php
// include the sql database
include 'Db.php';
// check if the fomr has been submitted
$sent = false;
// check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // insert the data into the messages table in the database
    $stmt = $pdo->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
    // insert the data from the form into the database
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['message']]);
    // change the sent variable to true so the message can be displayed
    $sent = true;
}
?>
<!-- set the doc to html -->
<!DOCTYPE html>
<!-- set the language to english -->
<html lang="en">
<head>
    <!-- meta data for the browsers -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- title for the page -->
    <title>Contact | LGN Beats</title>
    <!-- link to the css -->
    <link rel="stylesheet" href="Main.css">
</head>
<body>
<header>
    <!-- creates the logo -->
    <a href="Index.php" class="logo">LGN<span>Beats</span></a>
    <nav>
        <!-- link to index page -->
        <a href="Index.php">Home</a>
        <!-- link to the beats page -->
        <a href="Beats.php">Beats</a>
        <!-- link to the about page -->
        <a href="About.php">About</a>
        <!-- link to this page -->
        <a href="Contact.php" class="active">Contact</a>
    </nav>
</header>
<main>
    <!-- section for the actual contact form -->
    <section class="panel">
        <!-- heading -->
        <h1>Contact</h1>
        <!-- success message -->
        <?php if ($sent) echo '<p class="success">Message sent!</p>'; ?>
        <!-- form for contact info -->
        <form method="post" id="contact-form">
            <!-- label for the name input -->
            <label for="name">Name</label>
            <!-- input for the name -->
            <input type="text" id="name" name="name">
            <!-- label for the email input -->
            <label for="email">Email</label>
            <!-- input for the email -->
            <input type="email" id="email" name="email">
            <!-- label for the message text area -->
            <label for="message">Message</label>
            <!-- text area for the message -->
            <textarea id="message" name="message" rows="5"></textarea>
            <p id="error"></p>
            <!-- submit button -->
            <button type="submit">Send</button>
        </form>
    </section>
</main>
<!-- footer -->
<footer>&copy; 2026 LGN Beats</footer>
<!-- link to the javascript -->
<script src="Main.js"></script>
</body>
</html>