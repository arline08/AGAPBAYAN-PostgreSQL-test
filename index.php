<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/header.php';

// Reusable function for retrieving database counts
function scalar(PDO $pdo, string $sql): int
{
    try {
        return (int) $pdo->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

// Dashboard Statistics
$residents = scalar(
    $pdo,
    "SELECT COUNT(*) FROM residents"
);

$reports = scalar(
    $pdo,
    "SELECT COUNT(*) FROM health_reports
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)"
);

$items = scalar(
    $pdo,
    "SELECT COUNT(*) FROM inventory"
);

$alerts = scalar(
    $pdo,
    "SELECT COUNT(*) FROM inventory
     WHERE quantity <= reorder_level
     OR expiry_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)"
);

$pending = scalar(
    $pdo,
    "SELECT COUNT(*) FROM health_reports
     WHERE status = 'Pending'"
);

// Community Risk Map - Reports per Purok
$purokReports = [
    'Purok 1' => 0,
    'Purok 2' => 0,
    'Purok 3' => 0
];

try {
    $stmt = $pdo->query("
        SELECT area, COUNT(*) AS total
        FROM health_reports
        WHERE area IN ('Purok 1', 'Purok 2', 'Purok 3')
        GROUP BY area
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $purokReports[$row['area']] = (int) $row['total'];
    }
} catch (Throwable $e) {
    // Keep default counts at zero if query fails
}

// Recent Community Reports
$recent = $pdo->query("
    SELECT report_type, area, status, created_at
    FROM health_reports
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll();

// Inventory Alerts
$inventoryAlerts = $pdo->query("
    SELECT item_name, quantity, reorder_level, expiry_date
    FROM inventory
    WHERE quantity <= reorder_level
       OR expiry_date <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)
    ORDER BY expiry_date
    LIMIT 4
")->fetchAll();

// Health Report Categories
$trendRows = $pdo->query("
    SELECT report_type, COUNT(*) total
    FROM health_reports
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY report_type
    ORDER BY total DESC
    LIMIT 6
")->fetchAll();

$trendLabels = array_column($trendRows, 'report_type');

$trendValues = array_map(
    'intval',
    array_column($trendRows, 'total')
);

// Monthly Health Report Trends
$monthRows = $pdo->query("
    SELECT
        DATE_FORMAT(created_at, '%b') month_label,
        COUNT(*) total
    FROM health_reports
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY
        YEAR(created_at),
        MONTH(created_at),
        DATE_FORMAT(created_at, '%b')
    ORDER BY MIN(created_at)
")->fetchAll();

$monthLabels = array_column($monthRows, 'month_label');

$monthValues = array_map(
    'intval',
    array_column($monthRows, 'total')
);
?>
<div class="dashboard-reference">
  <header class="dr-heading">
    <div><div class="dr-eyebrow">AGAPBAYAN · COMMUNITY HEALTH</div><h1>Population Health Overview</h1><p>Monitor community health records, reports, and community resources.</p></div>
    <a class="btn btn-primary dr-add" href="health-reports.php"><i class="fa-solid fa-plus"></i> Add health report</a>
  </header>

  <section class="dr-overview-grid">
    <div class="dr-stat-grid">
      <article class="dr-stat-card dr-green"><div class="dr-stat-top"><span class="dr-icon"><i class="fa-solid fa-users"></i></span><span class="dr-tag">Registry</span></div><strong><?= number_format($residents) ?></strong><b>Registered residents</b><small>Records in the resident registry</small><div class="dr-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
      <article class="dr-stat-card dr-red"><div class="dr-stat-top"><span class="dr-icon"><i class="fa-solid fa-notes-medical"></i></span><span class="dr-tag">Last 30 days</span></div><strong><?= number_format($reports) ?></strong><b>Health reports</b><small><?= number_format($pending) ?> awaiting review</small><div class="dr-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
      <article class="dr-stat-card dr-blue"><div class="dr-stat-top"><span class="dr-icon"><i class="fa-solid fa-boxes-stacked"></i></span><span class="dr-tag">Catalog</span></div><strong><?= number_format($items) ?></strong><b>Inventory items</b><small>Medicines, vaccines &amp; supplies</small><div class="dr-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
      <article class="dr-stat-card dr-amber"><div class="dr-stat-top"><span class="dr-icon"><i class="fa-solid fa-triangle-exclamation"></i></span><span class="dr-tag">Needs attention</span></div><strong><?= number_format($alerts) ?></strong><b>Inventory alerts</b><small>Low stock or approaching expiry</small><div class="dr-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
    </div>
    <article class="panel dr-surveillance">
      <div class="panel-heading"><div><h3>Disease surveillance</h3><p>Monthly community health reports</p></div><div class="dr-chart-key"><span><i class="dr-key-red"></i>Report volume</span><span><i class="dr-key-blue"></i>Monthly trend</span></div></div>
      <div class="chart-wrap dr-big-chart"><canvas id="trendChart"></canvas></div>
      <script>window.trendData={labels:<?= json_encode($monthLabels) ?>,values:<?= json_encode($monthValues) ?>};</script>
      <div class="dr-chart-foot"><span>Based on recorded health reports</span><a href="analytics.php">View analytics <i class="fa-solid fa-arrow-right"></i></a></div>
    </article>
  </section>

  <style>

/* Dashboard spacing: scoped to the revised lower layout */
.dashboard-reference .dr-main-grid.dr-spacious {grid-template-columns:minmax(0,1fr);gap:18px;}
.dashboard-reference .dr-spacious .dr-insight-cards {gap:14px;}
.dashboard-reference .dr-spacious .dr-lower-grid {grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:18px;align-items:stretch;}
.dashboard-reference .dr-spacious .panel {padding:20px;min-width:0;}
.dashboard-reference .dr-spacious .dr-map-panel .dr-map-box {height:400px;min-height:400px;flex:none;}
.dashboard-reference .dr-spacious .map-foot {flex-wrap:wrap;gap:10px 18px;}
.dashboard-reference .dr-spacious .panel-heading {gap:12px;flex-wrap:wrap;margin-bottom:16px;}
.dashboard-reference .dr-spacious .panel-heading h3 {font-size:14px;}
.dashboard-reference .dr-spacious .panel-heading p {font-size:11px;}
.dashboard-reference .dr-spacious .dr-data-table th,.dashboard-reference .dr-spacious .dr-data-table td {padding:12px 10px;font-size:11px;}
.dashboard-reference .dr-spacious .dr-data-table {min-width:390px;}
.dashboard-reference .dr-spacious .dr-watch-row {gap:10px;padding:12px 0;flex-wrap:wrap;}
.dashboard-reference .dr-spacious .dr-watch-row > div {flex:1;min-width:100px;overflow-wrap:anywhere;}
.dashboard-reference .dr-spacious .dr-watch-row b,.dashboard-reference .dr-spacious .dr-watch-row small,.dashboard-reference .dr-spacious .dr-watch-row em {font-size:11px;}
.dashboard-reference .dr-spacious .dr-watch-row em {margin-left:auto;white-space:nowrap;}
.dashboard-reference .dr-spacious .dr-category-area {margin:0;padding:0;border:0;}
.dashboard-reference .dr-spacious .dr-donut-line {display:grid;grid-template-columns:minmax(0,220px) minmax(0,1fr);gap:24px;align-items:center;}
.dashboard-reference .dr-spacious .dr-donut {position:relative;width:100%;height:180px;}
.dashboard-reference .dr-spacious .legend-list {min-width:0;overflow-wrap:anywhere;}
@media(max-width:1100px){.dashboard-reference .dr-spacious .dr-lower-grid{grid-template-columns:minmax(0,1fr);}}
@media(max-width:600px){.dashboard-reference .dr-spacious .dr-donut-line{grid-template-columns:minmax(0,1fr);}.dashboard-reference .dr-spacious .dr-map-panel .dr-map-box{height:300px;min-height:300px;}.dashboard-reference .dr-spacious .panel{padding:14px;}.dashboard-reference .dr-spacious .map-note{margin-left:0;}}
  </style>
  <section class="dr-main-grid dr-spacious">
      <section class="dr-insight-cards">
        <article class="panel dr-mini-panel"><div class="dr-mini-head"><span>Report categories</span><i class="fa-solid fa-chart-pie"></i></div><strong><?= count($trendLabels) ?></strong><p>Most frequently recorded concerns</p><a href="health-reports.php">View reports <i class="fa-solid fa-arrow-right"></i></a></article>
        <article class="panel dr-mini-panel"><div class="dr-mini-head"><span>Pending reviews</span><i class="fa-regular fa-clock"></i></div><strong><?= number_format($pending) ?></strong><p>Reports awaiting review</p><a href="health-reports.php">Review reports <i class="fa-solid fa-arrow-right"></i></a></article>
        <article class="panel dr-mini-panel"><div class="dr-mini-head"><span>Inventory alerts</span><i class="fa-solid fa-capsules"></i></div><strong><?= number_format($alerts) ?></strong><p>Items needing attention</p><a href="inventory.php">Manage stock <i class="fa-solid fa-arrow-right"></i></a></article>
      </section>

    <article class="panel dr-map-panel">
      <div class="panel-heading"><div><h3>Community risk map</h3><p>Report locations · Barangay San Francisco</p></div><a class="text-link" href="mapping.php">Open map <i class="fa-solid fa-arrow-right"></i></a></div>
     
<div id="dashboardMap" class="map-box dr-map-box"></div>

<script>
window.purokData = <?= json_encode(
    $purokReports,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;
</script>

<div class="map-foot">
    <?php foreach ($purokReports as $purok => $total): ?>
        <span>
            <i class="map-dot" style="background: <?= ['Purok 1' => '#3498db', 'Purok 2' => '#2ecc71', 'Purok 3' => '#f39c12'][$purok] ?>"></i>
            <?= htmlspecialchars($purok) ?>: <?= number_format($total) ?> reports
        </span>
    <?php endforeach; ?>
    <span class="map-note">Based on recorded reports</span>
</div>

    </article>

      <section class="dr-lower-grid">
        <article class="panel dr-recent-panel">
          <div class="panel-heading"><div><h3>Recent community reports</h3><p>Latest submissions for review</p></div><a class="text-link" href="health-reports.php">See all</a></div>
          <div class="table-responsive"><table class="data-table dr-data-table"><thead><tr><th>Report</th><th>Area</th><th>Date</th><th>Status</th></tr></thead><tbody>
          <?php if (!$recent): ?><tr><td colspan="4" class="empty-state">No reports recorded yet.</td></tr><?php endif; ?>
          <?php foreach ($recent as $r): ?><tr><td><b><?= htmlspecialchars($r['report_type']) ?></b></td><td><?= htmlspecialchars($r['area'] ?: 'Not specified') ?></td><td><?= date('M d, Y', strtotime($r['created_at'])) ?></td><td><span class="status <?= strtolower(htmlspecialchars($r['status'])) ?>"><?= htmlspecialchars($r['status']) ?></span></td></tr><?php endforeach; ?>
          </tbody></table></div>
        </article>
        <article class="panel dr-watch-panel">
          <div class="panel-heading"><div><h3>Inventory watchlist</h3><p>Stock and expiry reminders</p></div><a class="text-link" href="inventory.php">Manage</a></div>
          <div class="dr-watch-list">
          <?php if (!$inventoryAlerts): ?><div class="empty-state">No items need attention.</div><?php endif; ?>
          <?php foreach ($inventoryAlerts as $it): ?><?php $low = $it['quantity'] <= $it['reorder_level']; ?><div class="dr-watch-row"><span class="dr-watch-icon <?= $low ? 'low' : 'expiry' ?>"><i class="fa-solid fa-capsules"></i></span><div><b><?= htmlspecialchars($it['item_name']) ?></b><small><?= (int)$it['quantity'] ?> in stock · Expires <?= $it['expiry_date'] ? date('M Y', strtotime($it['expiry_date'])) : 'Not set' ?></small></div><em><?= $low ? 'Low stock' : 'Check expiry' ?></em></div><?php endforeach; ?>
          </div>
        </article>
      </section>
      <article class="panel dr-category-panel">
          <div class="dr-category-area"><div class="dr-category-title"><b>Report category distribution</b><span>Last 6 months</span></div><div class="dr-donut-line"><div class="dr-donut"><canvas id="categoryChart"></canvas></div><div class="legend-list" id="categoryLegend"></div></div></div>
          <script>window.categoryData={labels:<?= json_encode($trendLabels) ?>,values:<?= json_encode($trendValues) ?>};</script>
      </article>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
