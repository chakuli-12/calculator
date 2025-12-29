<?php 
$u="";
$n="";
$m="";
$msg="";
if(isset($_REQUEST["btn"]))
{
$u= $_REQUEST["num"];
$n= $_REQUEST["num1"];
}
if(isset($_REQUEST["btn"]))
{
   $u= $_REQUEST["num"];
   $n= $_REQUEST["num1"];
   $m=$u*$n;
   $msg="<font color='red'><b>DIPOLE Movement is ".$m."</b></font>";
}


include("header.html");
include("calculation.html");
include("footer.html"); 
?>