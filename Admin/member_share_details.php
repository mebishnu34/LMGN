<?php
include("../processing/msdb_connection.php");
include("../processing/db_connection.php");

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loan Document Management</title>
<link rel="stylesheet" type="text/css" href="../css/new_table.css"> 
</head>

<body class="content">
<center><h1>Share Details</h1></center>
<p align="center">
<table class="table_share">
               <tr>
                  <th>S.No</th>
                  <th>Code</th>
                  <th>Name of Member</th>
                  <th>Address</th>
                  <th>Mobile No</th>
                  <th>Number of Share</th>
                  <th>Share Amount</th>
                  <th>Last Issue Date</th>
                  <th>Last Issue Number</th>
                   </tr>
               <?php
               $grandtotal=0;
               $sn=1;
                          $sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer ORDER BY cuscode";
                           $stmt = sqlsrv_query($msconn, $sql1);
                        if ($stmt == true) 
                           {
                              while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
                                    {
                                       $memname= $row["customername"];
                                       $mobileno=$row["contactno"];
                                       $memcode=$row["cuscode"];
                                       $ctzno=$row["citizenshipno"];
                                       $address=$row["address"];
                            
                    $lastissueno=0; $lastissuedate="";$numberofshare=0;
                     $lastmql = "SELECT noofshare,issuemiti FROM tblshare where cuscode='".$memcode."' and noofshare>0 ORDER BY issuedate DESC";
						   $lastmstmt = sqlsrv_query($msconn, $lastmql);
						   if($lastmrow = sqlsrv_fetch_array($lastmstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $lastissuedate=$lastmrow["issuemiti"];
                            $lastissueno=$lastmrow["noofshare"];
                           
                        }
                     
                      $mql = "SELECT sum(noofshare) as nshare, sum(renoofshare) as renoshare FROM tblshare where cuscode='".$memcode."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $numberofshare=$mrow["nshare"]-$mrow["renoshare"];
                     

                         ?>
							      
                     <tr>
                           <td><?php echo $sn;?></td>
                           <td align="center"><?php echo $memcode;?></td>
                           <td><?php echo $memname;?></td>                  
                           <td><?php echo $address;?></td>                  
                           <td align="center"><?php echo $mobileno;?></td>                  
                           <td align="center"><?php echo $numberofshare;?></td>
                           <td align="center"><?php echo $numberofshare*100;?></td>
                           <td align="center"><?php echo $lastissuedate;?></td>
                           <td align="right"><?php echo $lastissueno;?></td>
                           
                     </tr>
     
                        <?php
                        $grandtotal+=$numberofshare;
                        $sn++;
								}

							
						        }
                           }
         
         ?>
                    <tr>
                           <td colspan="6" align="Right">Total</td>
                           <th align="center"><?php echo $grandtotal;?></th>
                           <th align="center"><?php echo $grandtotal*100;?></th>
                           <th align="right"></th>
                           
                     </tr>
               </table>
    
     
</p>

<br>
<center><button onclick="window.close();">Close</button></center>
</body>
</html>