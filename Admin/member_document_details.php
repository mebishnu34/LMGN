<?php
session_start();
include("../processing/db_connection.php");
include("collect_css.htm");
$count=0;
$comment="";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ECIS</title>
</head>

<body class="content">
<div class="body_table">
	<?php
		include("admin_banner.php");
	?>
<div>
<?php
if(isset($_GET['member']))
{
$mcode=$_GET['member'];
$sql1 = "SELECT debtor_name, gender, membercode, fathername, gfathername, mothername, district, palika, wardno, mobileno, citizenshipno, remark   FROM tbldebtor where membercode='$mcode'";
$result = $conn->query($sql1);
if($result->num_rows > 0)
     {
     if($row = $result->fetch_assoc())
         {
			$memname=$row["debtor_name"];
	        $gender= $row["gender"];
            $citizenship= $row["citizenshipno"];
            $mobileno=$row["mobileno"];
            $fathername=$row["fathername"];
            $gfathername=$row["gfathername"];
            $mothername=$row["mothername"];
            $district=$row["district"];
            $palika=$row["palika"];
            $wardno=$row["wardno"];
		  }
	 }
?>
<table id="form_table" class="table_center">
			    <tr>
						<td>Name of Loan</td>
						<td><?php echo $_SESSION['loanname'];?></td>
				</tr>	
                <tr>
						<td>Name of Member</td>
						<td><input type="hidden" value="<?php echo $mcode;?>" name="txtcode"><?php echo $memname;?></td>
				</tr>
				<tr>
						<td>Gender</td>
						<td><?php echo $gender;?></td>
				</tr>
				<tr>
						<td>Member Code</td>
						<td><?php echo $mcode;?></td>
				</tr>
				<tr>
						<td>Father's Name</td>
						<td><?php echo $fathername;?></td>
				</tr>
				<tr>
						<td>Grand Father's Name</td>
						<td><?php echo $gfathername;?></td>
				</tr>
				<tr>
						<td>Mother's Name</td>
						<td><?php echo $mothername;?></td>
				</tr>
				<tr>
                        <td>Address</td>
						<td>District : <?php echo $district;?> &nbsp;&nbsp; Palika : <?php echo $palika;?> &nbsp;&nbsp; Ward No. : <?php echo $wardno;?></td>
						
				</tr>
				<tr>
						<td>Mobile No</td>
						<td><?php echo $mobileno;?></td>
				</tr>
				<tr>
						<td>Citizenship No.</td>
						<td><?php echo $citizenship;?></td>
				</tr>
								
				</table>
				<br><br>
			<center>अनिवार्य चाहिने कागजातहरु</center>
<table id="details">
<tr>
<th>क्र.सं.</th>
<th>कागजातहरु</th>
<th>पेश भएको/नभएको</th>
<th>कैफियत</th>
<th>पेश भएको मिति</th>
</tr>

<?php
$sn=1;
$submitdate="";
$sql2 = "SELECT loan_id,loan_name FROM tblloan where loan_name='$_SESSION[loanname]'";
$result2 = $conn->query($sql2);
if($result2->num_rows > 0)
    {
	    while($row2 = $result2->fetch_assoc())
         	{
				$id=$row2['loan_id'];
				$sql1 = "SELECT documenttype_id FROM tbldocumentloan where loan_id='$id' and remark='Compulsory'";
				$result = $conn->query($sql1);
				if($result->num_rows > 0)
     				{
				     while($row = $result->fetch_assoc())
         				{
							$typeid=$row['documenttype_id'];
							$sql1 = "SELECT document_name,remark FROM tbldocumentype where documenttype_id='$typeid'";
							$result1 = $conn->query($sql1);
							if($result1->num_rows > 0)
     							{
				   				  while($row1 = $result1->fetch_assoc())
         							{
									?>
									<tr>
										<td align="center"><?php echo $sn;?></td>
										<td><?php echo $row1['document_name'];?></td>
										<?php
										$documentid="";
										$sql = "SELECT  document_id,file_name, submitdate,comment FROM tbldocument where document_name='$row1[document_name]' and membercode= '$_SESSION[mcode]'";
										$result1 = $conn->query($sql);
										if($result1->num_rows > 0)
										   {
										 if($r = $result1->fetch_assoc())
												{
												$documentid=$r["document_id"];
												$comment=$r["comment"];
												$submitdate=$r["submitdate"];
										 ?>
										 <td bgcolor="#336699" align="center"><a href="../document/<?php echo $r['file_name'];?>" target="_blank">पेश भएको</td>
										 <?php
											 $count=$count+1;
											 }
										
											}
										else
										{
										?>
 										<td align="center">पेश नभएको</td>
										<?php
										}
										?>
										<td><?php echo $comment;?></td>
										<td align="Center"><?php echo $submitdate;?></td>
									</tr>
									<?php
									$sn=$sn+1;
									}
								}
						}
					}
				}
			}
?>
</table>
<br><br>
<center>विषेश कागजातहरु</center>
<table id="details">
<tr>
<th>क्र.सं.</th>
<th>कागजातहरु</th>
<th>पेश भएको/नभएको</th>
<th>कैफियत</th>
<th>पेश भएको मिति</th>
</tr>

<?php
$sn=1;
$sql2 = "SELECT loan_id,loan_name FROM tblloan where loan_name='$_SESSION[loanname]'";
$result2 = $conn->query($sql2);
if($result2->num_rows > 0)
    {
	    while($row2 = $result2->fetch_assoc())
         	{
				$id=$row2['loan_id'];
				$sql1 = "SELECT documenttype_id FROM tbldocumentloan where loan_id='$id' and remark='Optional'";
				$result = $conn->query($sql1);
				if($result->num_rows > 0)
     				{
				     while($row = $result->fetch_assoc())
         				{
							$typeid=$row['documenttype_id'];
							$sql1 = "SELECT document_name,remark FROM tbldocumentype where documenttype_id='$typeid'";
							$result3 = $conn->query($sql1);
							if($result3->num_rows > 0)
     							{
				   				  while($row3 = $result3->fetch_assoc())
         							{
									?>
									<tr>
										<td align="center"><?php echo $sn;?></td>
										<td><?php echo $row3['document_name'];?></td>
										<?php
										$documentid="";
										$sql = "SELECT  document_id,file_name, submitdate,comment FROM tbldocument where document_name='$row3[document_name]' and membercode= '$_SESSION[mcode]'";
										$result1 = $conn->query($sql);
										if($result1->num_rows > 0)
										   {
										 if($r = $result1->fetch_assoc())
												{
												$documentid=$r["document_id"];
												$comment=$r["comment"];
												$submitdate=$r["submitdate"];
										 ?>
										 <td bgcolor="#336699" align="center"><a href="../document/<?php echo $r['file_name'];?>" target="_blank">पेश भएको</td>
										 <?php
											 $count=$count+1;
											 }
										
											}
										else
										{
										?>
 										<td align="center">पेश नभएको</td>
										<?php
										}
										?>
										<td><?php echo $comment;?></td>
										<td align="center"><?php echo $submitdate;?></td>
									</tr>
									<?php
									$sn=$sn+1;
									}
								}
						}
					}
				}
			}
?>
</table>
<br><br>
<div class="footer_row">Copyright Bigyabigesh Gyan Software Solution Pvt. Ltd.9851001482</div>
<?php
}
?>
</div>
</body>
</html>

