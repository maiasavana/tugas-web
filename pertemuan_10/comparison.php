<html>
    <head>
        <title>Variable</title>
    </head>
    <body>
        <?php
        $x=100;
        $y="100";

        var_dump($x == $y);
        echo "<br>";
        var_dump($x === $y);
        echo "<br>";
        var_dump($x != $y);
        echo "<br>";
        var_dump($x !== $y);
        echo "<br>";
        ?>
    </body>
</html>