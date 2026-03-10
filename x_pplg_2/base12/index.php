<?php include 'proses.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Sayur</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap');

* {
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #0f0f14, #1a1a24);
    margin: 0;
    padding: 40px 20px;
    color: #eaeaf0;
}

/* Title */
h1 {
    text-align: center;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 30px;
    background: linear-gradient(90deg, #a78bfa, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Container */
.container {
    max-width: 760px;
    margin: auto;
    padding: 30px;
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(14px);
    border-radius: 18px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    border: 1px solid rgba(255, 255, 255, 0.08);
}

/* Form */
form {
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    color: #c7c7ff;
}

input[type="text"] {
    width: 70%;
    padding: 12px 14px;
    border-radius: 10px;
    border: none;
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
    font-size: 14px;
    transition: 0.3s;
}

input[type="text"]::placeholder {
    color: #aaa;
}

input[type="text"]:focus {
    outline: none;
    box-shadow: 0 0 0 2px #a78bfa;
    background: rgba(255, 255, 255, 0.12);
}

/* Buttons */
input[type="submit"],
button {
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s ease;
}

input[type="submit"] {
    background: linear-gradient(135deg, #a78bfa, #f472b6);
    color: #0f0f14;
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(167, 139, 250, 0.4);
}

button {
    background: transparent;
    color: #c7c7ff;
    border: 1px solid rgba(199, 199, 255, 0.3);
}

button:hover {
    background: rgba(199, 199, 255, 0.15);
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 14px;
    overflow: hidden;
}

table th {
    background: rgba(255, 255, 255, 0.08);
    color: #c7c7ff;
    font-weight: 600;
    padding: 14px;
    font-size: 14px;
}

table td {
    padding: 14px;
    text-align: center;
    font-size: 14px;
    color: #eaeaf0;
}

table tr {
    background: rgba(255, 255, 255, 0.03);
    transition: 0.25s;
}

table tr:hover {
    background: rgba(167, 139, 250, 0.15);
}

/* Action Links */
a {
    text-decoration: none;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.25s;
}

/* Edit */
.rubah {
    background: rgba(167, 139, 250, 0.2);
    color: #c7c7ff;
}

.rubah:hover {
    background: #a78bfa;
    color: #0f0f14;
}

/* Delete */
.hapus {
    background: rgba(244, 114, 182, 0.2);
    color: #fbcfe8;
}

.hapus:hover {
    background: #f472b6;
    color: #0f0f14;
}

/* Divider */
hr {
    margin: 30px 0;
    border: none;
    height: 1px;
    background: linear-gradient(
        to right,
        transparent,
        rgba(255, 255, 255, 0.3),
        transparent
    );
}
</style>
</head>
<body>

<div class="container">
    <h1>Tambah Sayur</h1>

    <form action="" method="get">
        <label>Sayur :</label><br><br>
        <input type="text" name="sayur" required>
        <input type="submit" name="dor" value="Tambah">
    </form>

    <a href="index.php">
        <button>Refresh</button>
    </a>

    <hr>

    <h1>Daftar Sayur</h1>

    <?php $num = 1; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Sayur</th>
            <th colspan="2">Aksi</th>
        </tr>

        <?php foreach(tampil() as $data){ ?>
        <tr>
            <td><?= $num; ?></td>
            <td><?= $data['NAMA']; ?></td>
            <td>
                <a class="hapus" href="hapus.php?id=<?= $data['id_sayur']; ?>">Hapus</a>
            </td>
            <td>
                <a class="rubah" href="rubah.php?id=<?= $data['id_sayur']; ?>">Rubah</a>
            </td>
        </tr>
        <?php $num++; } ?>
    </table>
</div>

</body>
</html>