</main><!-- end .adm-main -->
</div><!-- end .adm-layout -->

<style>
/* ===== SHARED ADMIN STYLES ===== */
.adm-card{
    background:#fff;border-radius:14px;
    box-shadow:0 3px 16px rgba(0,0,0,.07);
    overflow:hidden;margin-bottom:24px;
}
.adm-card-header{
    background:#2d1a0e;color:#e8c97a;
    padding:16px 24px;
    display:flex;align-items:center;justify-content:space-between;
    font-size:15px;font-weight:700;
}
.adm-card-header a{
    font-size:13px;color:#e8c97a;
    border:1px solid rgba(232,201,122,.4);
    padding:6px 14px;border-radius:6px;
    transition:background .15s;
}
.adm-card-header a:hover{background:rgba(232,201,122,.15);}
.adm-card-body{padding:0;}

/* Stats grid */
.adm-stats{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:18px;margin-bottom:24px;
}
.adm-stat{
    background:#fff;border-radius:14px;
    padding:20px;
    box-shadow:0 3px 16px rgba(0,0,0,.07);
    display:flex;flex-direction:column;gap:8px;
    border-left:4px solid #d79a3e;
    transition:transform .2s;
}
.adm-stat:hover{transform:translateY(-3px);}
.adm-stat.red{border-left-color:#c0392b;}
.adm-stat.green{border-left-color:#1a7a3a;}
.adm-stat.blue{border-left-color:#2980b9;}
.adm-stat-label{font-size:12px;text-transform:uppercase;letter-spacing:.6px;color:#9a7a55;font-weight:600;}
.adm-stat-val{font-size:28px;font-weight:800;color:#2d1a0e;line-height:1;}
.adm-stat-sub{font-size:12px;color:#9a7a55;}

/* Table */
.adm-table{width:100%;border-collapse:collapse;}
.adm-table thead tr{background:#f9f3eb;}
.adm-table th{
    padding:12px 16px;text-align:left;
    font-size:12px;text-transform:uppercase;letter-spacing:.5px;
    color:#6b4b2a;font-weight:700;border-bottom:2px solid #e8c97a;
}
.adm-table td{
    padding:13px 16px;border-bottom:1px solid #f0e6d6;
    font-size:14px;color:#2d1a0e;vertical-align:middle;
}
.adm-table tr:last-child td{border-bottom:none;}
.adm-table tr:hover td{background:#fdf6ee;}

/* Badges */
.badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;}
.badge-pending{background:#fff3cd;color:#856404;}
.badge-delivered{background:#d1f7e0;color:#1a7a3a;}
.badge-cancelled{background:#ffe0e0;color:#c0392b;}

/* Buttons */
.adm-btn{
    display:inline-flex;align-items:center;gap:6px;
    padding:8px 16px;border-radius:8px;border:none;
    font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;
    text-decoration:none;
}
.adm-btn-primary{background:#d79a3e;color:#fff;}
.adm-btn-primary:hover{background:#c08830;}
.adm-btn-danger{background:#c0392b;color:#fff;}
.adm-btn-danger:hover{background:#a93226;}
.adm-btn-success{background:#1a7a3a;color:#fff;}
.adm-btn-success:hover{background:#156030;}
.adm-btn-outline{background:transparent;border:1.5px solid #d79a3e;color:#d79a3e;}
.adm-btn-outline:hover{background:#d79a3e;color:#fff;}

/* Form */
.adm-form-group{margin-bottom:16px;}
.adm-form-group label{
    display:block;font-size:12px;font-weight:700;
    color:#6b4b2a;text-transform:uppercase;letter-spacing:.4px;margin-bottom:7px;
}
.adm-form-group input,
.adm-form-group select,
.adm-form-group textarea{
    width:100%;padding:11px 14px;
    border:1.5px solid #e8c97a;border-radius:9px;
    font-size:14px;background:#fffdf8;
    outline:none;color:#2d1a0e;
    transition:border .2s;font-family:inherit;
}
.adm-form-group input:focus,
.adm-form-group select:focus,
.adm-form-group textarea:focus{border-color:#d79a3e;}
.adm-form-row{display:flex;gap:16px;}
.adm-form-row .adm-form-group{flex:1;}

/* Search bar */
.adm-search{
    display:flex;align-items:center;
    background:#fff;border:1.5px solid #e8c97a;
    border-radius:9px;overflow:hidden;
    width:260px;
}
.adm-search input{
    border:none;background:transparent;
    padding:9px 14px;font-size:14px;outline:none;
    flex:1;color:#2d1a0e;font-family:inherit;
}
.adm-search button{
    background:#d79a3e;border:none;
    padding:9px 14px;cursor:pointer;color:#fff;
}

/* Status select inline */
.status-select{
    padding:6px 10px;border-radius:7px;
    border:1.5px solid #e8c97a;background:#fffdf8;
    font-size:13px;font-weight:600;color:#2d1a0e;
    cursor:pointer;outline:none;
}
.status-select:focus{border-color:#d79a3e;}
</style>
</body>
</html>
