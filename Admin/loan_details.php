<?php
include("collect_css.htm");
include("collect_script.htm");
?>
<form action="php/save_loan_payment.php" method="post">
<table class="table_center" cellpadding="5">
<tr>
	<td>Financial Year</td>
    <td><select name="cmbyear">
            <option>2082/083</option>
            <option>2081/082</option>
            <option>2080/081</option>
            <option>2080/81</option>
        </select>
    </td>
</tr>

<tr>
	<td>Member Code</td>
    <td><input type="hidden" value="<?php echo $mcode;?>" name="txtcode"><?php echo $mcode;?></td>
</tr>
<tr>
    <td>Name of Member</td>
    <td><input type="hidden" value="<?php echo $memname;?>" name="txtname"><?php echo $memname;?></td>
</tr>
<tr>
    <td>Name of Loan</td>
    <td><input type="hidden" value="<?php echo $loanname;?>" name="txtloan"><?php echo $loanname;?></td>
</tr>
<tr>
    <td>Account No.</td>
    <td><input type="hidden" value="<?php echo $ac;?>" name="txtaccount"><?php echo $ac;?></td>
</tr>
<tr>
    <td>Payment Date</td>
    <td><input type="Text" name="txtstartdate" size="10" required></td>
</tr>
<tr>
    <td>Loan Mature Date</td>
    <td><input type="Text" name="txtmaturedate" size="10" required></td>
</tr>
<?php
$intrate=0;
$sql1 = "SELECT intrate FROM tblloan where loan_name='$loanname'";
$result1 = $conn->query($sql1);
if($result1->num_rows > 0)
     {
         while($row1 = $result1->fetch_assoc())
         {
            $intrate=$row1['intrate'];
        }
    }
?>
<tr>
    <td>Interest Rate</td>
    <td><input type="Text" name="txtintrate" value="<?php echo $intrate;?>" size="5" required></td>
</tr>
<tr>
    <td>Loan Amount</td>
    <td><input type="Text" name="txtamount" size="10" required></td>
</tr>

<tr>
   <td align="center" colspan="2"><input type="submit" value="Payment" name="btnpayment"> </td>
</tr>
</table>
</font>