<!-- sets it to html -->
<!DOCTYPE html>
<!-- sets the language to english -->
<html lang="en">
<head>
    <!-- meta settings for the browsers -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- title of the page -->
    <title>Beats | LGN Beats</title>
    <!-- link to css -->
    <link rel="stylesheet" href="Main.css">
</head>
<body>
<header>
    <!-- makes the logo -->
    <a href="Index.php" class="logo">LGN<span>Beats</span></a>
    <nav>
        <!-- link to the index page -->
        <a href="Index.php">Home</a>
        <!-- link to this page -->
        <a href="Beats.php" class="active">Beats</a>
        <!-- link to the about page -->
        <a href="About.php">About</a>
        <!-- link to the contact page -->
        <a href="Contact.php">Contact</a>
    </nav>
</header>
<!-- main content of the page -->
<main>
    <!-- heading -->
    <h1>Beats</h1>
    <!-- this will hold the search paramaters -->
    <div class="catalog">
        <!-- this will hold the filters -->
        <aside class="filters">
            <!-- filter heading -->
            <h2>Filters</h2>
            <!-- label for the search field -->
            <label for="search">Search</label>
            <!-- input box for the search field -->
            <input type="text" id="search" placeholder="Title">
            <!-- label for the genre search -->
            <label for="genre">Genre</label>
            <!-- open the dropdown -->
            <select id="genre">
                <!-- default option -->
                <option value="">All genres</option>
                <!-- different genres to filter by -->
                <option>Boom Bap</option>
                <option>Trap</option>
                <option>R&amp;B</option>
                <option>Drill</option>
            </select>
            <!-- label for the bpm filters -->
            <label>BPM range</label>
            <!-- input boxes for the bpm filters -->
            <div class="bpm">
                <!-- min input fiels -->
                <input type="number" id="min-bpm" placeholder="Min">
                <!-- max input field -->
                <input type="number" id="max-bpm" placeholder="Max">
            </div>
            <!-- label for the key filter -->
            <label for="key">Key</label>
            <!-- dropdown for the key filter -->
            <select id="key">
                <!-- same thing as genre filter with one default and others to sort form -->
                <option value="">All keys</option>
                <option>C minor</option>
                <option>F major</option>
                <option>G minor</option>
                <option>A minor</option>
                <option>E minor</option>
            </select>
            <!-- button to apply filters -->
            <button id="apply">Apply</button>
        </aside>
        <!-- this is where the actual beats will be shown -->
        <div>
            <p id="count"></p>
            <!-- set it as grid since the beats will just be square cards -->
            <div class="grid" id="beats"></div>
        </div>
    </div>
</main>
<!-- footer -->
<footer>&copy; 2026 LGN Beats</footer>
<!-- gets the jquery library -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    // waits for everything to load before doing anything
$(document).ready(function () {
    // this will hold all of the beats
    var allBeats = [];
    // this function will show the beats
    function show(beats) {
        // clears the beats so new ones can be shown after filters are applied
        $('#beats').empty();
        // sets the text to show how many beats are found by gettibg the length of the beats array
        $('#count').text(beats.length + ' beats found');
        // loops through each beat
        $.each(beats, function (i, beat) {
            // creates a card for every beat
            var card = $('<div class="card">');
            // adds the cover box
            card.append($('<div class="cover">').text(beat.title.charAt(0)));
            // adds the title
            card.append($('<h3>').text(beat.title));
            // add the bpm and key
            card.append($('<p>').text(beat.bpm + ' BPM · ' + beat.music_key));
            // add the price
            card.append($('<p class="price">').text('$' + beat.price));
            // adds the card with all of the information
            $('#beats').append(card);
        });
    }
    // gets the beats from api.php
    $.getJSON('Api.php', function (data) {
        // store them in the variable created at the stsrt
        allBeats = data;
        // show all of the beats if no filters
        show(allBeats);
    });
    // this function will run the filters when the user clicks apply
    $('#apply').click(function () {
        // gets any input from the search bar
        var search = $('#search').val().toLowerCase();
        // gets any genre filters applied
        var genre = $('#genre').val();
        // gets any key filters applied
        var key = $('#key').val();
        // gets the min and max bpm filters applied
        var minBpm = parseInt($('#min-bpm').val()) || 0;
        var maxBpm = parseInt($('#max-bpm').val()) || 999;
        // applies the filters to the beats array and stores them in a new one
        var filtered = allBeats.filter(function (beat) {
            return beat.title.toLowerCase().includes(search)
                && (genre === '' || beat.genre === genre)
                && (key === '' || beat.music_key === key)
                && beat.bpm >= minBpm
                && beat.bpm <= maxBpm;
        });
        // shows the filteres beats
        show(filtered);
    });
});
</script>
<!-- link to the javascript file -->
<script src="Main.js"></script>
</body>
</html>