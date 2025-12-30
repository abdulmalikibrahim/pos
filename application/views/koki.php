<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kitchen Display System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { background-color: #212529; color: white; }
        .card-order { background-color: #343a40; border: 1px solid #454d55; margin-bottom: 10px; }
        .btn-finish { width: 100px; }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4">👨‍🍳 Daftar Pesanan Masuk (Kitchen)</h2>
    <hr>
    <div class="table-responsive">
        <table class="table table-dark table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Nama Menu</th>
                    <th>Qty</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="order-list">
			</tbody>
        </table>
    </div>
</div>

<script>
function loadOrders() {
    $.getJSON("<?= base_url("api/get_cooking_orders"); ?>", function(data) {
        let rows = "";
        if(data.length === 0) { rows = "<tr><td colspan='4' class='text-center'>Belum ada pesanan...</td></tr>"; }
        $.each(data, function(i, item) {
            rows += `<tr>
                <td>${item.id_transaction}</td>
                <td class="fw-bold text-warning">${item.menu}</td>
                <td class="fw-bold text-warning">${item.qty}</td>
                <td>
                    <button class="btn btn-success btn-sm btn-finish" onclick="finishOrder(${item.id})">
                        FINISH
                    </button>
                </td>
            </tr>`;
        });
        $("#order-list").html(rows);
    });
}

function finishOrder(id) {
    if(confirm("Pesanan sudah siap disajikan?")) {
        $.post("<?= base_url("api/mark_as_finish"); ?>", { id: id }, function(res) {
            let result = JSON.parse(res);
            if(result.success) {
                loadOrders(); // Refresh tabel
            }
        });
    }
}

// Auto refresh tiap 5 detik biar koki gak usah F5
setInterval(loadOrders, 5000);
loadOrders(); // Load pertama kali
</script>
</body>
</html>
