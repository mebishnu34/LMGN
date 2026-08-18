<table id="details" class="table_center">
			
<?php
include("collect_css.htm");
include("processing/db_connection.php");
$sql2 = "SELECT loanid,loanname,intrate FROM tblloan ORDER BY loanname ASC";
$result2 = $conn->query($sql2);
if($result2->num_rows > 0)
    {
	    while($row2 = $result2->fetch_assoc())
         	{
				$id=$row2['loanid'];
				?>
				<tr>
				<td colspan="2" align="center"><h1><?php echo $row2['loanname'];?></h1></td>
				</tr>
					<tr>
				<th>S.No</th>
				<th>Name of Document</th>
				</tr>
				<?php
				$sql = "SELECT documentid FROM tbldocument where loanid='$id'";
				$result = $conn->query($sql);
				$sn=1;
				if($result->num_rows > 0)
    				{
	    		while($row = $result->fetch_assoc())
         			{
						$sql3 = "SELECT documentname FROM tbldocumenttitle where documentid='".$row["documentid"]."'";
						$result3 = $conn->query($sql3);
						if($result3->num_rows > 0)
    						{
	    					if($row3 = $result3->fetch_assoc())
         						{
			?>
					<tr>
					<td><?php echo $sn;?></td>
					<td><?php echo $row3["documentname"];?></td>
				</tr>
				<?php
					$sn=$sn+1;
								}
							}
					}
				}
				?>
				
			<?php
			}
	}
	?>
									
</table>
							

