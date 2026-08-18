<?php  
error_reporting(0);
include("../processing/consultancy_db.php");
$output = '';
if(isset($_GET['exportid']))
		{
	 $sql = "SELECT comp_id,comp_name, comp_name_np, comp_district, comp_mun, comp_wardno, comp_district_np, comp_mun_np,comp_wardno_np,comp_email, phoneno, mobileno, regno,panvatno,objectives,rentperiod,nameofbank,branch,bankacno,companyowner,loginname,password FROM tblcompany_temp ORDER BY comp_id";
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
				 <th>Login Name</th>
				 <th>Password</th>
           </tr>
             ';
             $n=1;
   while($row=mysqli_fetch_array($result))
   {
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
                <td>'.$row["loginname"].'</td>
                <td>'.$row["password"].'</td>
                </tr>
            ';
            $n++;
    }
    $output .='</table>'; 
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Consultancy_under_verify.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
//echo ucwords($output) . "\n" . $output . "\n";
echo $output;
   }
}  
 ?>
 
