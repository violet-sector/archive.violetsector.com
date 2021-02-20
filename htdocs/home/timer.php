<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="refresh" content="60">
<script language="JavaScript">
<!--
//Pass variable to Javascript
var ticklength = 10800;
var runtime = 5333333;

//Function for timer
function timer()
{
runtime++;
	
//Show tick
tick=Math.floor(runtime/ticklength)
document.myForm.tick.value = tick;

secsleft = ((tick+1)*ticklength) - runtime;

//Show hours 
document.myForm.hours.value = Math.floor(secsleft/3600);

//Show minutes
document.myForm.minutes.value = Math.floor(secsleft/60) % 60;

//Show seconds
document.myForm.numberShown.value=secsleft % 60;

var counter = setTimeout("timer()", 1000) 
}
//-->
</script>
<link rel="stylesheet" href="/menu.css" type="text/css">
<style type="text/css">
<!--
.bottom {position: relative; bottom: -5px;}
.counter {  font-family: Arial, Helvetica, sans-serif; vertical-align:bottom; font-size: 10px; color: #FFFFFF; background-color: #000000; width: 20px; height: 14px; clear: none; float: none; text-align: center; border-style: none;}
.countert {  font-family: Arial, Helvetica, sans-serif; vertical-align:bottom; font-size: 10px; color: #FFFFFF; background-color: #000000; width: 24px; height: 14px; clear: none; float: none; text-align: center; border-style: none;}
-->
</style>
</head>
<body bgcolor="#000000" background="/newdesign/images/curvy-plain3_02.gif">
<form name="myForm" class="bottom">
<div align="center"><b><font face="Arial, Helvetica, sans-serif" size="1" class="whitetext">Current
turn: <input name="tick" type="text" size="2" class="countert" onfocus="document.myForm.imnothere.focus()">  Approximate time until next turn:</font></b><font size="2"><b><font size="2"><b><font face="Arial, Helvetica, sans-serif">
<input name="hours" type="text" size="2" class="counter" onfocus="document.myForm.imnothere.focus()">
</font><b class="whitetext">:</b> <font face="Arial, Helvetica, sans-serif">
<input name="minutes" type="text" size="2" class="counter" onfocus="document.myForm.imnothere.focus()">
</font><b class="whitetext">:</b></b></font><font face="Arial, Helvetica, sans-serif">
<input name="numberShown" type="text" size="2" class="counter" onfocus="document.myForm.imnothere.focus()">
</font></b></font>
<script language="JavaScript">
<!--
timer()
//-->
</script>
</form>
</div>
</body>
