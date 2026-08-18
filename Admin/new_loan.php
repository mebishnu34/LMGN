		<form action="../php/save_loan.php" name="clientlogin" method="post">
		<h2>New User</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Name of Loan*</td>
						<td><input type="Text" name="txtloanname"  size="80" placeholder="Name of Loan" required></td>
				</tr>
				<tr>
						<td>Rate*</td>
						<td><input type="Text" name="txtrate" size="10" placeholder="Rate" required></td>
				</tr>
				<tr>
						<td>Login Type*</td>
						<td>
							<select name="cmbloantype">
								<option>Short Term</option>
								<Option>Long Term</option>
							</select>
						</td>
				</tr>
						<tr>
								<td colspan="2"><center><input type="submit" value="Save" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
