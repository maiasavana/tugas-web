<html>
    <head>
        <title>Variable</title>
    </head>
    <body>
        <?php
        function functionWithParameter($param = "Default Value") {
        echo "Param value: ".$param;
        }

        functionWithParameter(); //output -> Default Value

        functionWithParameter('New Value'); //output -> New Value
        ?>
    </body>
</html>