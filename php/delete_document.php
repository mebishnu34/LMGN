<?php
//include("object_include.php");
include("../processing/db_connection.php");
if(isset($_GET['did']))
	{
		$did=$_GET['did'];
		$sql = "delete from  tbldocument where id='".$did."'";
		if (mysqli_query($conn, $sql))
			{
			?>
			<script>
					window.close();

			</script>

			<?php
		
			}
		else 
			{
			header('Location: ../Admin/application.php?msg= '. $sql . mysqli_error($conn));
			}

	}
mysqli_close($conn);
?>
