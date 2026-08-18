<center><?php echo "<b>Name of Loan:- " . $loanname . " || Year :- " . $fyear; ?></center>
    <table id="details" class="table_center">
        <tr>
            <th>S.No</th>
            <th>Code</th>
            <th>Name of Member</th>
            <th>Account No.</th>
            <th>Loan Start Date</th>
            <th>Loan Mature Date</th>
            <th>Loan Amount</th>
            <th></th>
        </tr>
        <?php
        $sn=1;
            $sqlrenew = "SELECT memcode,loanname, accountname  FROM tblloan_account where loanname='$loanname' ORDER BY memcode";
            $result = $conn->query($sqlrenew);
            if($result->num_rows>0)
                {
                while($row = $result->fetch_assoc())
                    {
                        $mcode=$row["memcode"];
                        $ac=$row["accountname"];
                         $sqlrenew = "SELECT loanname, accountno, startmiti, endmiti, loanamt, intrate, fyear,remark  FROM tbltransation where membercode='$mcode'";
                        $resultrenew = $conn->query($sqlrenew);
                        if($resultrenew->num_rows>0)
                            {
                            while($row1 = $resultrenew->fetch_assoc())
                            {
                            
                            ?>   
                                <tr>
                                <td><?php echo $sn;?></td>
                                <td><?php echo $mcode;?></td>
                                <?php
                                $sql1 = "SELECT debtor_name,mobileno, citizenshipno FROM tbldebtor where membercode='$mcode'";
                                $mem = $conn->query($sql1);
                                $sn=1;
                                if($mem->num_rows > 0)
                                    {
                                        while($row = $mem->fetch_assoc())
                                            {
                                               $memname=$row["debtor_name"];
                                               
                                            }
                                    }
                                
                                ?>
                                <td><?php echo $memname;?></td>
                                <td><?php echo $ac;?></td>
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
                }
    ?>
</table>
