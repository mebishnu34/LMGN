<?php  
error_reporting(0);
session_start();
include("../processing/consultancy_db.php");
$output = '';
$sn=1;
$tpermited=0;
$tsverify=0;
$tusvefiry=0;
$tnew=0;
if(isset($_GET['exportid']))
		{
   $output.='<h2>Consultancy Summerize Report, Financial Year:-' . $_SESSION['regyear'] . '</h2>
 		    <table id="details" class="table_center">
				<tr>
				<th>S.No</th>
				<th>Name of District</th>
				<th>Permitted</th>
                <th>Self Verified</th>
                <th>Under Self Verify</th>
                <th>New Request</th>
                <th>Total</th>
				</tr>';
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Bhaktapur' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                }
                
      $output.='<tr>
				<td>1</td>
				<td>Bhaktapur</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Chitawan' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                }
                
    $output.='<tr>
				<td>2</td>
				<td>Chitawan</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dolakha' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
    $output.='  <tr>
				<td>3</td>
				<td>Dolakha</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Dhading' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>4</td>
				<td>Dhading</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kathmandu' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
    $output.='  <tr>
				<td>5</td>
				<td>Kathmandu</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Kavrepalanchowk' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
    $output.='  <tr>
				<td>6</td>
				<td>Kavrepalanchowk</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Lalitpur' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>7</td>
				<td>Lalitpur</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Makwanpur' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>8</td>
				<td>Makwanpur</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Nuwakot' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>9</td>
				<td>Nuwakot</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Ramechhap' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>10</td>
				<td>Ramechhap</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
              
			    $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Rasuwa' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
            
    $output.='  <tr>
				<td>11</td>
				<td>Rasuwa</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Permitted'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Self Verify'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Verifyed'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Request'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                    else
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhuli' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                
    $output.='   <tr>
				<td>12</td>
				<td>Sindhuli</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
                $permited=0;
                $sverify=0;
                $usverify=0;
                $new=0;
                IF($_SESSION['regyear']=="All")
                {
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Permitted'";
                $result = $conn->query($sql1);
                $permited=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Self Verify'";
                $result = $conn->query($sql1);
                $sverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Verifyed'";
                $result = $conn->query($sql1);
                $usverify=$result->num_rows;
                $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Request'";
                $result = $conn->query($sql1);
                $new=$result->num_rows;
                }
                else
                {
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Permitted' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $permited=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Self Verify' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $sverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Verifyed' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $usverify=$result->num_rows;
                    $sql1 = "SELECT comp_id FROM tblcompany_temp where comp_district='Sindhupalchok' and remark='Request' and ondate>='$_SESSION[sdate]' and ondate<='$_SESSION[edate]'";
                    $result = $conn->query($sql1);
                    $new=$result->num_rows;
                    }
                
    $output.='  <tr>
				<td>13</td>
				<td>Sindhupalchok</td>
				<td align="center">'. $permited .'</td>
                <td align="center">'.$sverify.'</td>
                <td align="center">'.$usverify.'</td>
                <td align="center">'.$new.'</td>
                <td align="center">'. ($permited+$sverify+$usverify+$new) .'</td>
                </tr>';
                
                $tpermited+=$permited;
                $tsverify+=$sverify;
                $tusvefiry+=$usverify;
                $tnew+=$new;
                
    $output.='  <tr>
				<td colspan="2" align="Right">Total</td>
				<td align="center">'.$tpermited.'</td>
                <td align="center">'. $tsverify.'</td>
                <td align="center">'. $tusvefiry.'</td>
                <td align="center">'.$tnew.'</td>
                <td align="center">'.($tpermited+$tsverify+$tusvefiry+$tnew).'</td>
                </tr>
			    </table>';

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Consultancy_Districtwise_Summery.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
//echo ucwords($output) . "\n" . $output . "\n";
echo $output;
}

 ?>
 
