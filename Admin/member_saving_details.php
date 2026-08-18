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
<hr>
<center><h1>Saving Details</h1></center>
<table class="table_saving">
               <tr>
                  <th>S.No</th>
                  <th>Code</th>
                  <th>Name of Member</th>
                  <th>Mobile No</th>
                  <th>Account No</th>
                  <th>Name of Saving</th>
                  <th>Start From</th>
                  <th>Rate</th>
                  <th>Last Deposit</th>
                  <th>Last Date</th>
                  <th>Balance</th>
                  <th>Payable Interest</th>
                  </tr>
               <?php
         
               $saving=""; $accountno=0;; $intrate=0; $startdate=""; 
              $grandtotal=0;  $grandint=0;
               $sn=1;
         $acmql = "SELECT memcode,accountno,savingname, indexno,intrate,startmiti FROM tblsavingaccount where remark='Open' ORDER BY savingname, memcode";
						$acmstmt = sqlsrv_query($msconn, $acmql);
						while($acmrow = sqlsrv_fetch_array($acmstmt, SQLSRV_FETCH_ASSOC)) 
						{
							$accountno=$acmrow["accountno"];
                     $saving=$acmrow["savingname"];
                     $intrate=$acmrow["intrate"];
                     $startdate=$acmrow["startmiti"];
                     $memcode=$acmrow["memcode"];
                      $sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer where cuscode='".$memcode."'";
                  $stmt = sqlsrv_query($msconn, $sql1);
                  if ($stmt == true) 
                     {
                        if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
                              {
                                 $memname= $row["customername"];
                                 $mobileno=$row["contactno"];
                                 $gender=$row["memgender"];
                                 $ctzno=$row["citizenshipno"];
                                 $address=$row["address"];
                              }
                     }

                     $savingbalnce=0;
                     $lastreceiptamt=0;$interestdue=0;$lastreceiptdate="";
                     $lastmql = "SELECT deposit,tranmiti FROM tbltransaving where accountno='".$accountno."' and deposit>0 ORDER BY trandate DESC";
						   $lastmstmt = sqlsrv_query($msconn, $lastmql);
						   if($lastmrow = sqlsrv_fetch_array($lastmstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $lastreceiptamt=$lastmrow["deposit"];
                            $lastreceiptdate=$lastmrow["tranmiti"];
                           
                        }
                     
                      $mql = "SELECT sum(interestamt) as dueint, sum(payintamt) as paidint FROM tblsavinginterest where accountno='".$accountno."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $interestdue=$mrow["dueint"]-$mrow["paidint"];
                        }
                     $mql = "SELECT sum(deposit) as savingamt,sum(withdraw) as withdrawamt FROM tbltransaving where accountno='".$accountno."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $savingbalnce=$mrow["savingamt"]-$mrow["withdrawamt"];
                        ?>
							      
                     <tr>
                          <td align="center"><?php echo $sn;?></td>
                           <td align="center"><?php echo $memcode; ?></td>
                            <td><?php echo $memname; ?></td>
                             <td align="center"><?php echo $mobileno; ?></td>
                           <td align="center"><?php echo $accountno; ?></td>
                           <td><?php echo $saving;?></td>
                           <td align="center"><?php echo $startdate;?></td>
                           <td align="center"><?php echo number_format($intrate,2);?></td>
                           <td align="right"><?php echo number_format($lastreceiptamt,2);?></td>
                           <td align="center"><?php echo $lastreceiptdate;?></td>
                           <td align="right"><?php echo number_format($savingbalnce,2);?></td>
                           <td align="right"><?php echo number_format($interestdue,2);?></td>
                     </tr>
                        <?php
                        $grandtotal+=$savingbalnce;
                        $grandint+=$interestdue;
                        $sn++;
								}

							
						}
         
         ?>
         <tr>
                          <td align="Right" colspan="10">Total</td>
                          <th align="right"><?php echo number_format($grandtotal,2);?></th>
                           <th align="right"><?php echo number_format($grandint,2);?></th>
                     </tr>
               </table>


<br>
<center><button onclick="window.close();">Close</button></center>
</body>
</html>