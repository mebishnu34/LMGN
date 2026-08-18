<script src="../script/nepdistrict_1.js"></script>
<form action="../php/save_member.php" name="clientlogin" method="post">
		<h2>New Member</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Member Code*</td>
						<td><input type="Text" name="txtcode" size="10" placeholder="Code" required></td>
				</tr>
				<tr>
						<td>Name of Member*</td>
						<td><input type="Text" name="txtname" size="80" placeholder="User Name" required></td>
				</tr>
				<tr>
						<td>Gender*</td>
						<td><input type="Radio" value="Male" name="optgender">Male &nbsp;&nbsp;&nbsp;
					<input type="Radio" value="Female" name="optgender">Female &nbsp;&nbsp;&nbsp;
					<input type="Radio" value="Other" name="optgender">Other &nbsp;&nbsp;&nbsp;
					</td>
				</tr>
				<tr>
						<td>Member Date*</td>
						<td><input type="Text" name="txtdate" size="20" placeholder="Member Date" required></td>
				</tr>
				<tr>
						<td>Mobile No.*</td>
						<td><input type="Text" name="txtmobileno" size="20" placeholder="Mobile Number" required></td>
				</tr>
				<tr>
						<td>Address *</td>
						<td>District:<select class="custom-combo" name="cmbdistrictnp" id="cmbdistrictnp" required>
                         </select> Palika: <select class="custom-combo" name="cmbmunnp" id="cmbmunnp" required>
						</select> Ward No.<input type="text" name="txtwardno" size="5"></td>
				</tr>
				<tr>
						<td>Date of Birth*</td>
						<td><input type="Text" name="txtdob" size="50" placeholder="Date of Birth" required></td>
				</tr>
				<tr>
						<td>Citizenship No*</td>
						<td><input type="Text" name="txtctzno" size="50" placeholder="Citizenship No." required></td>
				</tr>
				<tr>
						<td>Name of Grand Father*</td>
						<td><input type="Text" name="txtgfather" size="80" placeholder="Name of Grand Father" required></td>
				</tr>

				<tr>
						<td>Name of Father*</td>
						<td><input type="Text" name="txtfather" size="80" placeholder="Name of Father" required></td>
				</tr>
				<tr>
						<td>Name of Husband/Wife</td>
						<td><input type="Text" name="txthw" size="80" placeholder="Name of Husbane/Wife"></td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Save" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
