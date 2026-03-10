<?php
function cek_data($data){  
    //isset = cek apakah datanya sudah di cek 
    if(isset($_GET[$data]) == true){
        // NULL = data yang di kirim kosong    
        if($_GET[$data] == NULL){  
            return 0;
        }else{ 
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}  

function luas_segitiga($alas, $tinggi){   
    return 0.5 * cek_data($alas) * cek_data($tinggi);
}

function luas_persegi($sisi){
    return $sisi * $sisi;
}

function luas_lingkaran($jari){
    $pi = 3.14;
    return $pi * $jari * $jari;
}

?>