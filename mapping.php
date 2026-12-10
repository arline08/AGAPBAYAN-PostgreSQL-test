<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

// Database connection
require_once __DIR__ . '/config/database.php';

// Page title
$pageTitle = 'Illness Mapping';

// Fetch recent health reports
$rows = $pdo->query("
    SELECT
        id,
        report_type,
        area,
        description,
        created_at
    FROM health_reports
    WHERE area IN ('Purok 1', 'Purok 2', 'Purok 3')
    ORDER BY created_at DESC, id DESC
    LIMIT 100
")->fetchAll();

// All recorded reports per mapped area (same scope as dashboard).
$purokReports = ['Purok 1' => 0, 'Purok 2' => 0, 'Purok 3' => 0];
foreach ($pdo->query("SELECT area, COUNT(*) AS total FROM health_reports WHERE area IN ('Purok 1', 'Purok 2', 'Purok 3') GROUP BY area") as $row) {
    $purokReports[$row['area']] = (int) $row['total'];
}

// Page header
require_once __DIR__ . '/includes/header.php';

?>

<!-- Welcome Section -->
<section class="welcome-row">
    <div>
        <div class="eyebrow">GEOGRAPHIC MONITORING</div>

        <h1>Illness & community mapping</h1>

        <p>
            Explore report locations by barangay area.
            Exact household locations are intentionally not displayed.
        </p>
    </div>

    <span class="tiny-tag">Privacy-aware map</span>
</section>

<!-- Privacy Notice -->
<div class="notice-banner">
    <i class="fa-solid fa-location-dot"></i>

    <div>
        <b>Illustrative map data</b>

        <p>
            The pins below use sample coordinates for demonstration.
            Replace them with approved, generalized area coordinates;
            do not map identifiable patient addresses.
        </p>
    </div>
</div>

<!-- Community Health Map -->
<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Community health map</h3>

            <p>
                Sample area markers for Barangay San Francisco,
                Santo Tomas, Batangas
            </p>
        </div>
    </div>

    <div id="fullMap" class="map-box map-large"></div>
    <script>window.purokData = <?= json_encode($purokReports, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>

    <div class="map-foot" style="flex-wrap:wrap;gap:12px 20px">
        <?php foreach ($purokReports as $area => $total): ?>
            <span><?= htmlspecialchars($area) ?>: <?= number_format($total) ?> reports</span>
        <?php endforeach; ?>
        <span>Click a purok to view its report count.</span>
    </div>
</div>

<!-- Recent Mapped Reports -->
<div class="panel">
    <div class="panel-heading">
        <div>
            <h3>Recent mapped reports</h3>
            <p>Area-level records only · Purok 1–3 · Latest 100 reports</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Area</th>
                    <th>Recorded</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!$rows): ?><tr><td colspan="3">No mapped reports yet.</td></tr><?php endif; ?>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($r['report_type']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($r['area']) ?>
                        </td>

                        <td>
                            <?= date('M d, Y', strtotime($r['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php

// Page footer
require_once __DIR__ . '/includes/footer.php';

?>
