		<form action="../Admin_Php/save_admin_user.php" name="clientlogin" method="post">
		<h2>New User</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Name of User*</td>
						<td><input type="Text" name="txtname" id="txtname" size="50" placeholder="User Name" required></td>
				</tr>
				<tr>
						<td>Mobile No.*</td>
						<td><input type="Text" name="txtmobile" id="txtmobile" size="20" placeholder="Mobile No." required></td>
				</tr>
				<tr>
						<td>Login Name*</td>
						<td><input type="Text" name="txtlname" id="txtlname" size="20" placeholder="Login Name" required></td>
				</tr>
				<tr>
						<td>Password*</td>
						<td><input type="Password" name="txtpass" id="txtpass" size="20" placeholder="Password" required></td>
				</tr>
				<tr>
						<td>Confirm Password*</td>
						<td><input type="Password" name="txtcpass" id="txtcpass" size="20" placeholder="Confirm Password" required></td>
				</tr>
				<tr>
						<td>User Type</td>
						<td><select name="utype">
								<option selected="selected">Normal</option>
								<option>Administrator</option>
						</select></td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Create" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
