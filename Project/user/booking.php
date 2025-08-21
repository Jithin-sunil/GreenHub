<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Header.php");


if (isset($_POST["btn_submit"])) {
    $chargerid = $_POST["sel_charger"];
    $bookingtodate = $_POST["txt_date"];
    $slot_id = $_POST["sel_slot"];
    $ev_station_id = $_GET['ei'];
    $user_id = $_SESSION['uid'];
    $bookingamount = 0;

    $amountQry = "SELECT charger_amount FROM tbl_charger WHERE chargertype_id = '" . $chargerid . "' AND evstation_id = '" . $ev_station_id . "'";
    $result_amount = $Con->query($amountQry);
    if ($data_amount = $result_amount->fetch_assoc()) {
        $bookingamount = $data_amount['charger_amount'];
    }

    $insQry = "INSERT INTO tbl_booking (booking_todate, booking_date, user_id, slot_id, charger_id, booking_amount, booking_unit) VALUES ('" . $bookingtodate . "', CURDATE(), '" . $user_id . "', '" . $slot_id . "', '" . $chargerid . "', '" . $bookingamount . "', 0)";

    if ($Con->query($insQry)) {
        echo "<script>
                alert('Booking successful!');
                window.location='homepage.php';
              </script>";
    } else {
        echo "<script>alert('Booking Failed');</script>";
    }
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>BOOKING-EVSTATION</title>
    <style>
        table, td, th { border: 1px solid black; color: black; }
        .disabled-option { color: #aaa; }
    </style>
</head>
<body>
    <form id="form1" name="form1" method="post" action="">
        <table width="350" border="1" align="center" style="margin-top: 20px;">
            <tr>
                <td>To Date</td>
                <td><input name="txt_date" id="txt_date" type="date" required="required" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+2 month')); ?>" /></td>
            </tr>
            <tr>
                <td>Charger Type</td>
                <td>
                    <select name="sel_charger" id="sel_charger" required="required">
                        <option value="">--Select--</option>
                        <?php
                        $selQry = "SELECT * FROM tbl_chargertype";
                        $row = $Con->query($selQry);
                        while ($data = $row->fetch_assoc()) {
                            echo "<option value='" . $data['chargertype_id'] . "'>" . $data['charger_type'] . "</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Slot</td>
                <td>
                    <select name="sel_slot" id="sel_slot" required="required">
                        <option value="">--Select Date and Charger First--</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div align="center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                    </div>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getSlots() {
    var chargerId = $("#sel_charger").val();
    var bookingDate = $("#txt_date").val();
    var evStationId = '<?php echo isset($_GET['ei']) ? $_GET['ei'] : ''; ?>';

    if (chargerId && bookingDate) {
        $.ajax({
            url: "../Assets/AjaxPages/Ajaxslot.php?did=" + chargerId + "&ei=" + evStationId + "&date=" + bookingDate,
            success: function(result) {
                $("#sel_slot").html(result);
            }
        });
    }
}

$(document).ready(function() {
    $("#txt_date, #sel_charger").change(function() {
        getSlots();
    });
});
</script>
<?php
include("Footer.php");
?>