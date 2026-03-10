<?php

include 'proses.php';

function hapus($data){
    $query = "DELETE FROM sayur WHERE nama = '$data'";
    mysqli_query(db(), $query);
}

hapus(cek_data("nama"));

?>
<script>
    alert("data telah di hapus!");
    location.href="index.php";
</script>
<?php


?>