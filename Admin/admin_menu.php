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
			<td align="Center" bgcolor="#336699" width="20%"><a href="../admin_login.php">Sign Out</a></td>
			<td align="Center" bgcolor="#336699" width="20%"><font color="#FFFFFF" size="+1"><?php echo $_SESSION['user'];?></font></td>
			<td align="Center" bgcolor="#336699" width="20%"><font color="#FFFFFF" size="+1"><a href="application.php?adminlinkid=801">Loan Installment</a> </td>
			<td align="right" bgcolor="#336699" width="40%"><input type="Text" name="txtcode" size="15" placeholder="Member Code"><input type="Submit" value="Search" name="btnsearch"></td>
		</tr>
	</table>
</form>
	
