<?php
//session_start();
?>
<!DOCTYPE html>
<?php
//$_SESSION['tel']="Hello";
?>
<form action="application.php" method="Post">
<table cellpadding="0" cellspacing="0" border="0" width="100%">
		<tr>			
			<td align="Center" bgcolor="#336699" width="20%"><a href="application.php">Home</a></td>
			<td align="Center" bgcolor="#336699" width="60%"><font color="#FFFFFF" size="+1"><?php echo $_SESSION['user'];?></font></td>
			
		</tr>
	</table>
</form>
	
