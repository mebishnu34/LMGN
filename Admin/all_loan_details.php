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

<center><h1>Loan Details</h1></center>
<table class="table_loan">
               <tr>
                  <th>S.No</th>
                  <th>Name of Member</th>
                  <th>Mobile Number</th>
                  <th>Account No</th>
                  <th>Name of Loan</th>
                  <th>Given Loan</th>
                  <th>Start From</th>
                  <th>Mature Date</th>
                  <th>Rate</th>
                  <th>Last Receipt</th>
                  <th>Last Date</th>
                  <th>Last Int. Receipt</th>
                  <th>Last Date</th>
                  <th>Balance</th>
                  <th>Due Interest</th>
               </tr>
               <?php
         
               $loan=""; $accountno=0; $loanamt=0; $intrate=0; $startdate=""; $enddate=""; 
               $lastreceiptdate=""; $lastreceiptintdate=""; $grandtotal=0;$grandint=0;
               $sn=1;
         $acmql = "SELECT memcode,accountno,loanname, indexno,intrate,startmiti, endmiti,loanamount FROM tblloanaccount where remark='Open' ORDER BY loanname,memcode";
						$acmstmt = sqlsrv_query($msconn, $acmql);
						while($acmrow = sqlsrv_fetch_array($acmstmt, SQLSRV_FETCH_ASSOC)) 
						{
                     $memcode=$acmrow["memcode"];
							$accountno=$acmrow["accountno"];
                     $loan=$acmrow["loanname"];
                     $intrate=$acmrow["intrate"];
                     $startdate=$acmrow["startmiti"];
                     $enddate=$acmrow["endmiti"];
                     $loanamt=$acmrow["loanamount"];
                     $loanbalnce=0; $loanstartamt=0;$lastreceiptamt=0;$lastreceiptint=0; $interestdue=0;
                     $lastmql = "SELECT receipt,intamt,tranmiti FROM tbltransation where accountno='".$accountno."' and receipt>0 ORDER BY trandate DESC";
						   $lastmstmt = sqlsrv_query($msconn, $lastmql);
						   if($lastmrow = sqlsrv_fetch_array($lastmstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $lastreceiptamt=$lastmrow["receipt"];
                            $lastreceiptdate=$lastmrow["tranmiti"];
                           
                        }
                     $lastmql = "SELECT receipt,intamt,tranmiti FROM tbltransation where accountno='".$accountno."' and intamt>0 ORDER BY trandate DESC";
						   $lastmstmt = sqlsrv_query($msconn, $lastmql);
						   if($lastmrow = sqlsrv_fetch_array($lastmstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $lastreceiptint=$lastmrow["intamt"];
                           $lastreceiptintdate=$lastmrow["tranmiti"];
                        }
                      $mql = "SELECT sum(dueinterestamt) as dueint,sum(interestamt) as intreceipt FROM tblloaninterest where accountno='".$accountno."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $interestdue=$mrow["dueint"]-$mrow["intreceipt"];
                        }
                     $mql = "SELECT sum(payment) as lamt,sum(receipt) as lramt FROM tbltransation where accountno='".$accountno."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $loanbalnce=$mrow["lamt"]-$mrow["lramt"];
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
                        ?>
							      
                     <tr>
                          <td align="center"><?php echo $sn;?></td>
                          <td><?php echo $memname;?></td>
                           <td align="center"><?php echo $mobileno;?></td>
                           <td align="center"><?php echo $accountno; ?></td>
                           <td><?php echo $loan;?></td>
                           <td align="Right"><?php echo number_format($loanamt,2);?></td>
                           <td align="center"><?php echo $startdate;?></td>
                           <td align="center"><?php echo $enddate;?></td>
                           <td align="center"><?php echo number_format($intrate,2);?></td>
                           <td align="right"><?php echo number_format($lastreceiptamt,2);?></td>
                           <td align="center"><?php echo $lastreceiptdate;?></td>
                           <td align="right"><?php echo number_format($lastreceiptint,2);?></td>
                           <td align="center"><?php echo $lastreceiptintdate;?></td>
                           <td align="right"><?php echo number_format($loanbalnce,2);?></td>
                           <td align="right"><?php echo number_format($interestdue,2);?></td>
                     </tr>
                        <?php
                        $grandtotal+=$loanbalnce;
                        $grandint+=$interestdue;
                        $sn++;
								}

							
						}
         
         ?>
         <tr>
                          <td align="Right" colspan="13">Total</td>
                          <th align="right"><?php echo number_format($grandtotal,2);$grandtotal=0;?></th>
                           <th align="right"><?php echo number_format($grandint,2);$grandint=0;?></th>
                     </tr>
               </table>
<br>
<center><button onclick="window.close();">Close</button></center>
</body>
</html>