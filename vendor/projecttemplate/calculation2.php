<?php
$h="";
$i="";
$c="";
$msg="";
if(isset($_REQUEST["btn"]))
{
$i= $_REQUEST["num"];
$i= $_REQUEST["num1"];
$c= $_REQUEST["num2"];
}
if(isset($_REQUEST["btn"]))
{

$h= $_REQUEST["num"];
$i= $_REQUEST["num1"];
$c= $_REQUEST["num2"];
$m=$h/8*(3.14*3.14)*$i*$c;
echo $c;
$c="<font color='red'><b>rotational content is ".$c."</b></font>";

} 
include("header.html");
include("calculation2.html");
include("footer.html");
?>