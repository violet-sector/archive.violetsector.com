<?php
// Initialise a database object
$conn = new mysqli();

// Set numbers to be returned as int, not string
$conn->init();
$conn->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, true);

// Connect to the database	
$conn->real_connect('xxx', 'xxx', 'XXX', xxx);
if ($conn->connect_errno)
{
	die('Connect Error (' . $conn->connect_errno . ') '. $conn->connect_error);
}

// Set the charset for the connection
$conn->set_charset('utf8mb4') or die('Could not set charset');

// Get the forum, topic ID and requested page or default to chit chat forum
$forum_id = $_GET['forum_id'] ?? 2;
$topic_id = $_GET['topic_id'] ?? 22288;

// Check every character in the submitted strings are decimal digits
if (ctype_digit($forum_id) !== true || ctype_digit($topic_id) !== true)
{
	die('Inputted data was not numeric');
}

// Return the input as an integer
$forum_id = intval($forum_id);
$topic_id = intval($topic_id);

// Get the forum's title
$result_set = $conn->query("SELECT F_Name FROM Forum WHERE Forum_ID = $forum_id");
$forum_title = $result_set->fetch_assoc();
if (empty($forum_title))
{
	die('Selected forum does not exist');
}
$forum_title = $forum_title['F_Name'];

$find = array ('http://www.tvsgames.com/tvs/forum/wink.gif', 
				'http://www.tvsgames.com/tvs/forum/sad.gif',
				'http://www.tvsgames.com/tvs/forum/tongue.gif',
				'http://www.tvsgames.com/tvs/forum/smile.gif');

$replace = array ('/forum/wink.gif', 
				'/forum/sad.gif',
				'/forum/tongue.gif',
				'/forum/smile.gif');

// Get the topic and first message
$result_set = $conn->query("SELECT IFNULL(Users.User_Name, 'Former Player') AS User_Name, IFNULL(Users.Side, 'None') AS Side, Users.ID, Topics.T_date, Topics.T_subject, Topics.T_Message, 
Topics.T_Originator, Topics.Topic_ID, Topics.T_Status, Topics.Forum_id, Users.Image, Users.Short_Description 
FROM Users RIGHT OUTER JOIN Topics ON Users.ID = Topics.T_Originator WHERE Topics.Topic_ID = $topic_id");
$topic = $result_set->fetch_assoc();
if (empty($topic))
{
	die('Selected topic does not exist');
}

// Get the replies from the database
$result_set = $conn->query("SELECT IFNull(Users.User_Name,'Former Player') AS User_Name, IFNull(Users.Side,'None') AS Side, Reply.Reply_ID, Reply.R_Posted_By, Reply.Topic_ID, 
Reply.R_Message, Reply.R_Posted, Users.Image, Users.Short_Description, Users.ID FROM Users RIGHT OUTER JOIN Reply ON Users.ID = Reply.R_Posted_By
where Topic_ID = $topic_id order by Reply.R_Posted;");
$replies = $result_set->fetch_all(MYSQLI_ASSOC);

require('top.php');
?>
<table width="650" border="0" cellspacing="0" cellpadding="0">
 <tr>
  <td>
   <table align="center" border="0" width="99%">
    <tr>
     <td width="33%" align="left">
      <font face="Verdana, Arial, Helvetica" size="2">
       <a href="index.php">Forums</a> |
       <a href="forum.php?forum_id=<?=$forum_id?>"><?=$forum_title?></a> |
       <?=str_ireplace($find, $replace, $topic['T_subject'])?><br>
      </font>
     </td>
     <td align="center" width="33%">
      <font face="Verdana, Arial, Helvetica" size="2">Thread Closed</font>
     </td>
     <td align="right" width="33%">
       <font face="Verdana, Arial, Helvetica" size="2">Send Topic To a Friend</font>
      </a>
     </td>
    </tr>
   </table>
   <table border="0" width="99%" cellspacing="2" cellpadding="3">
    <tr style="background-color: #555555; font-family: Verdana, Arial, Helvetica; font-size: 0.8em; color: #ffffff;">
     <th>Author</th>
     <th>Topic</th>
    </tr>
	<tr style="background-color: #444444; font-family: Verdana, Arial, Helvetica; font-size: 0.8em; color: #FFFFFF;">
	<td valign="top">
<?php
// Link to the topic starter's description if they have one
if (strlen($topic["Short_Description"]) > 0)
{
	echo "<a href=\"#\" onMouseDown=\"window.open('../description.php?id={$topic['ID']}','description','scrollbars=yes,width=300,height=150')\" style=\"text-decoration: none; color: #FFFFFF\"></a>";
}

// Print the topic starter's name and legion
echo "{$topic['User_Name']} <font size='1'>({$topic['Side']})</font>";

// Print the top starter's pilot image if they have one
if ($topic['Image'] == 1)
{
	// Encode the player name
	$player = urlencode($topic['User_Name']);
	echo "<br><img src='/pilotimages/{$player}.gif' width='29' height='29' border='0' alt=''>";
}

if (strlen($topic["Short_Description"]) > 0)
{
	echo "</a>";
}
?>
	</td>
	<td valign="top">
	<font size="1">Posted - 
<?php
echo "  {$topic['T_date']}</font><img src='edit.gif' alt='Edit Message' border='0' align='middle' hspace='6>";
echo "<hr noshade size='1'>";

// Escape and display the first post
$post = str_ireplace($find, $replace, $topic['T_Message']);
$post = nl2br($post);

echo "<p>$post</p></td></tr>";

// Escape and display the replies
$i = 0;

foreach($replies as $reply)
{
	$colour = ($i == 0) ? '#999999' : '#444444';

	echo "<tr><td bgcolor='$colour' valign='top'>";

	// Link to the poster's description if they have one
	if (strlen($reply["Short_Description"]) > 0)
	{
		echo "<a href=\"#\" onMouseDown=\"window.open('../description.php?id={$reply['ID']}','description','scrollbars=yes,width=300,height=150')\" style=\"text-decoration: none; color: #FFFFFF\"></a>";
	}

	echo "<font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>{$reply['User_Name']} <font size=1>({$reply['Side']})</font></font>";


	// Print the top starter's pilot image if they have one
	if ($reply['Image'] == 1)
	{
		// Encode the player name
		$player = urlencode($reply['User_Name']);
		echo "<br><img src='/pilotimages/{$player}.gif' width='29' height='29' border='0' alt=''>";
	}

	if (strlen($topic["Short_Description"]) > 0)
	{
		echo "</a>";
	}

	echo "</td>";

	echo "<td bgcolor='$colour' valign='top'><font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='1'>Posted - {$reply['R_Posted']}</font>";
	echo "&nbsp;&nbsp;<a href='#'><img src='edit.gif' alt='Edit Message' border=0 align='absmiddle' hspace=6></a>";
	$post = str_ireplace($find, $replace, $reply['R_Message']);
	$post = nl2br($post);
	echo "<hr noshade size=1><font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>$post</font></td></tr>";
	$i = ($i == 0) ? 1 : 0;
}

?>
	</table>
   <p align="center">
    <font face="Verdana, Arial, Helvetica" size="1">Click Here To Close Thread, Administrators & Moderators Only.</font>
    <br><br>
    <font face="Verdana, Arial, Helvetica" size="3">
     <a href="index.php">Show All Forums</a> |
<?php
if ($topic['T_Status'] != 0)
{
	echo 'Post Reply';
}
else
{
	echo "Thread Closed";
}
?>
    </font>
   </p>

  </td>
 </tr>
</table>
</body>
</html>
