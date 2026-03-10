<?php  include 'system.php'; ?>

<html>
    <head>
        <title>luas lingkaran</title>
    </head>
    <body>
        <h1>jari-jari = <?= cek_data("jari"); ?></h1>
        <h1>hasil = <?= luas_lingkaran(cek_data("jari")); ?></h1>
        <hr>
        <form action="" method="get">
            <label>jari-jari</label>
            <input type="number" name="jari">
            <input type="submit" value="hasil">
        </form>
    </body>
</html>