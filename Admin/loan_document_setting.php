<?php
if(!isset($_SESSION['user']) || $_SESSION['user']=='')
{
	//die('Direct Access not permitted');
	header('Location:index.php');
}
?>
				
	<form method="POST" Action="#">
			<table id="details" class="table_center">
				<tr>
				<th>Select Loan Type: 
				
			<select name="cmbloan">
				<?php
				$sql = "SELECT loantype FROM tblloan ORDER BY loantype";
				$stmt = sqlsrv_query($msconn, $sql);
				if ($stmt === false) 
					{
  						die(print_r(sqlsrv_errors(), true));
					}
				while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
					{
						echo "<option>".$row["loantype"]."</option>";
					}
					
				?>
			</select>
			<input type="Submit" value="Display" name="btnloandocument"></th>
			</tr>
	</table>
</form>
							
							

