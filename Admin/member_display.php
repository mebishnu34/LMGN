<?php
if (isset($_GET["page1"])) {    
    $page2  = $_GET["page1"];    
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
	$all_data="SELECT count(*) as total_records FROM tblcustomer";
    	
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
	echo "<a href='application.php?page1=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page1=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page1=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page1=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
		</td>
	<tr>
	<td bgcolor="blue">&nbsp;&nbsp;
		<b>
	<a href="application.php?detailsid=1">Details</a></b> &nbsp;&nbsp;
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page1=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	
	<td>
	</tr>
	</table>
</div>
<h2>Member Details
<?php
if (isset($_GET["page1"])) {    
			echo "( Current Page - " . $_GET['page1'] . " )";
			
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
				<th>Gender</th>
				<th>Mobile No</th>
				<th>Address</th>
				</tr>
				<?php
				$sql = " WITH member AS (SELECT cuscode,customername,memgender,contactno,address,ROW_NUMBER() OVER (ORDER BY cuscode) AS RowNum FROM tblcustomer)
					SELECT cuscode,customername,memgender,contactno,address FROM member WHERE RowNum BETWEEN $page_index AND " . ($page_index + $limit) . "";

					$stmt = sqlsrv_query($msconn, $sql);
					if ($stmt === false) {
						die(print_r(sqlsrv_errors(), true));
					}
					while ($row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) 
						{
							
					?>
					<tr>
						<td><?php echo $sn; ?></td>
						<td><?php echo $row1['cuscode']; ?></td>
						<td><?php echo $row1['customername']; ?></td>
						<td><?php echo $row1['memgender']; ?></td>
						<td><?php echo $row1['contactno']; ?></td>
						<td><?php echo $row1['address']; ?></td>
						
											</tr>
					<?php
						$sn++;
					}
					?>
				</table>
                <div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page1=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page2 >= 2)
	 {
        echo "<a href='application.php?page1=".($page2-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page2<$total_pages) 
	{
        echo "<a href='application.php?page1=".($page2+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page1=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
	</td>
	<tr>
	<td bgcolor="blue">
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page1=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	<td>
	</tr>
	</table>
</div>
							
<div align="center" style="background-color:#336699" ><a href="../export/export_consultancy.php?exportid=export">Export In Excel</a>	</div>							
