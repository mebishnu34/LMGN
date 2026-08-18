<?php
include("../collect_css.htm");
include("admin_collect_script.htm");
?>
<form action="application.php" method="post">
<table class="table_center" cellpadding="10">
<tr>
						<td align="Right">Name of Loan*</td>
						<td>
                        <select name="cmbloan">
                            <option>All</option>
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
                <td align="center" colspan="2"><input type="submit" value="Display" name="btndocument"></td>
                </tr>
                </table>
