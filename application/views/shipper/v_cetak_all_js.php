<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Print All</title>
<?php $logoData = is_file(FCPATH . 'uploads/logo.png') ? 'data:image/png;base64,' . base64_encode(file_get_contents(FCPATH . 'uploads/logo.png')) : ''; ?>
<style>
@page{margin:0;size:auto}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:Arial,sans-serif}
.order-page{page-break-after:always;page-break-inside:avoid;overflow:hidden;display:flex;flex-direction:column;width:74mm;height:105mm;padding:3mm;font-size:13px}
.order-page:last-child{page-break-after:auto}
table{width:100%;border-collapse:collapse}
td{color:#000;word-wrap:break-word;padding:0}
.fs-tiny{font-size:7.5px}
.fs-small{font-size:8px}
.fs-body{font-size:10px}
.fs-mid{font-size:12px}
.fs-title{font-size:20px}
.logo{width:120px;height:45px;object-fit:contain;display:block}
.barcode{width:100%}
.barcode svg{display:block;width:100%!important;height:3.4em!important;preserveAspectRatio:none}
.qr{width:60px;height:60px;margin-left:auto}
.qr img,.qr canvas{display:block;width:100%!important;height:100%!important}
.barcode-cell{padding:.35em 0 .35em .45em}
.qr-cell{padding:.35em .45em .35em 0;text-align:right;vertical-align:top;width:1%;white-space:nowrap}
.signature{display:block;width:60px;height:60px;margin:0 auto}
.smallCell{height:50px}
.order-body{flex:1;display:flex;flex-direction:column;border:1px solid #000;min-height:0}
.sign-wrap{flex:1;display:flex;flex-direction:column;min-height:0}
.sign-main{flex:1;display:grid;grid-template-columns:1fr 1fr;min-height:0}
.sign-cell{display:flex;align-items:center;justify-content:center;min-height:0}
.sign-cell + .sign-cell{border-left:1px solid #000}
.sender-table td{vertical-align:top;border-top:1px solid #000;padding:.15em .3em}
.phone-table td{border-top:1px solid #000;padding:.15em .3em}
@media print{
    .order-page{width:100vw;height:100vh;padding:2.5vmin;font-size:3.8vmin}
    .fs-tiny{font-size:2.3vmin}
    .fs-small{font-size:2.5vmin}
    .fs-body{font-size:3vmin}
    .fs-mid{font-size:3.6vmin}
    .fs-title{font-size:5.5vmin}
    .logo{width:34vmin;height:auto}
    .qr{width:16vmin;height:16vmin}
    .signature{width:14vmin;height:14vmin}
    .smallCell{height:auto}
    .barcode-cell{padding:.35em .25em}
}
@media screen{body{background:#888}.order-page{background:#fff;margin:8px auto;box-shadow:0 1px 4px #0006}}
</style>
</head>
<body>

<?php foreach ($orders as $order): ?>
    <div class="order-page">
        <table border="0" style="margin-bottom:.3em">
            <tr>
                <td style="width:70%"><img class="logo" src="<?= $logoData ?>" alt=""></td>
                <td class="fs-title" style="font-weight:bold;text-align:right;vertical-align:bottom;"><?= $order['prefix'] ?></td>
            </tr>
        </table>
        <div class="order-body">
            <table border="0">
                <tr>
                    <td class="barcode-cell" style="width:65%;">
                        <div class="barcode"><svg data-barcode="<?= html_escape($order['shipment_id']) ?>"></svg></div>
                        <i><b><?= $order['shipment_id'] ?></b></i>
                    </td>
                    <td class="qr-cell"><div class="qr" data-qr="<?= html_escape($order['shipment_id']) ?>"></div></td>
                </tr>
            </table>

            <table style="border-top:1px solid #000">
                <tr>
                    <td class="fs-body" style="width:72%;padding:.3em;"><b>Shipper :</b> <?= ucwords(strtolower($order['shipper'])) . '<br><b>' . ucwords(strtolower($order['city_shipper'])) . ', ' . ucwords(strtolower($order['state_shipper'])) . '</b> Indonesia' ?></td>
                    <td class="fs-mid" style="border-left:1px solid #000;text-align:center;"><b><?= $order['tree_shipper'] ?>-<?= $order['tree_consignee'] ?></b></td>
                </tr>
            </table>

            <table style="border-top:1px solid #000">
                <tr>
                    <td class="smallCell fs-small" style="padding:.3em 0 .3em .3em;">
                        <?php if ($order['consigne'] != NULL): ?>
                            <b>Consignee :</b> <?= ucwords(strtolower($order['consigne'])) . '<br>' . ucwords($order['destination']) . '<br><b>' . ucwords(strtolower($order['city_consigne'])) . '</b>, <b>' . ucwords(strtolower($order['state_consigne'])) . '</b> Indonesia' ?>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <table style="table-layout:fixed">
                <tr>
                    <td class="fs-body" style="border-top:1px solid #000;border-bottom:1px solid #000;padding:.1em .3em;word-break:break-all;overflow-wrap:anywhere;">DO Number : <?= $order['no_do'] ?></td>
                </tr>
            </table>

            <table border="0">
                <tr>
                    <td class="fs-body" style="border-top:1px solid #000;border-bottom:1px solid #000;padding:.1em .3em;"><b>Pieces :</b> <?= $order['koli'] ?></td>
                    <td class="fs-body" style="border-top:1px solid #000;border-bottom:1px solid #000;border-left:1px solid #000;padding:.1em .3em;"><b>Weight :</b> <?= $order['berat_js'] ?></td>
                </tr>
            </table>

            <div class="sign-wrap">
                <div class="sign-main">
                    <div class="sign-cell">
                        <?php if ($order['signature']): ?>
                            <img class="signature" src="data:<?= $order['signature'] ?>" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="sign-cell"></div>
                </div>
                <table border="0">
                    <tr>
                        <td class="fs-tiny" style="width:50%;border-top:1px solid #000;padding:.15em .3em;vertical-align:top;"><b>Sender : <?= $order['sender'] ?><br>Date &nbsp;&nbsp;&nbsp;&nbsp;: <?= date('Y-m-d', strtotime($order['tgl_pickup'])) ?></b></td>
                        <td class="fs-tiny" style="width:50%;border-left:1px solid #000;border-top:1px solid #000;padding:.15em .3em;vertical-align:top;"><b>Receiver :<br>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b></td>
                    </tr>
                </table>
                <table border="0">
                    <tr>
                        <td class="fs-small" style="width:50%;border-top:1px solid #000;padding:.15em .3em;">Phone :</td>
                        <td class="fs-small" style="width:50%;border-left:1px solid #000;border-top:1px solid #000;padding:.15em .3em;"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script src="<?= base_url('assets/js/JsBarcode.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/qrcode.min.js') ?>"></script>
<script src="<?= base_url('assets/js/html2canvas.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jspdf.umd.min.js') ?>"></script>
<script>
window.addEventListener('load', function () {
    document.querySelectorAll('svg[data-barcode]').forEach(function (el) {
        try {
            JsBarcode(el, el.getAttribute('data-barcode'), {format: 'CODE128', width: 2, height: 40, displayValue: false, margin: 0});
            el.setAttribute('preserveAspectRatio', 'none');
        } catch (e) {}
    });
    document.querySelectorAll('.qr[data-qr]').forEach(function (el) {
        new QRCode(el, {text: el.getAttribute('data-qr'), width: 220, height: 220, correctLevel: QRCode.CorrectLevel.H});
    });

    var pages = Array.prototype.slice.call(document.querySelectorAll('.order-page'));
    var status = document.createElement('div');
    status.style.cssText = 'position:fixed;left:0;right:0;bottom:0;padding:10px;background:#111;color:#fff;font:14px Arial;text-align:center;z-index:9999';
    status.textContent = 'Membuat PDF... 0/' + pages.length;
    document.body.appendChild(status);

    // html2canvas mem-clone seluruh DOM tiap capture. Supaya 100+ resi cepat:
    // render per batch (10 label sekaligus), lalu potong canvas jadi per halaman.
    var BATCH = 10;
    var pdf = new jspdf.jsPDF({unit: 'mm', format: [74, 105], compress: true});
    var stage = document.createElement('div');
    stage.style.cssText = 'position:absolute;left:-20000px;top:0;background:#fff';
    document.body.appendChild(stage);
    pages.forEach(function (p) { p.parentNode.removeChild(p); });

    var idx = 0, pageNo = 0;

    (function nextBatch() {
        if (idx >= pages.length) {
            pdf.save('resi-<?= html_escape($orders ? $orders[0]['id_so'] : 'printall') ?>.pdf');
            status.remove();
            stage.remove();
            return;
        }
        var batch = pages.slice(idx, idx + BATCH);
        batch.forEach(function (p) {
            p.style.margin = '0';
            p.style.boxShadow = 'none';
            p.style.pageBreakAfter = 'auto';
            stage.appendChild(p);
        });
        html2canvas(stage, {scale: 3, backgroundColor: '#fff', useCORS: true, logging: false}).then(function (canvas) {
            var h = canvas.height / batch.length;
            batch.forEach(function (p, j) {
                var c = document.createElement('canvas');
                c.width = canvas.width;
                c.height = h;
                c.getContext('2d').drawImage(canvas, 0, j * h, canvas.width, h, 0, 0, canvas.width, h);
                if (pageNo > 0) pdf.addPage([74, 105], 'portrait');
                pdf.addImage(c.toDataURL('image/png'), 'PNG', 0, 0, 74, 105);
                c.width = c.height = 0;
                pageNo++;
                stage.removeChild(p);
            });
            canvas.width = canvas.height = 0;
            idx += batch.length;
            status.textContent = 'Membuat PDF... ' + pageNo + '/' + pages.length;
            setTimeout(nextBatch, 0);
        });
    })();
});
</script>
</body>
</html>
