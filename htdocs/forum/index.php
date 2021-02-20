<?php
// Initialise a database connection
require_once('../../includes/db.php');

// Get the category list
$result_set = $conn->query('SELECT cat_name, cat_id FROM Category');
$categories = $result_set->fetch_all(MYSQLI_ASSOC);

// Get the post totals
$result_set = $conn->query('SELECT U_Count,P_Count FROM Totals');
$result = $result_set->fetch_assoc();
$posts = number_format($result['P_Count']);

require('top.php');
?>
<table width="650" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
<table width="99%" border =0><tr><td><font face="Verdana, Arial, Helvetica" size="1">
</font></td><td align=right><font face="Verdana, Arial, Helvetica" size="1">Total Posts : <?php echo $posts; ?></font></td></tr>
</table>
<div align="center"><center>

<table border="0" width="99%" cellspacing="2" cellpadding="0">
  <tr>
    <td align="center" bgcolor="#555555" width="30"><strong>&nbsp;</strong></td>
    <td align="center" bgcolor="#555555"><strong>
    <font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Forum</font></strong></td>
    <td align="center" bgcolor="#555555"><strong>
    <font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Posts</font></strong></td>
    <td align="center" bgcolor="#555555"><strong>
    <font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Last Post</font></strong></td>
    <td align="center" bgcolor="#555555"><strong>
    <font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Moderator</font></strong></td>
  </tr>
<?php
foreach ($categories as $category)
{
	// Display categories
	echo "<tr><td colspan=5 bgcolor='#888888'><font face='Verdana, Arial, Helvetica' size='2' color='#FFFFFF' size+1> <strong>{$category['cat_name']}</strong></font></td></tr>";

	// Get forums per category
	$result_set = $conn->query("SELECT Forum.Forum_ID, Forum.F_Name, Forum.F_Description, Forum.F_Cat, Forum.F_Count, Forum.F_Last_Post, Forum.F_Moderator, Users.User_Name FROM Users INNER JOIN Forum ON Users.ID = Forum.F_Moderator where Forum.F_Cat = {$category['cat_id']}");

	$forums = $result_set->fetch_all(MYSQLI_ASSOC);

	foreach ($forums as $forum)
	{
		echo "<tr>";
		echo "<td bgcolor='#444444'>&nbsp;</td>";
		echo "<td bgcolor='#444444'><font face='Verdana, Arial, Helvetica' size=2><a href='forum.php?forum_id={$forum['Forum_ID']}'><b>";
		echo "{$forum['F_Name']}</b></a><br>";
		echo "<font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>{$forum['F_Description']}</font></td>";
		echo "<td bgcolor='#444444' align='center' valign='top' ><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='2'>{$forum['F_Count']}</font></td>";
		echo "<td bgcolor='#444444' align='center' valign='top'><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='2'>{$forum['F_Last_Post']}</font></td>";
		echo "<td bgcolor='#444444' valign='top'><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='2'>{$forum['User_Name']}</font></td>";
		echo "</tr>";
	}
}
?>

  </table>

      <p align="center"> <font face="Verdana, Arial, Helvetica" size="3"><a href="index.php">Show
        All Forums</a> | <a href="#"> T&amp;Cs</a></font></p>

</center></div></td>
  </tr>
</table>
 </body></html>
