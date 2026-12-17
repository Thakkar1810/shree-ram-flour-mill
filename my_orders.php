<?php
$pageTitle = "My Orders";
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
include "config.php";
$uid = intval($_SESSION['user_id']);

/* Fetch all orders for this user */
$orders_res = mysqli_query($conn,
    "SELECT * FROM orders WHERE user_id=$uid ORDER BY order_date DESC"
);
include "header.php";
?>
<style>
.ord-hero{
    background:linear-gradient(135deg,#4A2A1F,#6b4b2a);
    color:#fff;
    padding:46px 30px;
    text-align:center;
}
.ord-hero h1{ font-size:36px; margin-bottom:8px; }
.ord-hero p{ color:#e8c97a; font-size:15px; }

.ord-section{
    max-width:950px;
    margin:40px auto 70px;
    padding:0 24px;
}

/* Empty state */
.ord-empty{
    text-align:center;
    padding:70px 20px;
    background:#fff;
    border-radius:18px;
    box-shadow:0 4px 20px rgba(0,0,0,.07);
}
.ord-empty svg{ margin-bottom:20px; opacity:.35; }
.ord-empty h3{ font-size:22px; color:#4A2A1F; margin-bottom:8px; }
.ord-empty p{ color:#9a7a55; margin-bottom:24px; }
.ord-empty a{
    display:inline-block;
    background:#d79a3e;
    color:#fff;
    padding:12px 28px;
    border-radius:10px;
    font-weight:700;
    font-size:15px;
    transition:background .2s;
}
.ord-empty a:hover{ background:#c08830; }

/* Order card */
.ord-card{
    background:#fff;
    border-radius:16px;
    box-shadow:0 4px 18px rgba(0,0,0,.08);
    margin-bottom:22px;
    overflow:hidden;
    border:1px solid #f0e6d6;
}
.ord-card-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;
    padding:16px 22px;
    background:#fff7ee;
    border-bottom:1px solid #f0e0c8;
}
.ord-head-left{ display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
.ord-id{
    font-size:15px;
    font-weight:800;
    color:#4A2A1F;
}
.ord-date{
    font-size:13px;
    color:#9a7a55;
    display:flex;
    align-items:center;
    gap:5px;
}
.ord-status{
    display:inline-block;
    padding:4px 13px;
    border-radius:20px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.4px;
}
.st-pending  { background:#fff3cd; color:#856404; }
.st-delivered{ background:#d1f0e0; color:#155724; }
.st-cancelled{ background:#f8d7da; color:#721c24; }

.ord-card-body{ padding:18px 22px; }

.ord-meta{
    display:flex;
    gap:24px;
    flex-wrap:wrap;
    margin-bottom:16px;
    padding-bottom:14px;
    border-bottom:1px dashed #e8d5b8;
}
.ord-meta-item{ display:flex; flex-direction:column; gap:2px; }
.ord-meta-label{ font-size:11px; color:#9a7a55; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }
.ord-meta-val{ font-size:14px; font-weight:700; color:#4A2A1F; }

/* Toggle items button */
.toggle-items-btn{
    background:none;
    border:1.5px solid #d79a3e;
    color:#d79a3e;
    padding:7px 16px;
    border-radius:8px;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:6px;
    transition:all .2s;
}
.toggle-items-btn:hover{ background:#d79a3e; color:#fff; }
.toggle-items-btn .arrow{ transition:transform .25s; }
.toggle-items-btn.open .arrow{ transform:rotate(180deg); }

/* Items table */
.items-wrap{ display:none; margin-top:16px; }
.items-wrap.open{ display:block; }
.items-table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
}
.items-table th{
    background:#4A2A1F;
    color:#e8c97a;
    padding:10px 14px;
    text-align:left;
    font-size:12px;
    font-weight:700;
    letter-spacing:.5px;
}
.items-table th:last-child{ text-align:right; }
.items-table td{
    padding:10px 14px;
    border-bottom:1px solid #f3e9d8;
    color:#4A2A1F;
}
.items-table td:last-child{ text-align:right; font-weight:700; }
.items-table tr:nth-child(even) td{ background:#fffbf4; }
.items-table tr:last-child td{ border-bottom:none; }

/* Card footer */
.ord-card-foot{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:12px;
    padding:14px 22px;
    background:#fdf8f2;
    border-top:1px solid #f0e0c8;
}
.ord-total{
    font-size:16px;
    font-weight:800;
    color:#4A2A1F;
}
.ord-total span{ color:#d79a3e; }

.btn-dl-invoice{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#d79a3e;
    color:#fff;
    padding:10px 20px;
    border-radius:9px;
    font-size:14px;
    font-weight:700;
    transition:background .2s;
    text-decoration:none;
}
.btn-dl-invoice:hover{ background:#c08830; }
.btn-dl-invoice svg{ flex-shrink:0; }

.no-invoice-note{
    font-size:12px;
    color:#b08a55;
    font-style:italic;
}

/* Page heading row */
.ord-top-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:24px;
    flex-wrap:wrap;
    gap:10px;
}
.ord-top-row h2{ font-size:22px; color:#4A2A1F; font-weight:800; }
.ord-count-badge{
    background:#d79a3e;
    color:#fff;
    padding:4px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:700;
}
</style>

<div class="ord-hero">
    <h1>My Orders</h1>
    <p>View your order history and download invoices</p>
</div>

<div class="ord-section">
<?php
$total_orders = mysqli_num_rows($orders_res);
if($total_orders === 0):
?>
    <div class="ord-empty">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#4A2A1F" stroke-width="1.2">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        <h3>No Orders Yet</h3>
        <p>You haven't placed any orders. Start shopping!</p>
        <a href="product.php">Browse Products</a>
    </div>
<?php else: ?>

    <div class="ord-top-row">
        <h2>Your Orders</h2>
        <span class="ord-count-badge"><?php echo $total_orders; ?> order<?php echo $total_orders > 1 ? 's' : ''; ?></span>
    </div>

<?php
mysqli_data_seek($orders_res, 0);
while($order = mysqli_fetch_assoc($orders_res)):
    $oid     = intval($order['id']);
    $odate   = date("d M Y, h:i A", strtotime($order['order_date']));
    $ostatus = $order['status'];
    $ototal  = intval($order['total']);
    $opay    = $order['payment_method'];
    $inv_no  = "SRF-" . str_pad($oid, 5, '0', STR_PAD_LEFT);

    /* Badge class */
    $badge = 'st-pending';
    if($ostatus === 'Delivered') $badge = 'st-delivered';
    elseif($ostatus === 'Cancelled') $badge = 'st-cancelled';

    /* Fetch order items */
    $items_res = mysqli_query($conn,
        "SELECT product_name, quantity, price FROM order_items WHERE order_id=$oid"
    );
    $items      = [];
    $item_count = 0;
    while($it = mysqli_fetch_assoc($items_res)){ $items[] = $it; $item_count++; }
    $has_items = ($item_count > 0);
?>
    <div class="ord-card">
        <!-- HEAD -->
        <div class="ord-card-head">
            <div class="ord-head-left">
                <div class="ord-id"><?php echo $inv_no; ?></div>
                <div class="ord-date">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?php echo $odate; ?>
                </div>
            </div>
            <span class="ord-status <?php echo $badge; ?>"><?php echo htmlspecialchars($ostatus); ?></span>
        </div>

        <!-- BODY -->
        <div class="ord-card-body">
            <div class="ord-meta">
                <div class="ord-meta-item">
                    <span class="ord-meta-label">Payment</span>
                    <span class="ord-meta-val"><?php echo htmlspecialchars($opay); ?></span>
                </div>
                <div class="ord-meta-item">
                    <span class="ord-meta-label">Amount</span>
                    <span class="ord-meta-val">&#8377;<?php echo number_format($ototal); ?></span>
                </div>
                <div class="ord-meta-item">
                    <span class="ord-meta-label">Items</span>
                    <span class="ord-meta-val"><?php echo $has_items ? $item_count . ' item' . ($item_count > 1 ? 's' : '') : '—'; ?></span>
                </div>
            </div>

            <?php if($has_items): ?>
            <!-- Toggle items button -->
            <button class="toggle-items-btn" onclick="toggleItems(<?php echo $oid; ?>, this)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                View Items
                <svg class="arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
            </button>

            <!-- Items table (hidden by default) -->
            <div class="items-wrap" id="items-<?php echo $oid; ?>">
                <table class="items-table">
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
                    <?php $idx = 1; foreach($items as $it): ?>
                        <tr>
                            <td><?php echo $idx++; ?></td>
                            <td><?php echo htmlspecialchars($it['product_name']); ?></td>
                            <td><?php echo intval($it['quantity']); ?> kg</td>
                            <td>&#8377;<?php echo intval($it['price']); ?></td>
                            <td>&#8377;<?php echo intval($it['quantity']) * intval($it['price']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- FOOTER -->
        <div class="ord-card-foot">
            <div class="ord-total">Total: <span>&#8377;<?php echo number_format($ototal); ?></span></div>
            <?php if($has_items): ?>
            <a href="my_order_pdf.php?order_id=<?php echo $oid; ?>" class="btn-dl-invoice">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download Invoice
            </a>
            <?php else: ?>
            <span class="no-invoice-note">Invoice not available for this order</span>
            <?php endif; ?>
        </div>
    </div>
<?php endwhile; ?>

<?php endif; ?>
</div>

<script>
function _hc2(el,c){ return (' '+el.className+' ').indexOf(' '+c+' ')!==-1; }
function _tc2(el,c){ if(_hc2(el,c)) el.className=(' '+el.className+' ').replace(' '+c+' ',' ').replace(/^\s+|\s+$/g,''); else el.className+=' '+c; }
function toggleItems(oid, btn){
    var wrap = document.getElementById('items-' + oid);
    var isOpen = _hc2(wrap,'open');
    _tc2(wrap,'open');
    _tc2(btn,'open');
    /* Update text node inside button */
    var nodes = btn.childNodes;
    for(var i=0;i<nodes.length;i++){
        if(nodes[i].nodeType===3 && nodes[i].nodeValue.indexOf('Items')!==-1){
            nodes[i].nodeValue = isOpen ? ' View Items' : ' Hide Items';
            break;
        }
    }
}
</script>

<?php include "footer.php"; ?>
