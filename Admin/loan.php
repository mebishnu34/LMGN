		<form action="create_application.php" name="login" method="post">
		<h2>Select Loan Name to set documents</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td align="Right">Name of Loan*</td>
						<td>
                        <select name="cmbloan" required>
							<?php
							include("../processing/db_connection.php");
							$sql1 = "SELECT loan_name FROM tblloan ORDER BY loan_name";
							$result1 = $conn->query($sql1);
							if($result1->num_rows > 0)
     							{
				   				  while($row1 = $result1->fetch_assoc())
         							{
										echo "<option>" . $row1['loan_name'] ."</option>";
									}
								}
							?>
                           </select>

                        </td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Display" name="btnloan"></center></td>
							</tr>
				
				</table>
							
				</form>
