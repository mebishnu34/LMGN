<?php
if(isset($_POST['btnsearch']))
   {
$mcode=$_POST["txtcode"];
   }

$_SESSION['filename']="";
$_SESSION['memberid']=0;

$id=0;
$sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer where cuscode='".$mcode."'";
$stmt = sqlsrv_query($msconn, $sql1);
if ($stmt == true) 
    {
      if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                $id=$row["cuscode"]; 
               $_SESSION['memberid'] =$id; 
               $memname= $row["customername"];
               $mobileno=$row["contactno"];
               $gender=$row["memgender"];
               $ctzno=$row["citizenshipno"];
               $address=$row["address"];
               
               $sql2 = "SELECT file_name,documentid,comment,remark FROM tbldocumentdetails where memberid='".$id."' and remark='Display'";
					$result2 = $conn->query($sql2);
					if($result2->num_rows > 0)
				   {
				     if($row2 = $result2->fetch_assoc())
         				{
						$_SESSION['filename']=$row2['file_name'];
													
						}
               }
   		
	          }
      
                            
?>
<table width="100%" border="1" cellpadding="5" cellspacing="0">
   <tr>
   <td width="60%">
      <table width="100%" border="1" cellpadding="5" cellspacing="0">
            <?php if($_SESSION['filename']<>"")
					{?>
               <tr>
					<td colspan="2" align="center"><img src="../document/<?php echo $_SESSION['filename'];?>" width="100", Height="120" alt=""></td>
               </tr>
					<?php
					}
					?>
            
         
         <tr>
            <td>Member Code</td>
            <td><?php echo $mcode;?></td>
         </tr>
         <tr>
            <td>Name of Member</td>
            <td><?php echo $memname;?></td>
         </tr>
         <tr>
            <td>Gender</td>
            <td><?php echo $gender;?></td>
         </tr>
         <tr>
            <td>Citizenship No</td>
            <td><?php echo $ctzno;?></td>
         </tr>
         <tr>
            <td>Mobile No</td>
            <td><?php echo $mobileno;?></td>
         </tr>
         <tr>
            <td>District</td>
            <td><?php echo $address;?></td>
         </tr>
         <tr>
            <td>Details</td>
            <td bgcolor="blue"><a href="Personal_loan_details.php?mid=<?php echo $mcode;?>" target="_blank">Click Here</a></td>
         </tr>
         <tr>
            <td>Demand Loan</td>
            <td bgcolor="blue"><a href="member_demand_loan.php?mid=<?php echo $mcode;?>" target="_blank">Click Here for Loan Demand</a></td>
         </tr>
                         
</table>
   </td>   
   <td width="40%" valign="top">
      <table width="100%" border="1" cellpadding="5" cellspacing="0">
         <tr>
            <td bgcolor="green" align="center"><a href=add_member_document.php?mid=<?php echo $id;?>>Add Document</a></td>
            
         </tr>
</table>
<table width="100%" border="1" cellpadding="5" cellspacing="0">
      <?php
      
      $sql2 = "SELECT file_name,documentid,comment,remark FROM tbldocumentdetails where memberid='".$_SESSION['memberid']."'";
					$result2 = $conn->query($sql2);
					if($result2->num_rows > 0)
				     {
				     while($row2 = $result2->fetch_assoc())
         				{
                        $sql3 = "SELECT documentid, documentname FROM tbldocumenttitle where documentid='".$row2["documentid"]."'";
						$result3 = $conn->query($sql3);
						if($result3->num_rows > 0)
    						{
	    					if($row3 = $result3->fetch_assoc())
         						{
						  	?>
                        <tr>
								<td><?php echo $row3["documentname"];?><br><?php echo $row2['comment'];?></td>
                        <td align="center"><a href="../document/<?php echo $row2['file_name'];?>" target="_blank"><img src="../image/eye.png" width="20",height="20"></a></td>
                     </tr>
							<?php
							
						}
					}
            }
                 }
      ?>
      </table>
   </td>
</tr>
</table>
     
<?php
    }
    $sql = "SELECT demandid,startmiti,endmiti,loanamount,loannoi FROM tblloandemand where memcode='".$mcode."'";
	$stmt = sqlsrv_query($msconn, $sql);
	if ($stmt === false) 
		{
  	   	die(print_r(sqlsrv_errors(), true));
		}
		
						
    ?><br>
   <div align="center" style="background-color:Green; height:30px;"> <b>Demand Loan</b></div>
<table width="100%" border="1" cellpadding="5" cellspacing="0">
   <tr>
         <th>S.No</th>
         <th>Start Date</th>
         <th>End Date</th>
         <th>Loan Amount</th>
         <th>NOI</th>
         <th></th>
   </tr>
   <?php
   $sn=1;
   		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
					{
   ?>
   <tr>
         <td align="center"><?php echo $sn;?></td>
          <td align="center"><?php echo $row["startmiti"];?></td>
         <td align="center"><?php echo $row["endmiti"];?></td>
         <td align="right"><?php echo number_format($row["loanamount"],0);?></td>
         <td align="center"><?php echo $row["loannoi"];?></td>
         <td bgcolor="blue"><a href="tamasuk.php?lid=<?php echo $row["demandid"];?>" target="_blank">Tamasuk</a></td>
   </tr>
   <?php
            $sn++;
               }
               ?>
</table>
