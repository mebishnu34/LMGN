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
<?php 
if(isset($_GET['mid']))
{
    $id=$_GET['mid'];
    $sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer where cuscode='".$id."'";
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
<h2>Member Code:<?php echo $id;?> &nbsp;&nbsp;&nbsp; Name of Member: <?php echo $memname;?>&nbsp;&nbsp;&nbsp; Gender:<?php echo $gender;?> &nbsp;&nbsp;&nbsp; Address: <?php echo $address;?> &nbsp;&nbsp;&nbsp; Contact No.: <?php echo $mobileno;?></h2>
<hr>
<center><h1>Share Details</h1></center>
<p align="center">
<table class="table_share">
               <tr>
                  <th>Number of Share</th>
                  <th>Share Amount</th>
                  <th>Last Issue Date</th>
                  <th>Last Issue Number</th>
                   </tr>
               <?php
                    
                    $lastissueno=0; $lastissuedate="";$numberofshare=0;
                     $lastmql = "SELECT noofshare,issuemiti FROM tblshare where cuscode='".$id."' and noofshare>0 ORDER BY issuedate DESC";
						   $lastmstmt = sqlsrv_query($msconn, $lastmql);
						   if($lastmrow = sqlsrv_fetch_array($lastmstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $lastissuedate=$lastmrow["issuemiti"];
                            $lastissueno=$lastmrow["noofshare"];
                           
                        }
                     
                      $mql = "SELECT sum(noofshare) as nshare, sum(renoofshare) as renoshare FROM tblshare where cuscode='".$id."'";
						   $mstmt = sqlsrv_query($msconn, $mql);
						   if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						      {
                           $numberofshare=$mrow["nshare"]-$mrow["renoshare"];
                         ?>
							      
                     <tr>
                  
                           <td><?php echo $numberofshare;?></td>
                           <td align="center"><?php echo $numberofshare*100;?></td>
                           <td align="center"><?php echo $lastissuedate;?></td>
                           <td align="right"><?php echo $lastissueno;?></td>
                           
                     </tr>
     
                        <?php
								}

							
						
         
         ?>
               </table>
</p>
<center><h1>Saving Details</h1></center>
<table class="table_saving">
               <tr>
                  <th>S.No</th>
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
                
               $sn=1;
         $acmql = "SELECT accountno,savingname, indexno,intrate,startmiti FROM tblsavingaccount where memcode='".$id."'";
						$acmstmt = sqlsrv_query($msconn, $acmql);
						while($acmrow = sqlsrv_fetch_array($acmstmt, SQLSRV_FETCH_ASSOC)) 
						{
							$accountno=$acmrow["accountno"];
                     $saving=$acmrow["savingname"];
                     $intrate=$acmrow["intrate"];
                     $startdate=$acmrow["startmiti"];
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
                        $sn++;
								}

							
						}
         
         ?>
               </table>

<center><h1>Loan Details</h1></center>
<table class="table_loan">
               <tr>
                  <th>S.No</th>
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
               $lastreceiptdate=""; $lastreceiptintdate="";
               $sn=1;
         $acmql = "SELECT accountno,loanname, indexno,intrate,startmiti, endmiti,loanamount FROM tblloanaccount where memcode='".$id."'";
						$acmstmt = sqlsrv_query($msconn, $acmql);
						while($acmrow = sqlsrv_fetch_array($acmstmt, SQLSRV_FETCH_ASSOC)) 
						{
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
                        ?>
							      
                     <tr>
                          <td align="center"><?php echo $sn;?></td>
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
                        $sn++;
								}

							
						}
         
         ?>
               </table>
<?php
}
?>
<br>
<center><button onclick="window.close();">Close</button></center>
</body>
</html>