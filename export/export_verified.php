<?php  
error_reporting(0);
session_start();
include("../processing/consultancy_db.php");
$output = '';
if(isset($_GET['exportid']))
		{
    $sql = "SELECT comp_id,comp_name, comp_name_np,eduyesno, preclass, langyesno, comp_district, comp_mun, comp_wardno, comp_district_np, comp_mun_np,comp_wardno_np,comp_email, phoneno, mobileno, regno,compregdate,panvatno,objectives,rentperiod,nameofbank,branch,bankacno,companyowner,loginname,password FROM tblcompany_temp where remark='Self Verify' ORDER BY comp_id";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0)
    {
		   $output.='
             <table class="table" border="1">
             <tr>
                 <th>S.No</th>
                 <th>Name of Consultancy</th>
                 <th>Name in Nepali</th>
                 <th>District</th>
                 <th>Muncipality</th>
                 <th>Ward No.</th>
                 <th>Mobile No</th>
				 <th>Email</th>
				 <th>Registration No.</th>
				 <th>Panvatno</th>
				 <th>Objectives</th>
				 <th>House Rent Period</td>
				 <th>Name of Bank</td>
				 <th>Branch</th>
				 <th>Bank Account No.</th>
				 <th>Due Tax</th>
				 <th>Paid Tax</th>
				 <th>Remark</th>
				 <th>Login Name</th>
				 <th>Password</th>
           </tr>
             ';
             $n=1;
   while($row=mysqli_fetch_array($result))
   {
   $taxpaid=0;
   $duetax=0;
	$rsql = "SELECT bankvoucher,renewamount,voucherdate,lastrenewyear FROM tblrenew where comp_id= '$row[comp_id]'";
	$rresult = $conn->query($rsql);
	if($rresult->num_rows > 0)
   		{
		if($rrow = $rresult->fetch_assoc())
        	{
			$month=substr($rrow["voucherdate"],5,2);
			$lyear=$rrow["lastrenewyear"];
			if($lyear=='2079/80' and $month>=4 and $month<=6)
				{
				$duetax=5000;
				}
			elseif($lyear=='2079/80' and $month<=3)
				{
				$duetax=10000;
				}
			elseif($lyear=='2079/80' and $month>6 and $month<=12)
				{
				$duetax=10000;
				}
			elseif($lyear=='2078/79' and $month>=4 and $month<=6)
				{
				$duetax=20000;
				}
			elseif($lyear=='2078/79' and $month<=3)
				{
				$duetax=25000;
				}
			elseif($lyear=='2078/79' and $month>6 and $month<=12)
				{
				$duetax=25000;
				}
			elseif($lyear=='2077/78' and $month>=4 and $month<=6)
				{
				$duetax=35000;
				}
			elseif($lyear=='2077/78' and $month<=3)
				{
				$duetax=40000;
				}
			elseif($lyear=='2077/78' and $month>6 and $month<=12)
				{
				$duetax=40000;
				}
			else
				{
				$duetax=0;
				}
				$taxpaid=$rrow["renewamount"];
				$rem="Re-New";
				}
		}
	else
		{
		$rem="New Registration";
		$startyear=substr($row["regno"],-2);
		$endyear=substr($_SESSION['currentyear'],-2);
		$nyear = ($endyear - $startyear);
		if($nyear==0)
			{
			$duetax=5000;
			}
		else
			{
			$duetax=$nyear*10000;
			}
		$dsql = "SELECT remark FROM tbldocument where document_name='Tax Voucher' and comp_id= '$row[comp_id]'";
		$dresult = $conn->query($dsql);
		if($dresult->num_rows > 0)
   			{
			if($rowd = $dresult->fetch_assoc())
        		{
				if(is_numeric($rowd["remark"])==true)
					{
					$taxpaid=$rowd["remark"];
					}
				}
			}
		}
		$output .='
            <tr>
                <td>'.$n.'</td>
                <td>'.$row["comp_name"].'</td>
                <td>'.$row["comp_name_np"].'</td>
                <td>'.$row["comp_district"].'</td>
                <td>'.$row["comp_mun"].'</td>
                <td>'.$row["comp_wardno"].'</td>
                <td>'.$row["mobileno"].'</td>
				<td>'.$row["comp_email"].'</td>
                <td>'.$row["regno"].'</td>
                <td>'.$row["panvatno"].'</td>
                <td>'.$row["objectives"].'</td>
                <td>'.$row["rentperiod"].'</td>
                <td>'.$row["nameofbank"].'</td>
				<td>'.$row["branch"].'</td>
                <td>'.$row["bankacno"].'</td>
				<td>'.$duetax.'</td>
                <td>'.$taxpaid.'</td>
				<td>'.$rem.'</td>
				<td>'.$row["loginname"].'</td>
                <td>'.$row["password"].'</td>
                </tr>
            ';
            $n++;
    }
    $output .='</table>'; 
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=self_verified_consultancy.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
//echo ucwords($output) . "\n" . $output . "\n";
echo $output;
}
}
 ?>
 
