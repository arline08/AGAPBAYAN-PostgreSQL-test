<?php
require_once __DIR__ . '/../includes/auth.php';
require_guest();
require_once __DIR__ . '/database.php';
$pdo = guest_db();
$pageTitle = 'Health Services';
$services = $pdo->query("
    SELECT service_name, description, schedule, status, icon
    FROM public.get_available_health_services()
    ORDER BY service_name
")->fetchAll(PDO::FETCH_ASSOC);
require_once __DIR__ . '/header.php';
?>
<main class="guest-main guest-services">
    <nav class="service-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span aria-current="page">Health Services</span>
    </nav>
    <section class="service-banner">
        <div>
            <span class="guest-eyebrow">CARE CLOSE TO HOME</span>
            <h1>Health Services</h1>
            <p>Discover the care available at your barangay health center. Explore services, schedules, and availability in one place.</p>
        </div>
        <div class="service-banner-art" aria-hidden="true"><i class="fa-solid fa-briefcase-medical"></i></div>
    </section>
    <section class="service-directory" aria-labelledby="directory-title">
        <div class="guest-section-heading"><div><span class="guest-eyebrow">COMMUNITY CARE</span><h2 id="directory-title">Explore our health services</h2><p>Find information about the services you need.</p></div></div>
        <?php if ($services): ?>
        <div class="service-toolbar" hidden>
            <label class="service-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input id="serviceSearch" type="search" aria-label="Search health services" placeholder="Search health services..."></label>
            <div class="service-filters" role="group" aria-label="Filter by availability">
                <button type="button" data-filter="all" aria-pressed="true">All Services</button>
                <button type="button" data-filter="Available" aria-pressed="false">Available</button>
                <button type="button" data-filter="Scheduled" aria-pressed="false">Scheduled</button>
            </div>
        </div>
        <p class="service-count" aria-live="polite"><?= count($services) ?> services</p>
        <?php endif; ?>
        <div class="guest-card-grid">
            <?php if (!$services): ?>
                <div class="guest-empty-state"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i><h3>No Health Services Available</h3><p>Please check again later for service updates.</p></div>
            <?php else: ?>
                <?php foreach ($services as $service): ?>
                    <article class="guest-card" data-status="<?= htmlspecialchars($service['status'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="guest-card-top">
                            <div class="guest-card-icon"><i class="fa-solid <?= htmlspecialchars($service['icon'] ?: 'fa-heart-pulse', ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i></div>
                            <span class="guest-status <?= $service['status'] === 'Scheduled' ? 'is-scheduled' : '' ?>"><?= htmlspecialchars($service['status']) ?></span>
                        </div>
                        <h3><?= htmlspecialchars($service['service_name']) ?></h3>
                        <p><?= htmlspecialchars($service['description'] ?? '') ?></p>
                        <div class="guest-card-schedule"><i class="fa-regular fa-clock" aria-hidden="true"></i><span><?= htmlspecialchars($service['schedule'] ?: 'Contact health center') ?></span></div>
                    </article>
                <?php endforeach; ?>
                <div id="noServiceMatches" class="guest-empty-state" hidden><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><h3>No matching services</h3><p>Try another search or availability filter.</p></div>
            <?php endif; ?>
        </div>
    </section>
    <section class="guest-contact-note"><i class="fa-solid fa-headset" aria-hidden="true"></i><div><h3>How can we help you?</h3><p>For service requirements, eligibility, or schedule confirmation, please contact the Barangay Health Center or authorized health personnel.</p></div></section>
</main>
<footer class="guest-footer"><p>&copy; <?= date('Y') ?> AGAPBAYAN | Barangay San Francisco, Santo Tomas, Batangas</p><span>Community Health Information and Resource Management System</span></footer>
<script>
(() => {
    const toolbar = document.querySelector('.service-toolbar');
    if (!toolbar) return;
    const search = document.getElementById('serviceSearch');
    const buttons = [...toolbar.querySelectorAll('[data-filter]')];
    const cards = [...document.querySelectorAll('.guest-services .guest-card[data-status]')];
    const count = document.querySelector('.service-count');
    const empty = document.getElementById('noServiceMatches');
    let filter = 'all';
    function update() {
        const query = search.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const match = (filter === 'all' || card.dataset.status === filter) && card.textContent.toLowerCase().includes(query);
            card.hidden = !match;
            if (match) visible++;
        });
        count.textContent = `${visible} of ${cards.length} services`;
        empty.hidden = visible !== 0;
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        filter = button.dataset.filter;
        buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        update();
    }));
    search.addEventListener('input', update);
    toolbar.hidden = false;
    update();
})();
</script>
</body>
</html>
