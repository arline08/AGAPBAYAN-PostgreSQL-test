<?php
require_once __DIR__ . '/../includes/auth.php';
require_guest();
require_once __DIR__ . '/database.php';
$pdo = guest_db();
$pageTitle = 'Home';
$services = $pdo->query("SELECT service_name, description, schedule, status, icon FROM public.get_available_health_services() ORDER BY service_name LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$announcements = $pdo->query("SELECT title, body, publish_date FROM public.get_published_announcements() ORDER BY publish_date DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$escape = static function ($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
require_once __DIR__ . '/header.php';
?>
<main class="guest-main guest-home">
    <section class="guest-hero">
        <div class="guest-hero-content">
            <span class="guest-eyebrow">BARANGAY SAN FRANCISCO · COMMUNITY HEALTH</span>
            <h1>Better health begins with a <em>connected community.</em></h1>
            <p>Find local health services, check schedules, and stay informed with the latest announcements from your barangay health center.</p>
            <div class="guest-hero-actions">
                <a href="services.php" class="guest-primary-button">Explore Health Services <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                <a href="report.php" class="guest-secondary-button">Report a Concern</a>
            </div>
        </div>
        <div class="guest-hero-art" aria-hidden="true">
            <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                <circle cx="160" cy="140" r="130" fill="#ffffff" opacity=".05"/>
                <circle cx="160" cy="140" r="110" fill="none" stroke="#ffffff" opacity=".18"/>
                <rect x="83" y="48" width="154" height="190" rx="24" fill="#e8efe9"/>
                <rect x="122" y="35" width="76" height="32" rx="10" fill="#dfba83"/>
                <path d="M160 159 C70 108 127 76 160 112 C193 76 250 108 160 159" fill="#397459"/>
                <path d="M112 126 H137 L148 108 L163 144 L178 125 H207" fill="none" stroke="#fff" stroke-width="4" stroke-linejoin="round" stroke-linecap="round"/>
                <rect x="113" y="183" width="94" height="7" rx="3.5" fill="#a8bfb0"/>
                <rect x="130" y="201" width="60" height="7" rx="3.5" fill="#c2d2c6"/>
                <circle cx="244" cy="65" r="27" fill="#dfba83"/>
                <path d="M244 52 V78 M231 65 H257" stroke="#183c30" stroke-width="5" stroke-linecap="round"/>
            </svg>
        </div>
    </section>
<section class="guest-section guest-tools"><div class="guest-section-heading"><div><span class="guest-eyebrow">RESIDENT RESOURCES</span><h2>How can we help you?</h2><p>Quick access to community health support.</p></div></div><nav class="guest-quick-links" aria-label="Resident resources"><a href="report.php" data-guest-modal="Report a Concern"><span class="tool-icon"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></span><span><strong>Report a Concern</strong><small>Share a non-emergency concern</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a><a href="track.php" data-guest-modal="Track My Report"><span class="tool-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span><span><strong>Track My Report</strong><small>Check your private report status</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a><a href="schedule.php" data-guest-modal="Health Schedule"><span class="tool-icon"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span><span><strong>Health Schedule</strong><small>Plan your health center visit</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a><a href="health-info.php" data-guest-modal="Health Information"><span class="tool-icon"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span><span><strong>Health Information</strong><small>Learn about community wellness</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a><a href="faq.php" data-guest-modal="FAQs"><span class="tool-icon"><i class="fa-solid fa-circle-question" aria-hidden="true"></i></span><span><strong>FAQs</strong><small>Find answers to common questions</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a><a href="contact.php" data-guest-modal="Contact & Location"><span class="tool-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><span><strong>Contact & Location</strong><small>Find your health center</small></span><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></nav></section>
    <section class="guest-section">
        <div class="guest-section-heading"><div><span class="guest-eyebrow">CARE CLOSE TO HOME</span><h2>Health Services</h2><p>Find the care and support available in your community.</p></div><a href="services.php" class="guest-view-all">View All <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        <div class="guest-card-grid">
            <?php if (!$services): ?>
                <div class="guest-empty-state"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i><h3>No services listed yet</h3><p>Please check again for updated health services.</p></div>
            <?php else: foreach ($services as $service): ?>
                <article class="guest-card">
                    <div class="guest-card-top"><div class="guest-card-icon"><i class="fa-solid <?= $escape($service['icon'] ?: 'fa-heart-pulse') ?>" aria-hidden="true"></i></div><span class="guest-status <?= $service['status'] === 'Scheduled' ? 'is-scheduled' : '' ?>"><?= $escape($service['status']) ?></span></div>
                    <h3><?= $escape($service['service_name']) ?></h3><p><?= $escape($service['description']) ?></p>
                    <div class="guest-card-schedule"><i class="fa-regular fa-clock" aria-hidden="true"></i><?= $escape($service['schedule'] ?: 'Contact health center') ?></div>
                </article>
            <?php endforeach; endif; ?>
        </div>
    </section>
    <section class="guest-section guest-announcements-section">
        <div class="guest-section-heading"><div><span class="guest-eyebrow">COMMUNITY BULLETIN</span><h2>Latest Announcements</h2><p>Read the latest published community health updates.</p></div><a href="announcements.php" class="guest-view-all">View All <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        <div class="guest-announcement-list">
            <?php if (!$announcements): ?>
                <div class="guest-empty-state"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i><h3>No announcements yet</h3><p>Published updates will appear here.</p></div>
            <?php else: foreach ($announcements as $announcement): ?>
                <article class="guest-announcement-card"><div class="guest-announcement-date"><i class="fa-regular fa-calendar" aria-hidden="true"></i><?= $escape(date('M d, Y', strtotime($announcement['publish_date']))) ?></div><h3><?= $escape($announcement['title']) ?></h3><p><?= nl2br($escape($announcement['body'])) ?></p></article>
            <?php endforeach; endif; ?>
        </div>
    </section>
    <aside class="guest-staff-callout"><div><h2>Authorized health personnel?</h2><p>Sign in to access your AGAPBAYAN workspace.</p></div><a href="../logout.php" class="guest-login-button"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Log In</a></aside>
</main>
<footer class="guest-footer"><p>&copy; <?= date('Y') ?> AGAPBAYAN | Barangay San Francisco, Santo Tomas, Batangas</p><span>Community Health Information and Resource Management System</span></footer>
</body>
</html>
