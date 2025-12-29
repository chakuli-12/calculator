
<?php
$c="";
$n="";
$v="";
$msg="";
if(isset($_REQUEST["btn"]))
{
$c= $_REQUEST["num1"];
$y= $_REQUEST["num2"];
}
if(isset($_REQUEST["btn"]))
{
   $c= $_REQUEST["num1"];
   $y= $_REQUEST["num2"];
   $v= $c/$y;
   echo $v; 
   $v="<font color='red'><b>frequency of wave is ".$v."</b></font>";
}

include("header.html");
include("calculation1.html");
include("footer.html"); 
?>