<?php
$sql2 = "SELECT loan_id,loan_name FROM tblloan where loan_name='$_SESSION[loanname]'";
$result2 = $conn->query($sql2);
if($result2->num_rows > 0)
    {
	    while($row2 = $result2->fetch_assoc())
         	{
				$id=$row2['loan_id'];
				$_SESSION['id']=$id;
				$sql1 = "SELECT documenttype_id FROM tbldocumentloan where loan_id='$_SESSION[id]' and remark='Optional'";
				$result = $conn->query($sql1);
				$_SESSION['totaldocument']=$result->num_rows;
				$sql = "SELECT documenttype_id FROM tbldocumentloan where loan_id='$id'";
				$result = $conn->query($sql);
				if($result->num_rows > 0)
     				{
				     while($row = $result->fetch_assoc())
         				{
							$id=$row['documenttype_id'];
							$sql1 = "SELECT document_name,remark FROM tbldocumentype where documenttype_id='$id'";
							$result1 = $conn->query($sql1);
							if($result1->num_rows > 0)
     							{
				   				  while($row1 = $result1->fetch_assoc())
         							{
										$_SESSION['documentname']=$row1['document_name'];
									}
								}
						}
					}
				}
			}
	?>
	<div class="details_frame">

		Total Document: <?php echo $_SESSION['totaldocument'];?>
		<form action="front_application.php" method="post">
		<table id="form_table" class="table_center">
				<tr>
						<td>Name of Loan</td>
						<td><?Php echo $_SESSION['loanname'];?></td>
				</tr>
                <tr>
						<td>Account No.</td>
						<td><?php echo $_SESSION['ac'];?></td>
				</tr>	
				<tr>
						<td>Member Code</td>
						<td><?Php echo $_SESSION['mcode'];?></td>
				</tr>
				<tr>
						<td>Name of Member</td>
						<td><?php echo $_SESSION['memname'];?></td>
				</tr>
				<tr>
						<td>Mobile No.</td>
						<td><?php echo $_SESSION['mobile'];?></td>
				</tr>
				<tr>
					<td colspan="2"><center><input type="submit" value="Next" name="btnextraupload"></center></td>
				</tr>
				
				</table>
<?php
if(isset($_GET['msg']))
{
	echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
}
?>
		</div>
</div>
</body>
</html>
