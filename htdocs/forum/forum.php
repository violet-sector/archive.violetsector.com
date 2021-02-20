<?php
// Initialise a database connection
require_once('../../includes/db.php');

// Get the request forum ID or default to chit chat forum
$forum_id = $_GET['forum_id'] ?? '2';
$page = $_GET['page'] ?? '1';

// Check every character in the submitted string is a decimal digit
if (ctype_digit($forum_id) !== true || ctype_digit($page) !== true)
{
	die('Inputted data was not numeric');
}

// Return the input as an integer
$forum_id = intval($forum_id);
$page = intval($page);
$topics_per_page = 100;

// Get the forum's title
$result_set = $conn->query("SELECT F_Name FROM Forum WHERE Forum_ID = $forum_id");
$forum_title = $result_set->fetch_assoc();
if (empty($forum_title))
{
	die('Selected forum does not exist');
}

// Count number of topics
$result_set = $conn->query("SELECT COUNT(*) FROM Topics WHERE Forum_ID = $forum_id");
$result = $result_set->fetch_row();
$total_topics = $result[0];

// Calculate how many pages there are
$total_pages = ceil($total_topics / $topics_per_page);

// Check the requested page is valid
if ($total_pages < $page)
{
	$page = $total_pages;
}

// Calculate offset
$offset = (($page - 1) * $topics_per_page);

// Get the topic list
$result_set = $conn->query("SELECT Topics.T_Status, Topics.T_Sticky, Topics.Forum_ID, Topics.Topic_ID, Topics.T_subject,Topics.T_Mail, Topics.T_Originator, Topics.T_Replies, 
Topics.T_Last_Post, IFNULL(Users.User_Name, 'Former Player') AS User_Name FROM Users RIGHT OUTER JOIN Topics ON Users.ID = Topics.T_Originator 
where Topics.Forum_ID = $forum_id order by Topics.T_Sticky DESC, Topics.T_Last_Post DESC LIMIT $offset, $topics_per_page");
$topics = $result_set->fetch_all(MYSQLI_ASSOC);

require('top.php');
?>
<table width="650" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td>
<font face="Verdana, Arial, Helvetica" size="3"><br>
      <a href="/forum/forum.php?forum_id=<?=$forum_id?>"><?=$forum_title['F_Name']?></a>
      &nbsp;&nbsp;&nbsp;&nbsp;<small>From the last [60] Days</small> <br>
      <center>Post New Topic</center>

<table align=center border="0" width="650" cellspacing="2" cellpadding="0">
  <tr>
    <td align="center" bgcolor="#555555">&nbsp;</td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Topic</font></strong></td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Author</font></strong></td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Replies</font></strong></td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Last Post</font></strong></td>
  </tr>
<?php
// Report if there are no topics in the forum
if (empty($topics))
{
	echo "<tr><td collspan=5>No Topics Found</td></tr>";
}

else
{
	foreach ($topics as $topic)
	{
		$topic['T_subject'] = str_ireplace($find, $replace, $topic['T_subject']);
		echo "<tr>";

		// Display whether the topic is locked or not
		if ($topic['T_Status'] != false)
		{
			echo "<td bgcolor='#444444' align='center'><a href='topic.php?topic_id={$topic['Topic_ID']}&forum_id=$forum_id'><img src='old_T.gif' alt='' border=0></a></td>";
		}
		else
		{
			echo "<td bgcolor='#444444' align='center'><a href='topic.php?topic_id={$topic['Topic_ID']}&forum_id=$forum_id'><img src='no_T.gif' alt='Thread Closed' border=0></a></td>";
		}

		// Display the topic subject
		echo "<td bgcolor='#444444'><b><font face='Verdana, Arial, Helvetica' size='2'><a href='topic.php?topic_id={$topic['Topic_ID']}&forum_id=$forum_id'>";
		echo "{$topic['T_subject']}</a>&nbsp;</font></b>";

		// Display whether it's a sticky topic or not
		if ($topic['T_Sticky'] > 0)
		{
			echo "<font size=1 color=red>sticky<font>";
		}
		echo "</td>";

		// Display topic starter
		$topic['User_Name'] = htmlentities($topic['User_Name'], ENT_QUOTES, 'UTF-8');
		echo "<td bgcolor='#444444' valign='top' align='center'><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='2'>{$topic['User_Name']}</font></td>";

		// Display numer of replies
		echo "<td bgcolor='#444444' valign='top' align='center'><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='2'>{$topic['T_Replies']}</font></td>";

		// Display date of last post
		echo "<td bgcolor='#444444' valign='top' align='center'><font face='Verdana, Arial, Helvetica' color='#FFFFFF' size='1'>{$topic['T_Last_Post']}</font></td></tr>";
	}
}
?>

  </table>
<?php
for ($i = 1; $i < $total_pages; $i++)
{
	echo "<a href='forum.php?page=$i&forum_id=$forum_id'>$i | </a>";
}
?>
      <p align="center"> <font face="Verdana, Arial, Helvetica" size="3"><a href="index.php">Show All Forums</a></font></p>
	</td>
  </tr>
</table>
 </body></html>
