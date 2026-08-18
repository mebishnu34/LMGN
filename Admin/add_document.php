		<div class="details_frame">
		<form action="../php/save_member_document.php" method="post" enctype="multipart/form-data">
		<table id="form_table" class="table_center">
			<?php
			$sql3 = "SELECT documentid, documentname FROM tbldocumenttitle where documentid='".$_SESSION['id']."'";
						$result3 = $conn->query($sql3);
						if($result3->num_rows > 0)
    						{
	    					if($row3 = $result3->fetch_assoc())
         						{
								$documentname=$row3["documentname"];
								$_SESSION['dname']=$documentname;					
								}
							}
			?>
				<td><?php echo $documentname;?>*</td>
					<?php
					$rem="";
					$sql2 = "SELECT file_name,documentid,comment,remark FROM tbldocumentdetails where memberid='".$_SESSION['memberid']."' and documentid='".$_SESSION['id']."'";
					$result2 = $conn->query($sql2);
					if($result2->num_rows > 0)
				     {
				     if($row2 = $result2->fetch_assoc())
         				{
					  	?>
								<td bgcolor="#336699"><input type="file" name="document" id="document"><a href="../document/<?php echo $row2['file_name'];?>" target="_blank"><?php echo $row2['file_name'];?></a><?php echo $row2['comment']; $rem=$row2['remark'];?></td>
								<input type="hidden" name="fileupload" id="fileupload" value="update">
							<?php
							
						}
					}
					else
							{
							?>
								<td><input type="file" name="document" id="document"></td>
								<input type="hidden" name="fileupload" id="fileupload" value="NO">
							<?php
							}
				  ?>
				</tr>
				<tr>
					<td>Remark</td>
					<td><select name="cmbrem">
						<?php
						if($rem<>"")
							{
								?>
<option value="<?php echo $rem;?>"><?php echo $rem;?></option>
								<?php

							}

						?>
						<option value="Download">Download</option>
						<option value="Display">Display</option>
					</select>
	</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Save" name="btnsave"> &nbsp;&nbsp;&nbsp; <input type="submit" value="Save Scan Document" name="btnsavescan"></center></td>
				</tr>
				<tr>
					<td colspan="2" align="center">
							<button type="button" onclick="scanDocument()">Scan Document</button>
							<input type="hidden" name="scanned_file" id="scanned_file">


	</td>
				</tr>
				
				</table>
					<div id="scan_status"></div>
					<!--<img class="preview" src="../document/<?php echo $_SESSION['scan_file']; ?>">-->
					<iframe	src="../scan_document/<?php echo $_SESSION['scan_file'];?>"	width="100%" height="300px">
					</iframe>



</form>

</div>
</div>
<script>

function scanDocument()
{

    document.getElementById("scan_status").innerHTML =
    "Scanning...";


    fetch("scan.php")
    .then(response => response.text())
    .then(data => {

        if(data!="")
        {
            document.getElementById("scanned_file").value=data;

            document.getElementById("scan_status").innerHTML =
            "Scan: "+data;
        }
        else
        {
            document.getElementById("scan_status").innerHTML =
            "Scanner Error";
        }

    });
location.reload();
}

</script>