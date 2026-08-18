<UL>
<?php
				$sql = "SELECT documentid FROM tbldocument where loanid=2";
				$result = $conn->query($sql);
				$sn=1;
				if($result->num_rows > 0)
    				{
	    		while($row = $result->fetch_assoc())
         			{
						$sql3 = "SELECT documentid, documentname FROM tbldocumenttitle where documentid='".$row["documentid"]."'";
						$result3 = $conn->query($sql3);
						if($result3->num_rows > 0)
    						{
	    					if($row3 = $result3->fetch_assoc())
         						{
									$sql2 = "SELECT file_name,documentid,comment,remark FROM tbldocumentdetails where memberid='".$_SESSION['memberid']."' and documentid='".$row["documentid"]."'";
									$result2 = $conn->query($sql2);
									if($result2->num_rows > 0)
				     					{
				     					if($row2 = $result2->fetch_assoc())
         									{
												$filename=$row2['file_name'];
												echo "<LI><a href=add_member_document.php?linkid=". $row3["documentid"].">". $row3["documentname"] ."</a>";
												?>
												<a href="../document/<?php echo $filename;?>" target="_blank""><img src="../image/eye.png" width="20",height="20"></a></LI>
											<?php
											}
										}
									else
										{
											echo "<LI><a href=add_member_document.php?linkid=". $row3["documentid"].">". $row3["documentname"] ."</a></LI>";
										}
      
					
				
		
					$sn=$sn+1;
								}
							}
					}
				}
?>
</UL>