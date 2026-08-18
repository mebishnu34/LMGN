<?php
session_start();
//if(!isset($_SESSION['user']) || $_SESSION['user']=='')
//{
	//die('Direct Access not permitted');
//	header('Location:index.php');
//}
include("collect_css.htm");
include("../processing/msdb_connection.php");
include("../processing/db_connection.php");
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
    <meta charset="UTF-8">
    
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loan Document Management</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f2f2;
        margin: 30px;
    }

    .loan-box {
        width: 1000px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 10px #aaa;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    .input-area {
        text-align: center;
        margin-bottom: 20px;
    }

    input {
        padding: 8px;
        font-size: 16px;
        width: 180px;
    }

    button {
        padding: 9px 20px;
        font-size: 16px;
        cursor: pointer;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: right;
    }

    th {
        background: #333;
        color: white;
        text-align: center;
    }

    tr:nth-child(even) {
        background: #f5f5f5;
    }

    .total {
        font-weight: bold;
        background: #e8f4ff !important;
    }
</style>
 
</head>

<body>
    <?php
    $memname= "....................";$grandfather="................";$fathername="..............";
    $district="...................";$municipality=".........................";$wardno="...................";
    $tol="..........";$age="..........";$mcode=".............";
    $loanfor="";$today="";$loanamt="";$endmiti="";$noi="";$loanyear=1;
    if($_GET['lid'])
        {
        $id=$_GET['lid'];
        $sql = "SELECT loanid,memcode,startmiti,endmiti,loanamount,loannoi,intrate,loanyear FROM tblloandemand where demandid='".$id."'";
	    $stmt = sqlsrv_query($msconn, $sql);
	    if ($stmt === false) 
		    {
  	   	    die(print_r(sqlsrv_errors(), true));
		    }
            if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
				{
                    $loanid=$row["loanid"];
                    $mcode=$row["memcode"];
                    $loanamt=$row["loanamount"];
                    $rate=$row["intrate"];
                    $loanyear=$row["loanyear"];
                    $endmiti=$row["endmiti"];
                    $sql1 = "SELECT cuscode, customernamenep, fathernamenep, gfathername, addressnep FROM tblcustomer  WHERE cuscode = ?";
                    $params = array($mcode);
                    $stmt1 = sqlsrv_query($msconn, $sql1, $params);
                    if ($stmt1 === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }
                    if ($row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {

                        $memname     = $row1["customernamenep"];
                        $fathername  = $row1["fathernamenep"];
                        $grandfather = $row1["gfathername"];
                        $municipality = $row1["addressnep"];
                        $district    = $row1["addressnep"];
                        $wardno      = "11";
                        $tol="6f]n";
                        $age="40";
                       
                    } 
                else 
                    {
                        echo "No customer found for code: " . htmlspecialchars($mcode);
                    }

    include("convert_words.php");            }
    $inwords=nepaliRupeesInWords($loanamt);
   ?>
<div class="nepali_text">
    लिखितम् धनीका नाम सहकारी ऐन २०४८ बमोजिम सहकारी डिभिजन सहकारी कार्यालय काभ्रेमा दर्ता भएको काभ्रेपलाञ्चोक जिल्ला बनेपा नगरपालिका, वडा नम्बर ७ स्थित सहकारी संस्था लिमिटेड (जसलाई यसपछि धनी संस्था भनिएकोछ) 
    धन व्यहोर्ने ऋणीको नाम श्री <font face="Kantipur" size="6"> <b><?php echo $grandfather;?> </b></font>को नाती/नातीनी/बुहारी श्री <font face="Kantipur" size="6"><b><?php echo $fathername;?></b></font> को छोरा/छोरी/पति/पत्नी <font face="Kantipur" size="6"><b><?php echo $district;?></b></font>, <font face="Kantipur" size="6"><b><?php echo $municipality;?></b></font> वडा नंं. <font face="PCS Nepali" size="5"><b><?php echo $wardno;?></b> </font>
    गाँउ/टोल. <font face="Kantipur" size="6"><b><?php echo $tol;?></b></font>
     बस्ते वर्ष <font face="PCS Nepali" size="5"><b><?php echo $age;?></b> </font>को धनी संस्थाका सदस्यता नं. <font face="PCS Nepali"><b><?php echo $mcode;?></b></font>
     शेयर सदस्य म श्री <font face="Kantipur" size="6"><b><?php echo $memname;?></font></b>ले त्यस धनी संस्था मार्फत <font face="Kantipur" size="6"><b><?php echo $loanfor;?> </b></font>प्रयोजनका लागि धनी संस्था को नीति, नियम तथा निर्देशनहरु समेतलाई पालना गर्ने 
     गरी आज मिति <font face="Kantipur" size="6"><b><?php echo $today;?></b></font>गते ऋण रु <font face="PCS Nepali"><b> <?php echo  number_format($loanamt,0);?></b> </font>( अक्षरेपी <b><?php echo $inwords;?></b>) मात्र कर्जा बुझिलिएँ । सो ऋण रकममा वार्षिक <font face="PCS Nepali" size="5"><b><?php echo number_format($rate,2);?></b></font> प्रतिशतका दरले हुन आउने सावाँ/वयाज समेत 
     मिति <font face="Fontasy Himali"><b><?php echo $endmiti;?></b> </font>गते भित्र <font face="kantipur"><b><?php echo $noi;?></b></font> किस्ताबन्दी रुपमा चुक्ता गर्नेछु । 
     उल्लेखित समयावधि भित्र सावाँ/ब्याजको किस्ता तथा पुरै रकम संस्थाको नियमानुसार लाग्ने हर्जना तथा विलम्ब शुल्क समेत संस्थामा बुझाउनेछु । कथमकदाचित मैले बुझाउनुपर्ने सावाँ, ब्याज र हर्जाना समेत नबुझाए मेरो नीजि हकभोग वा म तथा मेरो एकाघर परीवारका सदस्यहरुको नाममा समेत नेपालभर कुनैपनि गाउँमा रहेकोचल/अचतल सम्पतिबाट सहकारी ऐन नियम तथा प्रचलित ऐन कानून बमोजिम असुल उपर गरी लिएमा तथा मलाई राज्यबाट प्राप्त हुने कुनै पनि किसिमको सुविधाबाट बञ्चित गरेमा समेत कुनै प्रकारको उजुर बाजुर गर्ने छैन हैन भनी मेरो मनोमानी शुशीराजीले किनारका साक्षीहरुको रोहवारमा धनी संस्थाको कार्यालयमा बसी यो तमसुकमा सहिछाप गरी धनी संस्थालाई दिएँ ।

    <div class="loan-box">

    <h2>तपसिल ऋण किस्ताबन्दी</h2>
    <div class="input-area">
        <input type="hidden" id="loanAmount" value="<?php echo $loanamt;?>" min="1">
        <input type="hidden" id="intrate" value="<?php echo $rate;?>" min="1">
        <input type="hidden" id="years" value="<?php echo $loanyear;?>" min="1">
        <script>
            document.addEventListener("DOMContentLoaded", function () {
            calculateLoan();
            });
</script>
    </div>
    <table>
        <thead>
            <tr>
                <th>सि.नं.</th>
                <th>शुरु मौज्दात</th>
                <th>किस्ता रकम</th>
                <th>ब्याज</th>
                <th>साँवा</th>
                <th>बाकि</th>
            </tr>
        </thead>

        <tbody id="loanTable"></tbody>

    </table>

</div>

    <script type="text/javascript" src="../script/installment.js"></script>
</div>
<?php
        }
        ?>
</body>
</html>