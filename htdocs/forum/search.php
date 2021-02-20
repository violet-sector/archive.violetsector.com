<?php
require('top.php');
?>
<form action="search2.php" method="get">
  <div align="left"><br>
    </div>
    <div align="left"></div>
    
  <table border="0" width="550" cellspacing="2" cellpadding="0">
    <tr> 
      <td bgcolor="#888888" align="right" valign=top width="50%"> <font face="Verdana, Arial, Helvetica" size='2'>Search 
        For : </td>
      <td bgcolor="#888888" align="left" valign=top width="50%"> <font face="Verdana, Arial, Helvetica" size='2'> 
        <input type="text" name="search_term" size="34">
        <br>
        <input type="radio" name="search_location" value="topics" checked>
        Search first posts<br>
        <input type="radio" name="search_location" value="replies">
        Search replies </font> </td>
    </tr>
    <tr>
      <td bgcolor="#888888" align="right" valign=top width="50%">&nbsp;</td>
      <td bgcolor="#888888" align="left" valign=top width="50%">
        <input type="submit" value="Search" name="submit">
      </td>
    </tr>
  </table>

    <div align="left"></div>
    
  <div align="left"> </div>
  </form>
