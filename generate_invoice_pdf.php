<?php
/*
 * SHREE RAM FLOUR MILL - Invoice PDF Generator
 * PHP 5.4 WAMP 2.4 COMPATIBLE
 * - No ?? operator (PHP 7.0+)
 * - No ... spread operator (PHP 5.6+ only in func calls)
 * - No [] short array (uses array())
 * - Pure PHP raw PDF, zero external libraries, 100% offline
 */
if(session_status() === PHP_SESSION_NONE){ session_start(); }
include "config.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

/* PHP 5.4 safe variable reads - NO ?? operator */
$order_id  = intval(isset($_GET['order_id'])            ? $_GET['order_id']            : (isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 0));
$total     = intval(isset($_SESSION['order_total'])     ? $_SESSION['order_total']     : 0);
$payment   = isset($_SESSION['payment_method'])         ? $_SESSION['payment_method']  : 'Cash on Delivery';
$address   = isset($_SESSION['delivery_address'])       ? $_SESSION['delivery_address']: array();
$inv_items = isset($_SESSION['invoice_items'])          ? $_SESSION['invoice_items']   : array();
$user_name = isset($_SESSION['user_name'])              ? $_SESSION['user_name']       : '';
$date_str  = date("d M Y");
$inv_no    = "SRF-" . str_pad($order_id, 5, '0', STR_PAD_LEFT);

/* PDF string escape */
function pe($s){
    return str_replace(
        array('\\',   '(',    ')',    "\r","\n"),
        array('\\\\','\\(', '\\)', '',   ''),
        (string)$s
    );
}

/* A4: 595 x 842 pt */
$PW=595; $PH=842; $ML=45; $MR=45; $CW=$PW-$ML-$MR; /* CW=505, right edge=550 */

/* ---- Colours as individual vars (NO spread operator in PHP 5.4) ---- */
$BR_r=0.290;$BR_g=0.165;$BR_b=0.122; /* #4A2A1F dark brown  */
$GO_r=0.843;$GO_g=0.604;$GO_b=0.243; /* #d79a3e gold        */
$LG_r=0.910;$LG_g=0.788;$LG_b=0.478; /* #e8c97a light gold  */
$VLG_r=1.000;$VLG_g=0.969;$VLG_b=0.902;/* #fff7e6 very light */
$CR_r=0.976;$CR_g=0.957;$CR_b=0.929; /* #f9f4ed cream       */
$DK_r=0.290;$DK_g=0.165;$DK_b=0.122; /* dark text           */
$GR_r=0.478;$GR_g=0.416;$GR_b=0.333; /* #7a6a55 grey        */
$GN_r=0.102;$GN_g=0.478;$GN_b=0.227; /* #1a7a3a green       */
$RA_r=0.992;$RA_g=0.969;$RA_b=0.933; /* row alternate       */

$S=""; /* content stream */

/* All helper functions use explicit r,g,b - NO spread ... */
function sfill(&$S,$r,$g,$b){ $S.=sprintf("%.3f %.3f %.3f rg\n",$r,$g,$b); }
function sstroke(&$S,$r,$g,$b){ $S.=sprintf("%.3f %.3f %.3f RG\n",$r,$g,$b); }
function slw(&$S,$w){ $S.=sprintf("%.2f w\n",$w); }
function srect(&$S,$x,$y,$w,$h,$op='f'){ $S.=sprintf("%.2f %.2f %.2f %.2f re %s\n",$x,$y,$w,$h,$op); }
function shline(&$S,$x1,$y,$x2){ $S.=sprintf("%.2f %.2f m %.2f %.2f l S\n",$x1,$y,$x2,$y); }
function stxt(&$S,$x,$y,$t,$sz,$bold=false,$r=0,$g=0,$b=0){
    $fn=$bold?2:1;
    $S.=sprintf("BT /F%d %.1f Tf %.3f %.3f %.3f rg %.2f %.2f Td (%s) Tj ET\n",
        $fn,$sz,$r,$g,$b,$x,$y,pe($t));
}

$y=$PH-36;

/* ==== 1. HEADER BAR ==== */
$HH=80;
sfill($S,$BR_r,$BR_g,$BR_b); srect($S,$ML,$y-$HH,$CW,$HH);
sfill($S,$GO_r,$GO_g,$GO_b); srect($S,$ML,$y-3,$CW,3); /* gold top stripe */

/* Logo - clipped to exact box */
$LOGO_SZ=52; $LOGO_X=$ML+10; $LOGO_Y=$y-$HH+($HH-$LOGO_SZ)/2;
$logoPath=dirname(__FILE__)."/imagess/logo.jpg.jpg";
if(!file_exists($logoPath)) $logoPath=dirname(__FILE__)."/logo.jpg.jpg";
$logoRaw=@file_get_contents($logoPath);
$hasLogo=($logoRaw&&strlen($logoRaw)>200);
if($hasLogo){
    $S.=sprintf("q %.2f %.2f %.2f %.2f re W n %.2f 0 0 %.2f %.2f %.2f cm /Im1 Do Q\n",
        $LOGO_X,$LOGO_Y,$LOGO_SZ,$LOGO_SZ,$LOGO_SZ,$LOGO_SZ,$LOGO_X,$LOGO_Y);
}

/* Company text - starts after logo */
$TX=$ML+$LOGO_SZ+20; /* =117 */
stxt($S,$TX,$y-20,"SHREE RAM FLOUR MILL",15,true,$GO_r,$GO_g,$GO_b);
stxt($S,$TX,$y-34,"Opp. Shree Ram Madhuli, Nana Bazar, V.V. Nagar",8,false,0.82,0.66,0.42);
stxt($S,$TX,$y-46,"Anand, Gujarat - 388001",8,false,0.82,0.66,0.42);
stxt($S,$TX,$y-58,"+91 9824337400  |  shreeramflourmill.01@gmail.com",7.5,false,0.78,0.60,0.38);

/* INVOICE label - right side, safely inside right edge (ends at ~542, edge=550) */
$INV_X=$ML+$CW-62; /* =488 */
stxt($S,$INV_X,$y-24,"INVOICE",14,true,$GO_r,$GO_g,$GO_b);
stxt($S,$INV_X,$y-38,$inv_no,8,false,0.85,0.76,0.55);
stxt($S,$INV_X,$y-50,$date_str,7.5,false,0.80,0.70,0.50);

$y-=$HH;
sfill($S,$GO_r,$GO_g,$GO_b); srect($S,$ML,$y-2,$CW,2); /* gold bottom stripe */
$y-=2;

/* ==== 2. META ROW ==== */
$MH=40;
sfill($S,$VLG_r,$VLG_g,$VLG_b); srect($S,$ML,$y-$MH,$CW,$MH);
slw($S,0.8); sstroke($S,$LG_r,$LG_g,$LG_b); shline($S,$ML,$y-$MH,$ML+$CW);
/* Vertical dividers */
slw($S,0.3); sstroke($S,$LG_r,$LG_g,$LG_b);
$dv=$CW/4;
$S.=sprintf("%.2f %.2f m %.2f %.2f l S\n",$ML+$dv,$y,$ML+$dv,$y-$MH);
$S.=sprintf("%.2f %.2f m %.2f %.2f l S\n",$ML+$dv*2,$y,$ML+$dv*2,$y-$MH);
$S.=sprintf("%.2f %.2f m %.2f %.2f l S\n",$ML+$dv*3,$y,$ML+$dv*3,$y-$MH);
$pad=10;
$c1x=$ML+$pad; $c2x=$ML+$dv+$pad; $c3x=$ML+$dv*2+$pad; $c4x=$ML+$dv*3+$pad;
$lblY=$y-13; $valY=$y-27;
stxt($S,$c1x,$lblY,"INVOICE DATE",6,true,0.60,0.50,0.38);
stxt($S,$c1x,$valY,$date_str,9,false,$DK_r,$DK_g,$DK_b);
stxt($S,$c2x,$lblY,"INVOICE NO",6,true,0.60,0.50,0.38);
stxt($S,$c2x,$valY,$inv_no,9,false,$DK_r,$DK_g,$DK_b);
stxt($S,$c3x,$lblY,"PAYMENT",6,true,0.60,0.50,0.38);
stxt($S,$c3x,$valY,pe($payment),9,false,$DK_r,$DK_g,$DK_b);
stxt($S,$c4x,$lblY,"STATUS",6,true,0.60,0.50,0.38);
stxt($S,$c4x,$valY,"CONFIRMED",9,true,$GN_r,$GN_g,$GN_b);
$y-=$MH+10;

/* ==== 3. BILL TO / SOLD BY ==== */
$BH=72; $BW=($CW-8)/2;
sfill($S,$CR_r,$CR_g,$CR_b);
srect($S,$ML,$y-$BH,$BW,$BH); srect($S,$ML+$BW+8,$y-$BH,$BW,$BH);
slw($S,0.5); sstroke($S,$LG_r,$LG_g,$LG_b);
srect($S,$ML,$y-$BH,$BW,$BH,'S'); srect($S,$ML+$BW+8,$y-$BH,$BW,$BH,'S');
sfill($S,$BR_r,$BR_g,$BR_b);
srect($S,$ML,$y-16,$BW,16); srect($S,$ML+$BW+8,$y-16,$BW,16);
stxt($S,$ML+8,$y-12,"BILL TO",8,true,$GO_r,$GO_g,$GO_b);
stxt($S,$ML+$BW+16,$y-12,"SOLD BY",8,true,$GO_r,$GO_g,$GO_b);

/* PHP 5.4 safe array access - NO ?? operator */
$bname=pe(isset($address['name'])    ?$address['name']    :$user_name);
$bmob =pe(isset($address['mobile'])  ?$address['mobile']  :'');
$baddr=pe(substr(isset($address['address'])?$address['address']:'',0,50));
$bcity_str=(isset($address['city'])?$address['city']:'');
$bpin_str =(isset($address['pincode'])&&$address['pincode']?' - '.$address['pincode']:'');
$bcity=pe($bcity_str.$bpin_str);

stxt($S,$ML+8,$y-28,$bname,10,true,$DK_r,$DK_g,$DK_b);
if($bmob)  stxt($S,$ML+8,$y-40,"Ph: $bmob",8,false,$GR_r,$GR_g,$GR_b);
if($baddr) stxt($S,$ML+8,$y-51,$baddr,7,false,$GR_r,$GR_g,$GR_b);
if($bcity) stxt($S,$ML+8,$y-61,$bcity,7,false,$GR_r,$GR_g,$GR_b);

$sx=$ML+$BW+16;
stxt($S,$sx,$y-28,"Shree Ram Flour Mill",10,true,$DK_r,$DK_g,$DK_b);
stxt($S,$sx,$y-40,"Opp. Shree Ram Madhuli",8,false,$GR_r,$GR_g,$GR_b);
stxt($S,$sx,$y-51,"Nana Bazar, V.V. Nagar",8,false,$GR_r,$GR_g,$GR_b);
stxt($S,$sx,$y-61,"Anand, Gujarat - 388001",8,false,$GR_r,$GR_g,$GR_b);
$y-=$BH+10;

/* ==== 4. TABLE HEADER ==== */
$THH=22;
sfill($S,$BR_r,$BR_g,$BR_b); srect($S,$ML,$y-$THH,$CW,$THH);
$C1=$ML+8; $C2=$ML+28; $C3=$ML+300; $C4=$ML+368; $C5=$ML+442;
stxt($S,$C1,$y-15,"#",8,true,$GO_r,$GO_g,$GO_b);
stxt($S,$C2,$y-15,"Product",8,true,$GO_r,$GO_g,$GO_b);
stxt($S,$C3,$y-15,"Qty",8,true,$GO_r,$GO_g,$GO_b);
stxt($S,$C4,$y-15,"Rate",8,true,$GO_r,$GO_g,$GO_b);
stxt($S,$C5,$y-15,"Amount",8,true,$GO_r,$GO_g,$GO_b);
$y-=$THH;

/* ==== 5. TABLE ROWS ==== */
$RH=20; $alt=false; $idx=1; $grand=0;
if(!empty($inv_items)){
    $rows=$inv_items;
} else {
    $rows=array(array('product_name'=>'Flour Products','quantity'=>0,'price'=>$total));
}
foreach($rows as $item){
    if($alt){ sfill($S,$RA_r,$RA_g,$RA_b); srect($S,$ML,$y-$RH,$CW,$RH); }
    slw($S,0.2); sstroke($S,0.88,0.80,0.65); shline($S,$ML,$y-$RH,$ML+$CW);
    $pname=pe(substr($item['product_name'],0,42));
    $qty=intval($item['quantity']); $price=intval($item['price']);
    $amt=($qty>0)?$qty*$price:$price; $grand+=$amt;
    stxt($S,$C1,$y-14,(string)$idx,8,false,$DK_r,$DK_g,$DK_b);
    stxt($S,$C2,$y-14,$pname,8,false,$DK_r,$DK_g,$DK_b);
    stxt($S,$C3,$y-14,($qty>0?"{$qty} kg":"-"),8,false,$GR_r,$GR_g,$GR_b);
    stxt($S,$C4,$y-14,"Rs.".number_format($price),8,false,$GR_r,$GR_g,$GR_b);
    stxt($S,$C5,$y-14,"Rs.".number_format($amt),8,true,$DK_r,$DK_g,$DK_b);
    $y-=$RH; $alt=!$alt; $idx++;
}
if($grand<=0) $grand=$total;

/* ==== 6. TOTALS ==== */
$y-=6; slw($S,1.2); sstroke($S,$LG_r,$LG_g,$LG_b); shline($S,$ML,$y,$ML+$CW); $y-=6;
stxt($S,$C4,$y-13,"Subtotal:",8,false,$GR_r,$GR_g,$GR_b);
stxt($S,$C5,$y-13,"Rs.".number_format($grand),8,false,$DK_r,$DK_g,$DK_b); $y-=20;
stxt($S,$C4,$y-13,"Delivery:",8,false,$GR_r,$GR_g,$GR_b);
stxt($S,$C5,$y-13,"FREE",8,true,$GN_r,$GN_g,$GN_b); $y-=20;
sfill($S,$BR_r,$BR_g,$BR_b); srect($S,$ML+285,$y-24,$CW-285,24);
stxt($S,$C4-8,$y-17,"TOTAL AMOUNT:",9,true,$GO_r,$GO_g,$GO_b);
stxt($S,$C5-5,$y-17,"Rs.".number_format($grand),11,true,$GO_r,$GO_g,$GO_b);
$y-=32;

/* ==== 7. TERMS ==== */
$y-=6;
sfill($S,$CR_r,$CR_g,$CR_b); srect($S,$ML,$y-30,$CW,30);
slw($S,0.5); sstroke($S,$LG_r,$LG_g,$LG_b); srect($S,$ML,$y-30,$CW,30,'S');
stxt($S,$ML+8,$y-12,"Terms: Goods once sold will not be taken back or exchanged.",7,false,$GR_r,$GR_g,$GR_b);
stxt($S,$ML+8,$y-23,"Computer-generated invoice. Does not require a physical signature.",7,false,$GR_r,$GR_g,$GR_b);
$y-=42;

/* ==== 8. FOOTER ==== */
slw($S,0.8); sstroke($S,$LG_r,$LG_g,$LG_b); shline($S,$ML,$y,$ML+$CW); $y-=14;
stxt($S,$ML,$y,"Thank you for shopping with Shree Ram Flour Mill!",9,true,$BR_r,$BR_g,$BR_b);
stxt($S,$ML+$CW-112,$y,"Quality Flour Since 1991",8,false,$GO_r,$GO_g,$GO_b);

/* ==== BUILD PDF - 6 objects ==== */
$streamLen=strlen($S);
$obj=array();
$obj[1]="1 0 obj\n<</Type /Catalog /Pages 2 0 R>>\nendobj\n";
$obj[2]="2 0 obj\n<</Type /Pages /Kids [5 0 R] /Count 1>>\nendobj\n";
$obj[3]="3 0 obj\n<</Font <</F1 <</Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding>> /F2 <</Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding>>>> >>\nendobj\n";
if($hasLogo){
    $imgLen=strlen($logoRaw);
    $obj[4]="4 0 obj\n<</Type /XObject /Subtype /Image /Width 853 /Height 1280 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length $imgLen>>\nstream\n".$logoRaw."\nendstream\nendobj\n";
} else {
    $obj[4]="4 0 obj\n<</Type /XObject /Subtype /Image /Width 1 /Height 1 /ColorSpace /DeviceGray /BitsPerComponent 8 /Length 1>>\nstream\n\xff\nendstream\nendobj\n";
}
$obj[5]="5 0 obj\n<</Type /Page /Parent 2 0 R /MediaBox [0 0 $PW $PH] /Contents 6 0 R /Resources <</Font 3 0 R /XObject <</Im1 4 0 R>>>> >>\nendobj\n";
$obj[6]="6 0 obj\n<</Length $streamLen>>\nstream\n$S\nendstream\nendobj\n";

$pdf="%PDF-1.4\n"; $offs=array(); $off=strlen($pdf);
for($i=1;$i<=6;$i++){ $offs[$i]=$off; $pdf.=$obj[$i]; $off+=strlen($obj[$i]); }
$xref="xref\n0 7\n0000000000 65535 f \n";
for($i=1;$i<=6;$i++) $xref.=sprintf("%010d 00000 n \n",$offs[$i]);
$pdf.=$xref."trailer\n<</Size 7 /Root 1 0 R>>\nstartxref\n$off\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Invoice-'.$inv_no.'.pdf"');
header('Content-Length: '.strlen($pdf));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');
echo $pdf;
exit();
