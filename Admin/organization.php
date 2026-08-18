		<form action="../php/save_organization.php" name="clientlogin" method="post">
		<h2>New User</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Name of Co-Operative*</td>
						<td><input type="Text" name="txtname" value="<?php echo $_SESSION['orgname'];?>" size="80" placeholder="Name of Co-Operative" required></td>
				</tr>
				<tr>
						<td>Registration No.*</td>
						<td><input type="Text" name="txtregistration" value="<?php echo $_SESSION["orgregno"];?>" size="20" placeholder="Registration No." required></td>
				</tr>
				<tr>
						<td>Pan No.*</td>
						<td><input type="Text" name="txtpanno" size="20" value="<?php echo $_SESSION["orgpanno"];?>" placeholder="Pan No" required></td>
				</tr>
				<tr>
						<td>Address *</td>
						<td><input type="Text" name="txtaddress" size="80" value="<?php echo $_SESSION["orgaddress"];?>" placeholder="Address" required></td>
				</tr>
				<tr>
						<td>Contact No*</td>
						<td><input type="Text" name="txtcontactno" size="20" value="<?php echo $_SESSION['orgcontact'];?>" placeholder="Contact No." required></td>
				</tr>
			
				<tr>
								<td colspan="2"><center><input type="submit" value="Update" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
