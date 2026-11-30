<html>
    <head>
        <title>Variable</title>
    </head>
    <body>
        <?php
        $x = true;
        $y = false;

        var_dump( $x and $y ); // output false
        var_dump( $x or $y ); // output true
        var_dump( $x xor $y ); // output true
        var_dump( $x && $y ); // output false
        var_dump( $x || $y ); // output true
        var_dump( !$x ); //output false
        var_dump( !$y ); //output true
        ?>
    </body>
</html>