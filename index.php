<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Jacquard+12&family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="topbar">
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="about.php">About</a>
        <a href="">Services</a>
        <a href="">Contact</a>
    </div>
    <div class="kirby"></div>

    <div class="container">
    <?php
    $x = "1";
    $y = "2";
    $z = "3";
    $sentence = "This is a sentence.";

    echo "$x<br>";
    echo "$y<br>";
    echo "$z<br>";

    function hello() {
        global $x, $y, $z, $sentence;
        $xyz = $x + $y + $z;
        $x++;
        $example = "fljskakjsklngsu";

        echo 'Hello check this out there are apprx '. $y + $z .' numbers.<br>';

        echo "$example<br><br>";
        echo "$xyz<br>";
    }

    hello();
    echo "<br>";
    hello();
    echo "<br>";
    hello();
    echo "<br>";
    $lyc = "Hello World!";
    echo str_replace("World", "Jordan", $lyc);
    echo "<br>";
    echo trim($lyc);
    echo "<br>";

    ?>
    <div class="bottomde">09.04.25</div>
    </div>



    <div class="bottomline">This was made by Jordan.</div>

</body>
</html>