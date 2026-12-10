<?php
require_once __DIR__ . '/../includes/auth.php';
require_guest();

require_once __DIR__ . '/database.php';
$pdo = guest_db();

$pageTitle = 'Announcements';

$announcements = $pdo->query("
    SELECT title, body, publish_date
    FROM public.get_published_announcements()
    ORDER BY publish_date DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/header.php';
?>

<main class="guest-main">

    <section class="guest-page-heading">
        <span class="guest-eyebrow">BARANGAY SAN FRANCISCO</span>

        <h1>Community Announcements</h1>

        <p>
            Stay updated with the latest health information, community
            advisories, and announcements from the Barangay Health Center.
        </p>
    </section>

    <section class="guest-section">

        <div class="guest-announcement-list">

            <?php if (empty($announcements)): ?>

                <div class="guest-empty-state">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h3>No Announcements Yet</h3>
                    <p>Please check again later for community updates.</p>
                </div>

            <?php else: ?>

                <?php foreach ($announcements as $announcement): ?>

                    <article class="guest-announcement-card">

                        <div class="guest-announcement-date">
                            <i class="fa-regular fa-calendar"></i>

                            <?= htmlspecialchars(
                                date('F d, Y', strtotime($announcement['publish_date']))
                            ) ?>
                        </div>

                        <h2>
                            <?= htmlspecialchars($announcement['title']) ?>
                        </h2>

                        <p>
                            <?= nl2br(htmlspecialchars($announcement['body'])) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </section>

</main>

<footer class="guest-footer">
    <p>
        &copy; <?= date('Y') ?> AGAPBAYAN |
        Barangay San Francisco, Santo Tomas, Batangas
    </p>

    <span>Community Health Information and Resource Management System</span>
</footer>

</body>
</html>