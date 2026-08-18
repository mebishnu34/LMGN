<?php
include("collect_css.htm");
$loan=$_POST["cmbloan"];
$sql = "SELECT loanid FROM tblloan where loantype='".$loan."'";
				$stmt = sqlsrv_query($msconn, $sql);
				if ($stmt === false) 
					{
  						die(print_r(sqlsrv_errors(), true));
					}
				if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
					{
						$loanid=$row["loanid"];
					}
$sn=1;
?>
		<form action="../php/save_loan_document.php" method="POST">
            <center><h1><input type="hidden" value="<?php echo $loanid;?>" name="txtloanid"><?php echo $loan;?></h1></center>
        <table id="details" class="table_center">
				<tr>
				<th>S.No</th>
				<th>Name of Document</th>
				<th>Type</th>
                <th>Index No</th>
                <th colspan="2">&nbsp;</th>
				</tr>
				<?php
				$rem="";
				$did=0;
					$sql1 = "SELECT documentid,documentname,remark FROM tbldocumenttitle ORDER BY documentname";
					$result = $conn->query($sql1);
					if($result->num_rows > 0)
     					{
				   	    while($row1 = $result->fetch_assoc())
         					{
								$sql2 = "SELECT id, loanid,indexno FROM tbldocument where loanid='".$loanid."' and documentid='".$row1['documentid']."'";
								$result2 = $conn->query($sql2);
								if ($result2->num_rows>0)
   									{
										if($row2 = $result2->fetch_assoc())
         								{
										$rem="yes";
										$index=$row2["indexno"];
										$did=$row2["id"];
										}
									}
								else
									{
										$rem="no";
										$index="";
									}
								echo "<tr>";
						        echo "<td align=center>". $sn ."</td>";
						        echo "<td>".$row1['documentname'] ."</td>";
								echo "<td>".$row1['remark'] ."</td>";
                                echo "<td align=center><input type=text size=5 name=txtindex[] value=". $index ."></td>";
								if($rem=="yes")
									{
                                echo "<td align=center><input type=checkbox value=". $row1['documentid'] . " name=documentid[] checked></td>";
									}
								else
									{
										echo "<td align=center><input type=checkbox value=". $row1['documentid'] . " name=documentid[]></td>";
									}
										echo "<td bgcolor=#336699 align=center><a href=../php/delete_document.php?did=$did target=_blank>Delete</a></td>";
						        echo "</tr>";
								$sn=$sn+1;
							}
						}
				?>
                <tr>
				<td colspan="4" align="center"><input type="Submit" value="Save" name="btnloandocument" ></td>
				</tr>
				</table>
    </form>
							
				

							

