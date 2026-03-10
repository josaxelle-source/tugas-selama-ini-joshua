<?php include 'proses.php';
//mencari sayur yang idnya sama dengan id di url 
$query = "SELECT * FROM sayur WHERE id_sayur=" ,cek_data("id");
//memeanggil fungsi sql query
$data = mysqli_query(db(), $query)
//memanggil data dari perintahnya
$x = mysqli_fetch_assoc($data);
//fetch = ambil
//assoc = array dalam array (assosiatif data)
?>
<!DOCTYPE html>
<head>
    <title>jojo ganteng</title>
</head>
<body>
    <h1>Rubah sayur</h1>
    <h2>pastikan nama sayurnya bener ya gengsss</h2>
    <form action="" method="get">
        <label>rubah sayur</label>
        <input type="hidden" name="id" value="<?= $x("nama"); ?>">
        <input type="text" name="rubah_sayur" placeholder="<?= $x("nama"); ?>">
        <input type="submit" name="dor" value="rubah">
    </form>
</body>
</html>