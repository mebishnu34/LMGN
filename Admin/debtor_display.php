<?php
if (isset($_GET["page2"])) {    
    $page2  = $_GET["page2"];    
    }    
    else { $page2=1;    
    } 
    $limit = 50;  //set  Number of entries to show in a page.
    // Look for a GET variable page if not found default is 1.        
     //determine the sql LIMIT starting number for the results on the displaying page  
    $page_index = ($page2-1) * $limit;      // 0
        
    //$all_data="SELECT memberid FROM tblmember";
    //$result = $conn->query($all_data);
	
	//From Microsoft SQL Server
	$all_data="SELECT count(DISTINCT memcode) as total_records FROM tblloanaccount";
    	
    //$user_count = mysqli_fetch_row($all_data);   // say total count 9  
    //echo $user_count;
    //$total_records = $result->num_rows;   //9
    //
	$stmt1 = sqlsrv_query($msconn, $all_data);
	$row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC);
	$total_records=$row1['total_records'];
	echo "Total Records : " . $total_records;
    $total_pages = ceil($total_records / $limit);    // 9/3=  3
?>
<div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page2=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page2=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page2=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page2=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
		</td>
	<tr>
	<td bgcolor="blue">&nbsp;&nbsp;
		<b>
	<a href="application.php?detailsid=1">Details</a></b> &nbsp;&nbsp;
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page2=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	
	<td>
	</tr>
	</table>
</div>
<h2>Member Details

<?php
if (isset($_GET["page2"])) {    
			echo "( Current Page - " . $_GET['page2'] . " )";
			
			}    
	?>

</h2>

<?php
$sn= $page_index + 1;
?>
		
			<table id="details" class="table_center">
				<tr>
				<th>S.No</th>
				<th>Code</th>
				<th>Name of Member</th>
				<th>Loan Amount</th>
				<th>Mobile No</th>
				<th>Name of Loan</th>
				<th>&nbsp;</th>
				</tr>
				<?php
				
				//$sql = "SELECT customername, memgender, contactno, address FROM tblcustomer ORDER BY LTRIM(customername) ASC  OFFSET 10 ROWS FETCH NEXT 20 ROWS ONLY";
				//$sql = " WITH CustomerData AS (SELECT cuscode,customername,memgender,contactno,address,ROW_NUMBER() OVER (ORDER BY LTRIM(customername) ASC) AS RowNum FROM tblcustomer)
				//		SELECT c.cuscode,c.customername,c.memgender,c.contactno,c.address,l.loanname,l.accountno FROM CustomerData c LEFT JOIN tblloanaccount l ON c.cuscode = l.memcode WHERE c.RowNum BETWEEN $page_index AND " . ($page_index + $limit) . "";

				//$sql = "WITH CustomerData AS (SELECT cuscode,customername,memgender,contactno,address,ROW_NUMBER() OVER (ORDER BY LTRIM(customername) ASC) AS RowNum FROM tblcustomer) 
				//SELECT c.cuscode,c.customername,c.memgender, c.contactno,c.address,l.loanname,l.accountno fROM CustomerData c INNER JOIN tblloanaccount l ON c.cuscode = l.memcode WHERE c.RowNum BETWEEN $page_index AND " . ($page_index + $limit) . " ORDER BY c.customername ASC";				
				//$sql = "SELECT memcode, loanname, intrate, accountno FROM tblloanaccount ORDER BY memcode";
				//$sql = " WITH memberAccount AS (SELECT memcode, loanname, intrate, accountno,ROW_NUMBER() OVER (ORDER BY memcode) AS RowNum FROM tblloanaccount)
				//	SELECT memcode, loanname, intrate, accountno FROM memberAccount WHERE RowNum BETWEEN $page_index AND " . ($page_index + $limit) . "";
				$sql = " WITH memberAccount AS (SELECT memcode, loanname,intrate,accountno, ROW_NUMBER() OVER (PARTITION BY memcode ORDER BY accountno) AS rn FROM tblloanaccount),
						DistinctMembers AS(SELECT memcode,loanname,intrate,accountno,ROW_NUMBER() OVER (ORDER BY memcode) AS RowNum FROM memberAccount WHERE rn = 1)
						SELECT  memcode, loanname, intrate,accountno FROM DistinctMembers WHERE RowNum BETWEEN $page_index AND " . ($page_index + $limit - 1);

					$stmt = sqlsrv_query($msconn, $sql);
					if ($stmt === false) {
						die(print_r(sqlsrv_errors(), true));
					}
					$totalloan=0;	
					while ($row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) 
						{
							$cuscode=$row1['memcode'];
							$loanamt=0;
						$mql = "SELECT sum(payment) as lamt,sum(receipt) as lramt FROM tbltransation where cuscode='".$cuscode."'";
						$mstmt = sqlsrv_query($msconn, $mql);
						if($mrow = sqlsrv_fetch_array($mstmt, SQLSRV_FETCH_ASSOC)) 
						{
							$loanamt=$mrow["lamt"]-$mrow["lramt"];
							$totalloan+=$loanamt;

						}
						$memsql = "SELECT cuscode,customername, memgender, contactno, address FROM tblcustomer where cuscode='".$row1['memcode']."'";
						$memstmt = sqlsrv_query($msconn, $memsql);
						if($row = sqlsrv_fetch_array($memstmt, SQLSRV_FETCH_ASSOC)) 
						{
					if($loanamt<>0)
						{
					?>
					<tr>
						<td><?php echo $sn; ?></td>
						<td><?php echo $row['cuscode']; ?></td>
						<td><?php echo $row['customername']; ?></td>
						<td><?php echo $loanamt; ?></td>
						<td><?php echo $row['contactno']; ?></td>
						<td><?php echo $row1['loanname']; ?></td>
						
						<?php
						echo "<td bgcolor=#336699 align=center><a href=application.php?memdocumentcode=$cuscode>Document</a></td>";
						?>
					</tr>
					<?php
						$sn++;
						}
						}
					}
					?>
					<tr>
						<th colspan="3" align="right">Total</th>
						<th><?php echo $totalloan; ?></th>
						<th colspan="4">&nbsp;</th>
												
					</tr>
					
				</table>
                <div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page2=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page2=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page2=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page2=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
	</td>
	<tr>
	<td bgcolor="blue">
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page2=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	<td>
	</tr>
	</table>
</div>
							
<div align="center" style="background-color:#336699" ><a href="../export/export_consultancy.php?exportid=export">Export In Excel</a>	</div>							
