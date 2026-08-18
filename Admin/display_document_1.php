<table id="details" class="table_center">
	<tr>
	    <th>S.No</th>
		<th>Name of Document</th>
        <th>Index No</th>
        <th>Remark</th>
	</tr>
<?php
	$sql2 = "SELECT loan_id,loan_name FROM tblloan where loan_name='$loanname'";
    $result2 = $conn->query($sql2);
    if($result2->num_rows > 0)
        {
        while($row2 = $result2->fetch_assoc())
            {
                $id=$row2['loan_id'];
                $sql1 = "SELECT documenttype_id, indexno,remark FROM tbldocumentloan where loan_id='$id' ORDER BY indexno";
                $result = $conn->query($sql1);
                if($result->num_rows > 0)
                    {
                    while($row = $result->fetch_assoc())
                        {
                            $id=$row['documenttype_id'];
                            $indexno=$row['indexno'];
                            $remark=$row['remark'];
                            $sql1 = "SELECT document_name,remark FROM tbldocumentype where documenttype_id='$id'";
                            $result1 = $conn->query($sql1);
                            if($result1->num_rows > 0)
                                {
                                while($row1 = $result1->fetch_assoc())
                                    {
                                      echo "<tr>";
                                      echo "<td align=center>". $sn . "</td>";
                                      echo "<td>". $row1["document_name"] . "</td>";
                                      echo "<td align=center>". $indexno . "</td>";
                                      echo "<td align=center>". $remark . "</td>";
                                      echo "<tr>";
                                      $sn++;
                                    }
                                }
                        }
                    }
                }
        }
?>
</table>                    
							
				

							

