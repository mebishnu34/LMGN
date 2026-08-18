<?php
$count=0;
include("../processing/msdb_connection.php");
if (isset($_POST['search'])) {

    $searchName = trim($_POST['search']);

    if ($searchName != "") {
?>
        <table id="details" class="table_center">
				<tr>
				<th>S.No</th>
				<th>Code</th>
				<th>Name of Member</th>
				<th>Mobile No</th>
				<th>Name of Loan</th>
				<th>&nbsp;</th>
				</tr>
				<?php
                $sn=1;
$sql = "WITH memberAccount AS (SELECT cuscode,customername,memgender,contactno,address,ROW_NUMBER() OVER (ORDER BY customername) AS RowNum FROM tblcustomer)
        SELECT cuscode,customername,memgender,contactno,address FROM memberAccount WHERE customername LIKE ? + '%'";
        $params = array($searchName);
        $stmt = sqlsrv_query($msconn, $sql, $params);
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
            }
        while ($row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $cuscode = $row1['cuscode'];
        $memsql = "SELECT memcode, loanname, intrate, accountno FROM tblloanaccount WHERE memcode = ?";
        $memparams = array($cuscode);
        $memstmt = sqlsrv_query($msconn, $memsql, $memparams);
    if ($memstmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    if ($row = sqlsrv_fetch_array($memstmt, SQLSRV_FETCH_ASSOC)) {
?>
        <tr>
            <td><?php echo $sn; ?></td>
            <td><?php echo $cuscode; ?></td>
            <td><?php echo $row1['customername']; ?></td>
            <td><?php echo $row1['contactno']; ?></td>
            <td><?php echo $row['loanname']; ?></td>

            <td bgcolor="#336699" align="center">
                <a href="application.php?memdocumentcode=<?php echo urlencode($cuscode); ?>">
                    Document
                </a>
            </td>
        </tr>
<?php
        $sn++;
    }
}
?>
				</table>
                <?php
    }
}
?>
