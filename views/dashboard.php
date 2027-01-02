<?php
ob_start();
?>

<!-- 顶部标题卡片（和 home.php 完全一致的风格） -->
<div class="card shadow border-0 border-start border-5 border-dark mb-4">
    <div class="card-body">
        <h2 class="mb-1">Analytics Dashboard</h2>
        <p class="text-muted mb-0">AI-Powered Sales &amp; Performance Insights — The CACAO BAR</p>
    </div>
</div>

<!-- 1. Best-Selling Products -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-dark text-white d-flex align-items-center">
        <i class="bi bi-box-seam me-2"></i>
        <span>Best-Selling Products</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-3">
                <thead class="table-light">
                    <tr>
                        <th>Product ID</th>
                        <th>Product Name</th>
                        <th>Unit Price</th>
                        <th>Total Quantity Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bestSellingProducts as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['fld_product_num']) ?></td>
                            <td><?= htmlspecialchars($row['fld_product_name']) ?></td>
                            <td>RM <?= number_format($row['fld_product_price'], 2) ?></td>
                            <td><?= htmlspecialchars($row['total_quantity_sold']) ?></td>
                            <td class="fw-semibold">RM <?= number_format($row['total_revenue'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card bg-light border-0 border-start border-4 border-dark">
            <div class="card-body">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-stars me-1"></i> Gemini AI Analysis
                </h6>
                <p class="text-secondary mb-0 small"><?= nl2br(htmlspecialchars($productAnalysis)) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- 2. Sales by Staff -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-dark text-white d-flex align-items-center">
        <i class="bi bi-people me-2"></i>
        <span>Sales by Staff</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-3">
                <thead class="table-light">
                    <tr>
                        <th>Staff ID</th>
                        <th>Staff Name</th>
                        <th>Total Orders</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($salesByStaff as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['fld_staff_num']) ?></td>
                            <td><?= htmlspecialchars($row['fld_staff_name']) ?></td>
                            <td><?= htmlspecialchars($row['total_orders']) ?></td>
                            <td class="fw-semibold">RM <?= number_format($row['total_sales'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card bg-light border-0 border-start border-4 border-dark">
            <div class="card-body">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-stars me-1"></i> Gemini AI Analysis
                </h6>
                <p class="text-secondary mb-0 small"><?= nl2br(htmlspecialchars($staffAnalysis)) ?></p>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>