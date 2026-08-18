<?php
session_start();
include("../processing/consultancy_db.php");
include("collect_css.htm");
if(isset($_GET['frid']))
{
$_SESSION['compid']=$_GET['frid'];
	$sql1 = "SELECT comp_id,comp_name, eduyesno, preclass, langyesno, comp_name_np, comp_district, comp_mun, comp_wardno, comp_district_np, comp_mun_np,comp_wardno_np,comp_email, phoneno, mobileno, regno,panvatno,objectives,rentperiod,nameofbank,branch,bankacno,companyowner,loginname,password FROM tblcompany_temp where comp_id='$_SESSION[compid]'";
	$result = $conn->query($sql1);
	if($result->num_rows > 0)
     {
     if($row = $result->fetch_assoc())
         {
		   $compid=$row['comp_id'];
		   $compname=$row['comp_name'];
           $compnamenp=$row['comp_name_np'];
		   $district=$row['comp_district'];
		   $mun=$row['comp_mun'];
		   $wardno=$row['comp_wardno'];
		   $districtnp=$row['comp_district_np'];
		   $munnp=$row['comp_mun_np'];
		   $wardnonp=$row['comp_wardno_np'];
		   $edu=$row['eduyesno'];
		   $preclass=$row['preclass'];
		   $lang=$row['langyesno'];
		   $email=$row['comp_email'];
		   $phone=$row['phoneno'];
		   $mobileno=$row['mobileno'];
		   $regno=$row['regno'];
		   $panno=$row['panvatno'];
		   $objective=$row['objectives'];
		   $rentperiod=$row['rentperiod'];
		   $bank=$row['nameofbank'];
		   $branch=$row['branch'];
		   $bankacno=$row['bankacno'];
		   $owner=$row['companyowner'];
		   $loginname=$row['loginname'];
		   $password=$row['password'];
		  }
	 }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ECIS</title>

</head>

<body class="content">
<div class="body_table">
	<div align="center">
		बागमती प्रदेश सरकार <br>
सामाजिक विकास मन्त्रालय
</div>
<div align="right">
हेटौँडा,नेपाल
</div>
<div align="center">
शैक्षिकपरामर्शसेवा, पूर्वतयारी कक्षा तथा भाषाशिक्षण गर्ने संस्थाको सूचना व्यवस्थापन प्रणालीबाट विकसित विवरण
<br>
<br>
(शैक्षिक परामर्श सेवा तथा भाषा शिक्षण निर्देशिका २०७९ को दफा ४ को उपदफा (१) बमोजिम अनुमति दिने प्रयोजनका लागि)
</div>
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<td rowspan="2">१) संस्थाको नाम र ठेगाना :</td>
<td>क) देवनागरी लिपि:- <?php echo $compnamenp;?></td>
</tr>
<tr>
<td>ख) अंग्रेजी लिपि: <?php echo $compname;?></td>
</tr>
<tr>
<td rowspan="3">२) </td>
<td rowspan="3">	संस्थाले माग गरेको सेवा 	</td>
<td>क) शैक्षिक परामर्श सेवा <?php echo $edu;?></td>
</tr>
<tr>
<td>ख) पुर्व तयारी कक्षा :- <?php echo $preclass;?></td>
</tr>
<tr>
<td>ग) भाषा शिक्षण <?php echo $lang;?></td>
</tr>
<tr>
<td>३)</td>
<td>माग गरेको सेवा प्रबन्ध पत्रको उद्देश्यमा खुलेको नखुलेको </td>
<td><?php echo "";?></td>
</tr>
<tr>
<td>४)</td>
<td>प्रबन्ध पत्र तथा नियमावलीभए नभएको </td>
<td><?php echo "";?></td>
</tr>
<tr>
<td>५)</td>
<td>निवेदन दिएको मिति:</td>
<td><?php echo "";?></td>
</tr>
<tr>
<td>६)</td>
<td>संस्थाको इमेल </td>
<td><?php echo $email;?></td>
</tr>
<tr>
<td>७)</td>
<td>संस्थाको टेलिफोन :</td>
<td><?php echo $phone . "/". $mobileno;?></td>
</tr>
<tr>
<td>८)</td>
<td>स्थायी लेखा प्रमाण पत्र (PAN) नं. </td>
<td><?php echo $panno;?></td>
</tr>
<tr>
<td>९)</td>
<td>मूल्य अभिबृधि कर (VAT)नं.</td>
<td><?php echo $panno;?></td>
</tr>
<tr>
<td>१०)</td>
<td>फर्म वा कम्पनी, संस्थाको खाता रहेको बैकको नाम </td>
<td><?php echo $bank;?></td>
</tr>
<?php 
include("rent.php");
?>
<tr>
<td rowspan="5">११)</td>	
<td rowspan="5">घर भाडा सम्झौता:भए/नभएको, </td>
<td>  घर भाडाको अवधि 
	<?php echo $sdate;?>  देखि   <?php echo $edate;?>	सम्म </td>
</tr>
<tr>
<td>क)	घरधनीको नाम, थर:- <?php echo $ownername;?></td>
</tr>
<tr>
<td>ख)	संस्थाको तर्फबाट सही गर्नेको नाम र थर:- <?php echo $signby;?></td>
</tr>
<tr>
<td>ग)	घर भाडाको मासिक दर रु. <?php echo $rent;?></td>
</tr>
<tr>
<td>घ)	संस्थाको कार्यालयको अवस्थिति :- <?php echo $address;?></td>
</tr>
<?php
include("class.php");
?>
<tr>
<td rowspan="6">१२)</td>
<td rowspan="8">कार्यालय अवस्था</td>
<td>क) जम्मा कोठा संख्या :	<?php echo $roomno;?></td>
</tr>
<tr>
<td>ख) अफिस प्रयोजन : <?php echo $office;?></td>
</tr>
<tr>
<td>ग) कक्षा संचालन प्रयोजन : <?php echo $class;?></td>
</tr>
<tr>
<td>घ)परामर्श दिने कोठा:- <?php echo $counselling;?></td>
</tr>
<tr>
<td>ङ)विधार्थी अट्ने क्षमता. <?php echo $adjust;?><br> जना</td>
</tr>
<tr>
<td>कक्षा सञ्चालन हुने समय/नियमितता : <?php echo $classtime;?></td>
</tr>
<tr>
<td>इन्टरनेटको सुविधा: भएको/नभएको :<?php echo $internet;?></td>
</tr>

<tr>
<td>
च)कक्षा कोठामा उपलब्ध सुविधाहरुः-<?php echo $facilities;?></td>
</tr>
<tr>
<td>१३)</td>
<td>कक्षा सञ्चालन हुने समय/नियमितता </td>
<td></td>
</tr>
<tr>
<td>१४)</td>
<td>इन्टरनेटको सुविधा: भएको/नभएको </td>
<td></td>
</tr>
<tr>
<td>१५)</td>
<td>आयकर चुक्ता प्रामाण पत्र भए/नभएको, आ.व. </td>
<td></td>
</tr>
<tr>
<td>१६)</td>
<td>कर चुक्ता भएको आ. व.:-</td>
<td></td>
</tr>
<tr>
<td>१७)</td>
<td>कम्पनी अध्यावधिक भएको आ. व.</td>
<td></td>
</tr>
</table>
<br>
<br>
१८)	संस्थापक/संचालकहरुको विवरण :-
<table id="details" class="table_center">
<tr>
<th>क्र.स.</th>
<th>नाम,थर</th>
<th>स्थायी ठेगाना</th>
<th>नागरिकता नं./जिल्ला</th>
<th>शैक्षिक योग्यता</th>
<th>सम्पर्क नं.</th>
<th>सञ्चालकको फोटो</th>
</tr>
</table>
<br>
<br>
१९)	 शैक्षिक परामर्श दिने व्यक्तिहरुको विवरण:-
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>क्र.स.</th>
<th>परामर्शकर्ताको नाम,थर</th>
<th>स्थायी ठेगाना</th>
<th>नागरिकता नं./जिल्ला</th>
<th>शैक्षिक योग्यता</th>
<th>तालिम</th>
</tr>
<?php
$sn=1;
$sql3 = "SELECT counseller_id,firstname, middlename, lastname,address, level, faculty,transcript_name,transcript,training_status,citizenshipno,citizenship_name,citizenship,training_name,training_certificate,appointment_name,appointment,dataupdate,remark FROM tblcounseller_temp where comp_id='$_SESSION[compid]'";
$result3 = $conn->query($sql3);
if($result3->num_rows > 0)
   	{
     while($row3 = $result3->fetch_assoc())
         {
		 ?>
		 <tr>
		<td><?php echo $sn;?></td>
		<td><?php echo $row3['firstname'] . $row3['middlename'] .$row3['lastname'];?></td>
		<td><?php echo $row3['address'];?></td>
		<td><?php echo $row3['citizenshipno'];?></td>
		<td><?php echo $row3['level'] . "Faculty-" . $row3['faculty'];?></td>
		<td><?php echo $row3['training_status'];?></td>
		</tr>
		<?php
		$sn++;
		}
	}
	?>
</table>
<br>
<br>

१४	पूर्व तयारी कक्षा संचालन गर्ने प्रशिक्षकहरुको विवरण:-
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>क्र.स.</th>
<th>परामर्शकर्ताको नाम,थर</th>
<th>स्थायी ठेगाना</th>
<th>नागरिकता नं./जिल्ला</th>
<th>शैक्षिक योग्यता</th>
<th>तालिम</th>
</tr>
<?php
$sn=1;
$sql3 = "SELECT instructor_id,firstname, middlename, lastname,address, level, faculty,transcript_name,transcript,trainingstatus,certificate_name,certificate,citizenshipno,citizenship_name,citizenship,appointment_name,appointment,dataupdate,remark FROM tblinstructor_temp where comp_id='$_SESSION[compid]'";
$result3 = $conn->query($sql3);
if($result3->num_rows > 0)
  	{
     while($row3 = $result3->fetch_assoc())
         {
		 ?>
		<tr>
			<td><?php echo $sn;?></td>
			<td><?php echo $row3['firstname'] . $row3['middlename'] . $row3['lastname'];?></td>
			<td><?php echo $row3['address'];?></td>
			<td><?php echo $row3['citizenshipno'];?></td>
			<td><?php echo $row3['level'] . "Faculty: " . $row3['faculty'];?></td>
			<td><?php echo $row3['trainingstatus'];?></td>
			</tr>
		  <?php
		  $sn=$sn+1;
		  }
	 }
		?>
</table>
<br>
<br>
१५	) भाषा प्रशिक्षकहरुको विवरण:-
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>क्र.स.</th>
<th>परामर्शकर्ताको नाम,थर</th>
<th>स्थायी ठेगाना</th>
<th>नागरिकता नं./जिल्ला</th>
<th>शैक्षिक योग्यता</th>
<th>तालिम</th>
</tr>
<?php
$sn=1;
$sql5 = "SELECT language_id,firstname, middlename, lastname,address,language,languagelevel, level, faculty,transcript_name,transcript,trainingstatus,certificate_name,certificate,citizenshipno,citizenship_name,citizenship,appointment_name,appointment,dataupdate,remark FROM tbllanguage_temp where comp_id='$_SESSION[compid]'";
$result5 = $conn->query($sql5);
if($result5->num_rows > 0)
   	{
     while($row5 = $result5->fetch_assoc())
         {
		 ?>
		<tr>
		<td><?php echo $sn;?></td>
		<td><?php echo $row5['firstname'] . $row5['middlename'] . $row5['lastname'];?></td>
		<td><?php echo $row5['address'];?></td>
		<td><?php echo $row5['citizenshipno'];?></td>
		<td><?php echo $row5['level'] . "Faculty:" . $row5['faculty'];?></td>
		<td><?php echo $row5['trainingstatus'];?></td>
		</tr>
		  <?php
		  $sn=$sn+1;
		  }
	}
	?>
</table>
<br>
<br>

१६	)	वैदेशिक परामर्श सेवाका लागि कम्तिमा दुईवटा कलेज तथा विश्वविद्यालयसँगको आधिकारिक प्रतिनिधि भएको विवरण :-
<table border="1" width="100%" cellspacing="0" cellpadding="5">
<tr>
<th>क्र.स.</th>
<th>विश्वविद्यालय/कलेजको नाम</th>
<th>ठेगाना (देशको नाम)</th>
<th>सम्झौता लागु हुने मिति</th>
<th>सम्झौता कायम रहने मिति</th>
<th>कैफियत</th>
</tr>
<?php
$sn=1;
$sql4 = "SELECT college_id,college_name,address,startdate, enddate,agreement,agreementpaper,certificate_name,certificate,remark FROM tblcollege_temp where comp_id='$_SESSION[compid]'";
$result4 = $conn->query($sql4);
if($result3->num_rows > 0)
  {
   while($row4 = $result4->fetch_assoc())
     {
?>
	<tr>
	<td><?php echo $sn;?></td>
	<td><?php echo $row4['college_name'];?></td>
	<td></td>
	<td><?php echo $row4['startdate'];?></td>
	<td><?php echo $row4['enddate'];?></td>
	<td></td>
	<?php
		  $sn=$sn+1;
	}
}
?>
</table>
<br>
<br>
शैक्षिक परामर्शदाता विदेशी : भए/नभएको  <br>
भएको भए मन्त्रालयबाट अनुमति लिए नलिएको: <br>
१८	) 	सेवाग्राही/विद्यार्थी/अभिभावकसँग लिखित सम्झौता: भए/नभएको <br>
१९	) 	पुस्तकालय तथा सन्दर्भ सामग्रीको अवस्था: <br>
२०	) 	सूचनापाटीको व्यवस्था :  <br>
२१	) 	अनुगमनकर्ताकोअनुमति दिने/नदिने सम्बन्धी संक्षिप्त राय: <br>
	


<br><br><br><br><br><br><br>



विवरण तयार गरी प्रिन्ट गर्ने कर्मचारीको <br>
नाम र पद: <br>
हस्ताक्षर :  <br>
मिति : <br>

</div>

</body>
</html>
<?php
}
?>