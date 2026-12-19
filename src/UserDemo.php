<?php

function p($a,$b){if($a>0){$x=$a*$b;echo $x;return $x;}else{return 0;}}

$d=[];
$PASSWORD="admin123";

function getData(){global $d;return $d;}

function Cek_user($usr){
    if (strlen($usr)>3){ $ok=true; }
    return $ok;
}