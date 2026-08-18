<?php
if (isset($_GET["page3"])) {    
    $page2  = $_GET["page3"];    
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
	$all_data="SELECT  count(DISTINCT memcode) as total_records FROM tblloanaccount";
    	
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
	echo "<a href='application.php?page3=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page3=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page3=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page3=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
		</td>
	<tr>
	<td bgcolor="blue">&nbsp;&nbsp;
		<b>
	<a href="application.php?detailsid=1">Details</a></b> &nbsp;&nbsp;
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page3=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	
	<td>
	</tr>
	</table>
</div>
<h2>Member Details
<?php
if (isset($_GET["page3"])) {    
			echo "( Current Page - " . $_GET['page3'] . " )";
			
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
				<th>Mobile No</th>
				<?php 
				$sql3 = "SELECT documentid, documentname FROM tbldocumenttitle order by documentname";
						$result3 = $conn->query($sql3);
						if($result3->num_rows > 0)
    						{
	    					while($row3 = $result3->fetch_assoc())
         						{
									$documentname=$row3["documentname"];
									echo "<th>". $documentname ."</th>";
									$did[]=$row3["documentid"];
								}
							}
				?>
				</tr>
				<?php
				//$sql = " WITH memberAccount AS (SELECT DISTINCT(memcode), loanname, intrate, accountno,ROW_NUMBER() OVER (ORDER BY memcode) AS RowNum FROM tblloanaccount)
				//	SELECT DISTINCT(memcode), loanname, intrate, accountno FROM memberAccount WHERE RowNum BETWEEN $page_index AND " . ($page_index + $limit) . "";
				$sql = " WITH memberAccount AS (SELECT memcode, loanname,intrate,accountno, ROW_NUMBER() OVER (PARTITION BY memcode ORDER BY accountno) AS rn FROM tblloanaccount),
						DistinctMembers AS(SELECT memcode,loanname,intrate,accountno,ROW_NUMBER() OVER (ORDER BY memcode) AS RowNum FROM memberAccount WHERE rn = 1)
						SELECT  memcode, loanname, intrate,accountno FROM DistinctMembers WHERE RowNum BETWEEN $page_index AND " . ($page_index + $limit - 1);

					$stmt = sqlsrv_query($msconn, $sql);
					if ($stmt === false) {
						die(print_r(sqlsrv_errors(), true));
					}
					while ($row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) 
						{
							$cuscode=$row1['memcode'];
						$memsql = "SELECT cuscode,customername, memgender, contactno, address FROM tblcustomer where cuscode='".$row1['memcode']."'";
						$memstmt = sqlsrv_query($msconn, $memsql);
						if($row = sqlsrv_fetch_array($memstmt, SQLSRV_FETCH_ASSOC)) 
						{
					?>
					<tr>
						<td><?php echo $sn; ?></td>
						<td><?php echo $row['cuscode']; ?></td>
						<td><?php echo $row['customername']; ?></td>
						<td><?php echo $row['contactno']; ?></td>
						<?php 
						foreach($did as $dids)
							{
								$documentid=$dids;
								$sql2 = "SELECT file_name,documentid,comment,remark FROM tbldocumentdetails where memberid='".$row['cuscode']."' and documentid='". $documentid."'";
									$result2 = $conn->query($sql2);
									if($result2->num_rows > 0)
				     					{
											if($row2 = $result2->fetch_assoc())
         									{
												$filename=$row2['file_name'];
												echo  "<td align='center' bgcolor='blue'><a href='../document/".$filename ."' target='_blank'>Yes</a></td>";
												}
										}
									else
										{
											echo "<td align=center>No</td>";
										}
							}
						?></td>
						
						
					</tr>
					<?php
						$sn++;
						}
					}
					?>
				</table>
                <div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page3=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page3=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page3=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page3=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
	</td>
	<tr>
	<td bgcolor="blue">
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page3=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	<td>
	</tr>
	</table>
</div>
							
<div align="center" style="background-color:#336699" ><a href="../export/export_consultancy.php?exportid=export">Export In Excel</a>	</div>							
