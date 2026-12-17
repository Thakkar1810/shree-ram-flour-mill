<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "config.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$order_id = intval(isset($_GET['order_id']) ? $_GET['order_id'] : (isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 0));
$total = isset($_SESSION['order_total']) ? $_SESSION['order_total'] : 0;
$payment = isset($_SESSION['payment_method']) ? $_SESSION['payment_method'] : 'Cash on Delivery';
$address = isset($_SESSION['delivery_address']) ? $_SESSION['delivery_address'] : array();
$date       = date("d M Y");
$invoice_no = "SRF-" . str_pad($order_id, 5, '0', STR_PAD_LEFT);

/* Get invoice items from session (saved by payment.php) */
$inv_items = isset($_SESSION['invoice_items']) ? $_SESSION['invoice_items'] : array();

$pageTitle = "Invoice";
include "header.php";
?>
<style>
.inv-wrap{
    max-width:860px;
    margin:40px auto;
    padding:0 30px 60px;
}
.inv-actions{
    display:flex;
    gap:12px;
    margin-bottom:20px;
    justify-content:flex-end;
}
.inv-actions a{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 20px;
    border-radius:8px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:all .2s;
    text-decoration:none;
}
.btn-home{ background:#f3e6d1; color:#4A2A1F; border:2px solid #e8c97a; }
.btn-home:hover{ background:#e8c97a; }
.btn-print{ background:#d79a3e; color:#fff; border:none; }
.btn-print:hover{ background:#c08830; }

/* Invoice Card */
.invoice-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 25px rgba(0,0,0,.1);
    overflow:hidden;
}
.inv-header{
    background:#4A2A1F;
    color:#fff;
    padding:30px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.inv-header .company h2{ font-size:22px; color:#e8c97a; margin-bottom:5px; }
.inv-header .company p{ font-size:13px; color:#c49a6c; line-height:1.6; }
.inv-header img{
    width:70px; height:70px; border-radius:50%;
    border:3px solid #e8c97a; object-fit:cover;
}
.inv-meta{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 40px;
    background:#fff7e6;
    border-bottom:2px solid #e8c97a;
}
.inv-meta-left h1{
    font-size:28px;
    color:#d79a3e;
    font-weight:800;
    letter-spacing:1px;
}
.inv-meta-left p{ color:#9a8a77; font-size:13px; }
.inv-meta-right{ text-align:right; font-size:14px; color:#4A2A1F; line-height:1.8; }
.inv-meta-right strong{ color:#d79a3e; }

/* Status badge */
.status-paid{
    background:#e8fff0;
    color:#1a7a3a;
    border:1.5px solid #1a7a3a;
    border-radius:20px;
    padding:4px 14px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
    text-transform:uppercase;
}

.inv-body{ padding:30px 40px; }
.bill-cols{
    display:flex;
    gap:30px;
    margin-bottom:30px;
}
.bill-block{
    flex:1;
    background:#f9f4ed;
    border-radius:12px;
    padding:20px;
}
.bill-block h4{
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#9a8a77;
    margin-bottom:12px;
    padding-bottom:8px;
    border-bottom:1px solid #e8c97a;
}
.bill-block p{ font-size:14px; color:#4A2A1F; line-height:1.7; }
.bill-block strong{ font-size:15px; color:#4A2A1F; }

/* Items table */
.items-table{ width:100%; border-collapse:collapse; }
.items-table thead tr{ background:#4A2A1F; }
.items-table th{
    color:#e8c97a;
    text-align:left;
    padding:13px 16px;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:.5px;
}
.items-table th:last-child{ text-align:right; }
.items-table td{
    padding:14px 16px;
    border-bottom:1px solid #f0e6d6;
    font-size:14px;
    color:#4A2A1F;
}
.items-table td:last-child{ text-align:right; font-weight:700; }
.items-table tr:last-child td{ border-bottom:none; }

.inv-totals{
    margin-top:20px;
    border-top:2px solid #e8c97a;
    padding-top:16px;
}
.total-line{
    display:flex;
    justify-content:flex-end;
    gap:80px;
    padding:7px 0;
    font-size:14px;
    color:#7a6a55;
}
.total-line.grand{
    font-size:20px;
    font-weight:800;
    color:#4A2A1F;
    border-top:2px solid #4A2A1F;
    margin-top:8px;
    padding-top:14px;
}
.total-line.grand span:last-child{ color:#d79a3e; }

.inv-footer-note{
    margin-top:30px;
    padding:20px;
    background:#f9f4ed;
    border-radius:12px;
    font-size:13px;
    color:#7a6a55;
    line-height:1.6;
}
.inv-footer-note strong{ color:#4A2A1F; }

.success-banner{
    background:linear-gradient(135deg,#1a7a3a,#25a052);
    color:#fff;
    padding:16px 24px;
    border-radius:12px;
    margin-bottom:20px;
    display:flex;
    align-items:center;
    gap:14px;
    font-size:15px;
    font-weight:600;
}
.success-banner svg{ flex-shrink:0; }

@media print {
    .site-header, .top-bar, .inv-actions, .site-footer,
    .page-hero, .success-banner { display:none !important; }
    body{ background:#fff; }
    .inv-wrap{ margin:0; padding:0; }
    .invoice-card{ box-shadow:none; border-radius:0; }
    /* Hide browser-added URL, date, and page number in print header/footer */
    @page {
        margin: 12mm 10mm;
        size: A4 portrait;
    }
}
</style>

<div class="inv-wrap">

    <div class="success-banner">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        Order placed successfully! Your invoice is ready.
    </div>

    <div class="inv-actions">
        <a href="home.php" class="inv-actions btn-home">Back to Home</a>
        <a href="generate_invoice_pdf.php?order_id=<?php echo $order_id; ?>" class="inv-actions btn-print">Download Invoice (PDF)</a>
    </div>

    <div class="invoice-card">

        <!-- HEADER -->
        <div class="inv-header">
            <div class="company">
                <h2>SHREE RAM FLOUR MILL</h2>
                <p>Opp. Shree Ram Madhuli, Nana Bazar<br>
                   V.V. Nagar, Anand, Gujarat - 388001<br>
                   +91 9824337400 &nbsp;|&nbsp; shreeramflourmill.01@gmail.com</p>
            </div>
            <img src="imagess/logo.jpg.jpg" alt="Logo">
        </div>

        <!-- META -->
        <div class="inv-meta">
            <div class="inv-meta-left">
                <h1>INVOICE</h1>
                <p>Tax Invoice</p>
            </div>
            <div class="inv-meta-right">
                <div><strong>Invoice No:</strong> <?php echo $invoice_no; ?></div>
                <div><strong>Date:</strong> <?php echo $date; ?></div>
                <div><strong>Status:</strong> <span class="status-paid">Confirmed</span></div>
                <div><strong>Payment:</strong> <?php echo htmlspecialchars($payment); ?></div>
            </div>
        </div>

        <div class="inv-body">

            <!-- BILL TO / SHIP TO -->
            <div class="bill-cols">
                <div class="bill-block">
                    <h4>Bill To</h4>
                    <strong><?php echo htmlspecialchars(isset($address['name']) ? $address['name'] : (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '')); ?></strong>
                    <p>
                        <?php echo htmlspecialchars(isset($address['mobile']) ? $address['mobile'] : ''); ?><br>
                        <?php echo htmlspecialchars(isset($address['address']) ? $address['address'] : ''); ?><br>
                        <?php echo htmlspecialchars(isset($address['city']) ? $address['city'] : ''); ?>
                        <?php if(!empty($address['pincode'])){ echo ' - '.htmlspecialchars($address['pincode']); } ?>
                    </p>
                </div>
                <div class="bill-block">
                    <h4>Sold By</h4>
                    <strong>Shree Ram Flour Mill</strong>
                    <p>
                        Opp. Shree Ram Madhuli<br>
                        Nana Bazar, V.V. Nagar<br>
                        Anand, Gujarat - 388001
                    </p>
                </div>
            </div>

            <!-- ITEMS TABLE -->
            <table class="items-table" id="itemsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($inv_items)): ?>
                    <?php $i=1; foreach($inv_items as $it): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($it['product_name']); ?></td>
                        <td><?php echo $it['quantity']; ?> kg</td>
                        <td>&#8377;<?php echo $it['price']; ?></td>
                        <td>&#8377;<?php echo $it['price'] * $it['quantity']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td>1</td><td>Flour Products</td><td>—</td><td>—</td>
                        <td>&#8377;<?php echo $total; ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- TOTALS -->
            <div class="inv-totals">
                <div class="total-line"><span>Subtotal</span><span>&#8377;<?php echo $total; ?></span></div>
                <div class="total-line"><span>Delivery Charges</span><span style="color:#1a7a3a;font-weight:600;">Free</span></div>
                <div class="total-line grand"><span>Total Amount</span><span>&#8377;<?php echo $total; ?></span></div>
            </div>

            <div class="inv-footer-note">
                <strong>Terms &amp; Conditions:</strong> Thank you for shopping with Shree Ram Flour Mill.
                Goods once sold will not be taken back or exchanged. This is a computer-generated invoice and does not require a signature.
            </div>

        </div>
    </div>
</div>



<?php include "footer.php"; ?>
