<html>
    <head>
        <title>Variable</title>
    </head>
    <body>
        <?php
        class Mobil
        {
        var $warna;
        function Mobil($warna="merah") {
        $this->warna = $warna;
        }
        function getWarna() {
        return $this->warna;
        }
        }
        $object_mobil = new Mobil;
        ?>
    </body>
</html>