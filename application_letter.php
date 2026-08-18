<?php
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS</title>
<?php
include("processing/consultancy_db.php");
include("collect_css.htm");
include("collect_script.htm");
$compname=$_SESSION['uname'];
$compnamenp=$_SESSION['unamenep'];
$regno=$_SESSION['regno'];
?>
</head>
<body class="content">
<div class="body_table">
	<?php
		include("client_banner.php");
	?>
	<div>
		<?php
			include("client_menu.php");
		?>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<table id="left_category">
			<tr>
				<td><a href="consultancy.php">Consultancy</a></td>
			</tr>
			<tr>
			<td><a href="company_details.php">Company Details</a></td>
			</tr>
			<!--
			<tr>
			<td  bgcolor="#003300"><a href="application_letter.php">Upload Document</a></td>
			</tr>
			-->
			<tr>
			<td><a href="agreement_with_foreign.php">Certificate and Agreement</a></td>
			</tr>
			<tr>
			<td><a href="counseller_details.php">Counseller Details</a></td>
			</tr>
			<tr>
			<td><a href="instructor_details.php">Instructor Details</a></td>
			</tr>
			<tr>
			<td><a href="language_teaching.php">Language Teaching</a></td>
			</tr>
			<tr>
				<td><a href="self_varify.php">Self Declaration</a></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
			</tr>
			
		</table>
		</div>
		<div class="details_frame">
		<form action="php/save_application_letter.php" name="clientlogin" method="post" enctype="multipart/form-data">
		<table id="form_table" class="table_center">
				<tr>
						<td>Name of Cunsultancy</td>
						<td><input type="Text" name="txtconsultancyname" id="txtconsultancyname" value="<?php echo $compname;?>" size="50" readonly=""></td>
				</tr>
				<tr>
						<td>Name of Cunsultancy(NP)</td>
						<td><input type="Text" name="txtconsultancynamenp" id="txtconsultancynamenp" value="<?php echo $compnamenp;?>" size="50" readonly=""></td>
				</tr>
				<tr>
						<td>Registration No.</td>
						<td><input type="Text" name="txtregno" id="txtregno" size="20" value="<?php echo $regno;?>" readonly=""></td>
				</tr>
				<tr>
				<td>Application Letter*</td>
				
				<?php
					$sql2 = "SELECT document_name,file_name FROM tbldocument where comp_id= '$_SESSION[compid]' and document_name='Application Letter'";
					$result2 = $conn->query($sql2);
					if($result2->num_rows > 0)
				     {
				     if($row2 = $result2->fetch_assoc())
         				{
					  	if(is_file("document/".$row2['file_name']))
							{
							?>
							<td bgcolor="#336699"><a href="document/<?php echo $row2['file_name'];?>" target="_blank"><?php echo $row2['file_name'];?></a></td>
							<input type="hidden" name="fileupload" id="fileupload" value="yes">
							<?php
							}
						else
							{
							?>
								<td><input type="file" name="document" id="document">Uploaded</td>
								<input type="hidden" name="fileupload" id="fileupload" value="yes">
							<?php
							}
						}
					}
					else
					{
						?>
							<td><input type="file" name="document" id="document" required></td>
							<input type="hidden" name="fileupload" id="fileupload" value="No">
						<?php
					}
				  ?>
				</tr>
				<tr>
								<td colspan="2"><center><a href="company_details.php"><input type="button" value="Previous"></a>&nbsp;&nbsp;&nbsp;<input type="submit" value="Save" name="btnupload"></center></td>
				</tr>
				
				</table>
							
			</form>
		</div>
</div>
	
	<div class="footer_row">Copyright 2023: Ministry of Social Development, Bagamati Province Government</div>
</div>
</body>
</html>
