<?php
$h="";
$i="";
$m="";
$msg="";
if(isset($_REQUEST["btn"]))
{
$i= $_REQUEST["num"];
$i= $_REQUEST["num1"];
}
if(isset($_REQUEST["btn"]))
{

$h= $_REQUEST["num"];
$i= $_REQUEST["num1"];
$m=($h*$i)/($h+$i);
echo $m;
$m="<font color='red'><b>energy of rotation".$m."</b></font>";

} 
include("header.html");
include("calculation3.html");
include("footer.html");
?>