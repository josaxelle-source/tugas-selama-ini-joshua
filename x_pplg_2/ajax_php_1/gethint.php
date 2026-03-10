<?php   
// Array with names
$a[] = "Aeritz";
$a[] = "aprillana";
$a[] = "ahmad faruk";
$a[] = "caroline";
$a[] = "dave";
$a[] = "dennis";
$a[] = "dharma";
$a[] = "devin";
$a[] = "felix";
$a[] = "fenny";
$a[] = "forbe";
$a[] = "gabriel";
$a[] = "gerald";
$a[] = "jo calvin";
$a[] = "john";
$a[] = "jordan";
$a[] = "joshua";
$a[] = "juan";
$a[] = "keylin";
$a[] = "loevieko";
$a[] = "marvel";
$a[] = "moshe";
$a[] = "nathan";
$a[] = "nikolas";
$a[] = "nur";
$a[] = "puspita";
$a[] = "quin";
$a[] = "radhit";
$a[] = "ryo";
$a[] = "regina";
$a[] = "reynard";
$a[] = "samuel";
$a[] = "valentino";
$a[] = "zanvil";
                                                                                                                                                                              
// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;
?>