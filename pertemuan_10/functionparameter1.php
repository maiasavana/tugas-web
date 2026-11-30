<html>
    <head>
        <title>Variable</title>
    </head>
    <body>
        <?php
        function functionWithParameter($param) {
        echo "Param value: ".$param;
        }

        functionWithParameter(); //dipanggil tanpa parameter

        //error Warning: Missing argument 1 in call to
        functionWithParameter()
        ?>
    </body>
</html>