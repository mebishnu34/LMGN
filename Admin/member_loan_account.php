		<form action="../php/save_member_loanaccount.php" name="login" method="post">
		<h2>Select Loan Name to set documents</h2>
			<table id="form_table" class="table_center">
                <tr>
                    <td align="Right">Member Code*</td>
                    <td><input type="Text" size="10" name="txtcode" required></td>

                </tr>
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
                    <td align="Right">Loan Account*</td>
                    <td><input type="Text" size="15" name="txtaccount" required></td>

                </tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Create" name="btnloan"></center></td>
							</tr>
				
				</table>
							
				</form>
