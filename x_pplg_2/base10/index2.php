<?php  include 'system.php'; ?>

<html>  
    <head>  
        <title>persegi</title>
    </head>
    <body>  
        <h1>sisi = <?= cek_data("sisi"); ?></h1>
        <h1>hasil = <?= luas_persegi(cek_data("sisi")); ?> </h1>
        <hr>
         <form action="" method="get">
            <label>sisi</label>
            <input type="number" name="sisi">
            <input type="submit" value="hasil">
        </form>
    </body>
</html>