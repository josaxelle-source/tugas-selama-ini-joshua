<?php include 'proses.php'; 
if(cek_data_get("status") == "imigran"){    
    echo "
    <script>
    alert('JANGAN MASUK MPRUY, LU ILLEGAL MPRUY!!');
    </script>
    ";
}
?>
<html>
<head>
    <title>login dan register menggunakan mysql</title>
</head>
<body>
    <h1>Login</h1>
<form action="" method="post">
    <label>Username</label>
    <input type="text" name="user">
    <br>
    <label>Password</label>
    <input type="password" name="pass">
    <br>
    <input type="submit" name="dor" value="Login">
</form>
<p>TIDAK PUNYA AKUN GENGS??<a href="register.php">daftar dulu gengsss</p>    
</body>
</html>