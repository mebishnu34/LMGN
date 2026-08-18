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
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loan Document Management</title>
 
</head>

<body class="content">
<div class="body_table">
	<?php
		include("admin_banner.php");

	?>
	<div>
		<?php
			include("admin_menu.php");
					
		?>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<?php
				include("admin_category.php");
			?>
		</div>
		<div class="details_frame">
			<?php
			if(isset($_GET['msg']))
				{
					echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
				}
		if(isset($_GET['adminlinkid']))
			{
			$id=$_GET['adminlinkid'];
				if($id==201)
				{
					include("new_member.php");
					//include("consultancy_list_pagingnumber.php");
				}
				elseif($id==202)
				{
					include("member_display.php");
					//include("consultancy_list_pagingnumber.php");
				}
				elseif($id==206)
				{
					include("debtor_display.php");
					//include("consultancy_list_pagingnumber.php");
				}
				elseif($id==207)
				{
					include("display_debtor_document.php");
					//include("consultancy_list_pagingnumber.php");
				}
				elseif($id==203)
					{
						include("new_loan.php");
					}
				elseif($id==204)
					{
						include("new_document.php"); //Display Renewed Consultancy
						
					}
				elseif($id==205)
					{
						include("loan_document_setting.php"); //Display Renewed Consultancy
						
					}
				
				elseif($id==228)
					{
						include("new_administrative_user.php");
					}
				elseif($id==222)
					{
						
						include("display_member_document.php");
						//include("search_trainer.php");
					}
				elseif($id==225)
					{
						include("member_share_details.php");
					}
				elseif($id==226)
					{
						include("member_saving_details.php");
					}
				elseif($id==227)
					{
						include("all_loan_details.php");
					}
				elseif($id==801)
					{
						include("installment_calculation.html");
					}
				
								
		}
		if (isset($_GET["page1"])) 
			{    
			include("member_display.php");
			}    
		if (isset($_GET["page2"])) 
			{    
			include("debtor_display.php");
			}    
		if (isset($_GET["page3"])) 
			{    
			include("display_debtor_document.php");
			}    
		if(isset($_POST['btnsearch']))
			{
			include("member_search.php");
			}
		
	if(isset($_POST["btnloandocument"]))
		{
			include("display_document.php");
		}
	if(isset($_GET["memdocumentcode"]))
		{
			$mcode=$_GET["memdocumentcode"];
			include("member_search.php");
		}
	?>
		</div>
	</div>
	
	<div class="footer_row">Developed By: Bigyabigesh Gyan Software Solution Pvt. Ltd</div>
</div>
</body>
</html>
