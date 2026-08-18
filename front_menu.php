<?php 
if (session_status() == PHP_SESSION_ACTIVE) 
{
    //print "session already exists";
}
else
{
session_start();
}
/*
if (isset($_SESSION)) {
    print "session exists";
}*/
?>
<table width="100%">
		<tr>
		<td align="center" bgcolor="#336699"><a href="index.php?endconlinkid=100">Sign Out</a></td>
		<td align="center" bgcolor="#336699"><a href="front_application.php">Home</a></td>
		<td bgcolor="#336699" align="right"><font size="+1" color="#FFFFFF"><?php echo  $_SESSION['user'];?></font></td>
		</tr>
	</table>