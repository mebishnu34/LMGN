<?php
if(!isset($_SESSION['user']) || $_SESSION['user']=='')
{
	//die('Direct Access not permitted');
	header('Location:index.php');
}

if (isset($_GET["page"])) {    
    $page  = $_GET["page"];    
    }    
    else { $page=1;    
    } 
    $limit = 50;  //set  Number of entries to show in a page.
    // Look for a GET variable page if not found default is 1.        
     //determine the sql LIMIT starting number for the results on the displaying page  
    $page_index = ($page-1) * $limit;      // 0

    
    $all_data="SELECT comp_id,comp_name, mobileno, regno FROM tblcompany_temp where remark<>'Request'";
    $result = $conn->query($all_data);
    //$user_count = mysqli_fetch_row($all_data);   // say total count 9  
    //echo $user_count;
    $total_records = $result->num_rows;   //9
    echo "Total Records : " . $total_records;
    $total_pages = ceil($total_records / $limit);    // 9/3=  3
?>
<div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page >= 2)
	 {
        echo "<a href='application.php?page=".($page-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      }
	   if($page<$total_pages) 
	{
        echo "<a href='application.php?page=".($page+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    }       
	echo "<a href='application.php?page=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
	</td>
	<tr>
	<td bgcolor="blue">
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	<td>
	</tr>
	</table>
</div>
<h2>Consultancy Details
<?php
if (isset($_GET["page"])) {    
			echo "( Current Page - " . $_GET['page'] . " )";
			
			}    
	?>

</h2>
			<table id="details" class="table_center">
				<tr>
				<th>S.No</th>
				<th>Name of Consultancy</th>
				<!--<th>Registration</th>
				<th>Mobile No</th> -->
				<th></th>
				<th></th>
				<th></th>
				<th></th>
				</tr>
<?php  
    $sn=$page_index+1;
    $consultancy=mysqli_query($conn,"SELECT comp_id,comp_name, mobileno, regno FROM tblcompany_temp where remark<>'Request' ORDER BY comp_name limit $page_index, $limit");
    while($row=mysqli_fetch_array($consultancy))
    {
        
		?>
						<tr>
							<td><?php echo $sn;?></td>
							<td><?php echo $row['comp_name'];?></td>
							<!--<td><?php echo $row['regno'];?></td>
							<td><?php echo $row['mobileno'];?></td> -->
							<?php
							 echo "<td bgcolor=#336699 align=center><a href=consultancy_document_details.php?cid=$row[comp_id] target=_blank>Documents</a></td>";
							 echo "<td bgcolor=#336699 align=center><a href=consultancy_details.php?cid=$row[comp_id] target=_blank>Details</a></td>";
							 echo "<td bgcolor=#336699 align=center><a href=owner_details.php?oid=$row[comp_id] target=_blank>Owner</a></td>";
							 $lettername="";
							 $ldate='';
							 
							 $sql2 = "SELECT comp_id,lettername, letterdate  FROM tblapplication where comp_id=$row[comp_id]";
							$result1 = $adminconn->query($sql2);
							if($result1->num_rows > 0)
						     {
								if($row1 = $result1->fetch_assoc())
							    	{
									 $lettername=$row1["lettername"];
									 $ldate=$row1["letterdate"];
									 
									?>
									<td bgcolor="#336699" align="center"><a href="../document/<?php echo $lettername;?>" target=_blank>Application</a></td>
									<?php
									}
								
						 	 }
							 else
									{
									?>
									<td bgcolor="#336699" align="center">Application</td>
									<?php
									}
							 ?>
							 
							 </tr>
				<?php
					$sn=$sn+1;
						}
				?>
				</table>
    <?php
    $all_data="SELECT comp_id,comp_name, mobileno, regno FROM tblcompany_temp where remark<>'Request'";
    $result = $conn->query($all_data);
    //$user_count = mysqli_fetch_row($all_data);   // say total count 9  
    //echo $user_count;
    $total_records = $result->num_rows;   //9
    echo "Total Records : " . $total_records;
    $total_pages = ceil($total_records / $limit);    // 9/3=  3
    ?>
    <div align="Center">
	<table width="100%">
		<tr>
			<td align="center">
<?php
	echo "<a href='application.php?page=". 1 ."'><button>First</button>&nbsp;&nbsp;&nbsp</a>";
	if($page >= 2)
		 {
    	    echo "<a href='application.php?page=".($page-1)."'><button>Previous</button>&nbsp;&nbsp;&nbsp</a>";
      	}
   if($page<$total_pages) 
		{
        	echo "<a href='application.php?page=".($page+1)."'><button>NEXT</button>&nbsp;&nbsp;&nbsp</a>";   
    	}       
	echo "<a href='application.php?page=". $total_pages ."'><button>Last</button>&nbsp;&nbsp;&nbsp</a>";
	?>
	</td>
	<tr>
	<td bgcolor="blue">
	<?php
	for($p=1;$p<=$total_pages;$p++)
	  {
		echo "<a href='application.php?page=".$p."'>" . $p . "</a>";
		echo "&nbsp;&nbsp;&nbsp;&nbsp";
	  }
	?>
	<td>
	</tr>
	</table>
</div>
