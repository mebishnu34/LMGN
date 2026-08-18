		<form action="../php/save_new_document.php" name="clientlogin" method="post">
		<h2>New Document</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Name of Document*</td>
						<td><input type="Text" name="txtname" id="txtname" size="50" placeholder="Name of Document" required></td>
				</tr>
				<tr>
						<td>Remark*</td>
						<td>
                        <select name="cmbremark" required>
                        <option>Compulsory</option>
                        <option>Optional</option>
                        </select>

                        </td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Create" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
