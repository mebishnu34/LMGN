<?php
ob_start();
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS</title>
<?php
include("collect_css.htm");
include("collect_script.htm");
?>
</head>

<body class="content">
<div class="body_table">
	<?php
		include("banner.php");
	?>
	<div>
		<?php
			include("front_menu.php");
		?>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<table id="left_category">
			<tr>
				<td><a href="front_application.php?linkid=101">Create Loan Name</a></td>
			</tr>
			<tr>
				<td><a href="front_application.php?linkid=102">Create Document Name</a></td>
			</tr>
			<tr>
				<td><a href="front_application.php?linkid=103">Set Documents For Loan</a></td>
			</tr>
			<tr>
				<td><a href="front_application.php?linkid=104">New Debtor</a></td>
			</tr>
			
			<tr>
				<td><a href="front_application.php?linkid=105">New User</a></td>
			</tr>
			
		</table>
		</div>

		<div class="details_frame">
		<?php 
		if(isset($_GET['conlinkid']))
		{
			if($_GET['conlinkid']==101)
				{
					include("renew_year.php");
				}
			elseif($_GET['conlinkid']==102)
				{
					include("document_year.php");
				}
		}
		else
		{
			?>
			<font size="+1" color="Red">
			यस सामाजिक विकास मन्त्रालयबाट अनुमति लिएका तर अनलाईन प्रकृयामा नआएका अथवा पहिलो पटक अनलाईन प्रकृया मार्फत नवीकरणका लागि आवेदन दिने साथै नया अनुमतिका लागि आवेदन दिने सस्थाहरु समेत <b><u>Consultancy Details</u></b> बाट शुरु गरी सम्पूर्ण कागजातहरु अपलोध गर्न अनुरोध गरिन्छ ।<br><br>
			चालु आ.व. २०८१/०८२ को संस्था नवीकरणको हकमा ECIS को Renew Consultancy मा Click गरेर Select Year Drop Down List बाट 2081/082 छानेर आवश्यक कागजातहरु अपलोड गर्न अनुरोध गरिन्छ ।
		</font>
			<?php
		}
if(isset($_GET['msg']))
	{
		echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
	}
?>
		</div>
</div>
	
	<div class="footer_row">Copyright 2023: Ministry of Social Development, Bagamati Province Government</div>
</div>
<?php
if(isset($_GET['endconlinkid']))
{
	if($_GET['endconlinkid']==100)
		{
		session_destroy();
		header('Location: index.php');
		}
	
}
?>
</body>
</html>
<?php
ob_end_flush();
?>
