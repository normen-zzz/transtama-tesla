<style>
@page{margin:5px;size:74mm 105mm}
body{font-family:Arial,sans-serif;margin:0;padding:0}
.order-page{page-break-inside:avoid;height:105mm}
table{width:100%;border-collapse:collapse;font-size:13px}
td{color:#000;word-wrap:break-word}
.smallCell{height:50px}
</style>

<body style="font-family:'Open Sans',sans-serif;">
    <?php 
    $total = count($orders);
    $index = 0;
    foreach ($orders as $order) { 
        $index++;
        $isLast = ($index === $total);
    ?>
        <div class="order-page" style="<?= $isLast ? 'page-break-after: avoid;' : '' ?>">
        <div class="inv" style="margin-left: 10px; margin-top:10px;">
            <table border="0">
                <tr>
                    <td style="width: 70%; margin-bottom: 10px;">
                        <img src="<?= base_url('uploads/logo.png') ?>" width="120" height="45" style="margin-bottom:5px;">
                    </td>
                    <td style="font-size: 20px; padding-top:25px; font-weight:bold;">
                        <b style="margin-left:20px"><?= $order['prefix'] ?></b>
                    </td>
                </tr>
            </table>

        </div>
        <div class="content" style="border: 1px solid black;margin-left: 10px; margin-right:5px">
            <center>
                <table border="0" style="margin:2px;">
                    <tr>
                        <td style="width: 65%;">
                            <img src="<?= base_url('uploads/barcode/') . $order['shipment_id'] ?>.jpg" width="150" height="53" style="margin-top: 2px; margin-left:2px;">
                            <i><b> <?= $order['shipment_id'] ?></b> </i>
                        </td>
                        <td>
                            <img src="<?= base_url('uploads/qrcode/') . $order['shipment_id'] ?>.png" width="73" height="60" style="margin-top: -13px; margin-left:8px;">
                        </td>

                    </tr>
                </table>

            </center>

            <table style="width:100%;  margin-top:2px; border-top:1px solid black">
                <tr>
                    <td style=" font-size: 10px; width:72%"><b>Shipper :</b> <?= ucwords(strtolower($order['shipper'])) . '<br>' . '<b>' . ucwords(strtolower($order['city_shipper'])) . ', ' . ucwords(strtolower($order['state_shipper'])) . '</b>' ?>
                        <b>Indonesia</b>
                    </td>
                    <td style="border-left:1px solid black"><b>
                            <h2 style="font-size: 12px;">
                                <center> <span style="font-size: 12px; padding-top:-60px"><b><?= $order['tree_shipper'] ?>-<?= $order['tree_consignee'] ?></b> </span></center>
                            </h2>
                        </b>
                    </td>

                </tr>


            </table>
            <table style="width:100%; border-top:1px solid black;">
                <tr>
				
                    <td class="smallCell" style="font-size: 8px; text-align:left">
					
					
     <b>Consignee : <?php if ($order['consigne'] != NULL) {
                                                                                    ?></b> <?= ucwords(strtolower($order['consigne'])) . '<br>' . ucwords($order['destination']) . '. ' . '<br>'  . '<b>' . ucwords(strtolower($order['city_consigne'])) . '</b>' . ', ' . '<b>' . ucwords(strtolower($order['state_consigne'])) . '</b>'  ?>
                        <b>Indonesia</b> <?php } ?>
						
					
					
                    </td>
                </tr>


            </table>
            <table>
                <tr>
                    <td style="border-bottom: 1px solid black;border-top: 1px solid black;font-size: 10px;">
                        DO Number : <?= $order['no_do'] ?>
                    </td>
                </tr>
            </table>

            <table style="width:100%; border-left:none;border-right:none" border="0">
                <tr>
                    <td style="border-top: 1px ; font-size: 10px;">
                        <b>Pieces :</b> <?= $order['koli'] ?>
                    </td>
                    <td style="border-top: 1px ; border-left: 1px ;font-size: 10px;">
                        <b>Weight :</b> <?= $order['berat_js'] ?>
                    </td>
                </tr>
                <tr>
                    <td style=" font-size: 8px; width:50%;border-top: 1px solid black;">
                        <?php if ($order['signature']) {
                        ?>
                            <center><img src="data:<?= $order['signature']; ?>" height="60" width="60" alt=""></center> <br>

                        <?php  } else {
                        ?>
                            <br><br><br><br><br><br>

                        <?php } ?>

                    </td>
                    <td style=" font-size: 8px; width:50%;border-top: 1px solid black;border-left: 1px solid black;"><br><br><br>
                    </td>
                </tr>

                <tr>
                    <td style=" font-size: 7.5px; width:50%;border-bottom: 1px solid black;"><b>Sender : <?= $order['sender'] ?><br>
                            <b>Date &nbsp;&nbsp;&nbsp;&nbsp;: <?= date('Y-m-d', strtotime($order['tgl_pickup'])) ?></b></td>
                    <td style=" font-size: 7.5px; width:50%;border-left: 1px solid black;border-bottom: 1px solid black;"><b>Receiver : <br>
                            <b>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </b></td>
                </tr>
            </table>
            <table>
                <tr>
                    <td style="border-bottom: 1px;font-size: 8px;">
                        Phone :
                    </td>
                </tr>
            </table>


        </div>
        </div>

    <?php } ?>


</body>
