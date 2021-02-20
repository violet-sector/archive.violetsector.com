<?php
// Initialise a database connection
require_once('../../includes/db.php');

// Get the search term
$search_term = $_GET['search_term'] ?? '';
$search_term = mb_substr($search_term, 0, 30);
if (mb_strlen($search_term) < 4)
{
	die('Please enter at least 4 characters');
}
$search_term = $conn->real_escape_string($search_term);

// Get the search page number
$page = $_GET['page'] ?? '1';
if (ctype_digit($page) !== true)
{
	die('Inputted data was not numeric');
}
$offset = ($page - 1) * 25;

// Get where to search
$search_location = $_GET['search_location'] ?? 'replies';
switch ($search_location)
{
	case 'topics':
		$search_location = 'topics';
		$sql = "SELECT Forum.F_Name, Forum.Forum_id, Topics.Topic_ID, Topics.T_Subject, Topics.T_date FROM `Topics`, Forum WHERE MATCH (T_Subject, T_Message) AGAINST ('$search_term' IN NATURAL LANGUAGE MODE) AND Forum.Forum_ID = Topics.Forum_id ORDER BY Topic_ID DESC LIMIT $offset, 25";
		$count_sql = "SELECT COUNT(*) FROM `Topics`, Forum WHERE MATCH (T_Subject, T_Message) AGAINST ('$search_term' IN NATURAL LANGUAGE MODE) AND Forum.Forum_ID = Topics.Forum_id";
	break;
	default:
		$search_location = 'replies';
		$sql = "SELECT DISTINCT Forum.F_Name, Forum.Forum_id, Topics.Topic_ID, Topics.T_Subject, Topics.T_date FROM `Reply`, Forum, Topics WHERE MATCH (R_Message) AGAINST ('$search_term' IN NATURAL LANGUAGE MODE) AND Topics.Topic_ID = Reply.Topic_ID AND Forum.Forum_ID = Topics.Forum_id GROUP BY Topics.Topic_ID ORDER BY Reply_ID DESC LIMIT $offset, 25";
		$count_sql = "SELECT COUNT(DISTINCT Topics.Topic_ID) FROM `Reply`, Topics  WHERE MATCH (R_Message) AGAINST ('$search_term' IN NATURAL LANGUAGE MODE) AND Topics.Topic_ID = Reply.Topic_ID";
	break;
}

// Get the search 
$result_set = $conn->query($sql);
$result = $result_set->fetch_all(MYSQLI_ASSOC);

// Get the count
$result_set = $conn->query($count_sql);
$count = $result_set->fetch_row()[0];

require('top.php');
?>
<table border="0" width="95%" cellspacing="2" cellpadding="0">
  <tr>
    
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Topic</font></strong></td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">date</font></strong></td>
    <td align="center" bgcolor="#555555"><strong><font face="Verdana, Arial, Helvetica" size="2" color="#ffffff">Forum</font></strong></td></tr>

<?php
foreach($result as $topic)
{
	echo "<tr>";
	echo "<td bgcolor='#444444'><a href='topic.php?topic_id={$topic['Topic_ID']}&forum_id={$topic['Forum_id']}'>";
	echo "<font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>{$topic['T_Subject']}</a></td>";
	echo "<td bgcolor='#444444' align='left' valign='top'><font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>{$topic['T_date']}</td>";
	echo "<td bgcolor='#444444' align='left' valign='top'><font color='#FFFFFF' face='Verdana, Arial, Helvetica' size='2'>{$topic['F_Name']}</td>";
	echo "</tr>";
}

echo "  </table>";

// Deal with pagination
$i = 1;
$search_url = urlencode($_GET['search_term']);
do
{
	echo "<a href='/forum/search2.php?page=$i&amp;search_term=$search_url&amp;search_location=$search_location'>$i</a> | ";
	++$i;
}
while (($i * 25) < ($count + 25))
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
