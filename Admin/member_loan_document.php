<?php
if(isset($_POST['btnsearch']))
{
$mcode=$_POST["txtcode"];
$sql1 = "SELECT debtor_name,mobileno, citizenshipno FROM tbldebtor where membercode='$mcode'";
$mem = $conn->query($sql1);
if($mem->num_rows > 0)
    {
    while($row = $mem->fetch_assoc())
        {
            $memname=$row["debtor_name"];
            $mobile=$row["mobileno"];
        }
    }
?>
<center><?php echo "<b>Name of Member:- " . $memname . " || Member Code :- " . $mcode. " || Mobile No :- " . $mobile; ?></center>
    <table id="details" class="table_center">
        <tr>
            <th>S.No</th>
            <th>Name of Loan</th>
            <th>Account No.</th>
            <th>Loan Start Date</th>
            <th>Loan Mature Date</th>
            <th>Loan Amount</th>
            <th></th>
        </tr>
        <?php
        $sn=1;
        $sqlrenew = "SELECT loanname, accountno, startmiti, endmiti, loanamt, intrate, fyear,remark  FROM tbltransation where membercode='$mcode'";
        $resultrenew = $conn->query($sqlrenew);
        if($resultrenew->num_rows>0)
            {
            while($row1 = $resultrenew->fetch_assoc())
                {
        ?>   
                    <tr>
                    <td><?php echo $sn;?></td>
                    <td><?php echo $row1['loanname'];?></td>
                    <td align="center"><?php echo $row1['accountno'];?></td>
                    <td align="center"><?php echo $row1['startmiti'];?></td> 
                    <td align="center"><?php echo $row1['endmiti'];?></td> 
                    <td align="center"><?php echo $row1['loanamt'];?></td> 
                    <?php
                    echo "<td align=center bgcolor=#336699><a href=member_document_details.php?member=$mcode target= _blank>";?>Display Document</a></td>
                    </tr>
                   <?php
                    $sn=$sn+1;
                }
            }
    }
?>
</table>
