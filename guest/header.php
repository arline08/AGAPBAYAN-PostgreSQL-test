
<?php
require_once __DIR__ . '/../includes/auth.php';
require_guest();

$pageTitle = $pageTitle ?? 'AGAPBAYAN';
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#183c30">

    <title><?= htmlspecialchars($pageTitle) ?> | AGAPBAYAN</title>

    <link rel="stylesheet" href="guest.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap"
          rel="stylesheet">
</head>
<body>

<div class="guest-topbar">
    <div class="guest-topbar-inner">
        <span>
            <i class="fa-solid fa-location-dot"></i>
            Barangay San Francisco, Santo Tomas, Batangas
        </span>

        <span class="guest-access">
            <i class="fa-solid fa-shield-halved"></i>
            Guest Access
        </span>
    </div>
</div>

<header class="guest-header">
    <div class="guest-header-inner">

        <div class="guest-brand">
            <a href="index.php" class="guest-brand-link">
                <div class="guest-logo">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>

                <div class="guest-brand-text">
                    <strong>AGAPBAYAN</strong>
                    <span>Community Health Information</span>
                </div>
            </a>
        </div>

        <button class="guest-menu-toggle"
                type="button"
                aria-label="Toggle navigation"
                aria-controls="guestNavigation"
                aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="guest-navigation" id="guestNavigation"
             aria-label="Guest navigation">

            <a href="index.php"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"
               <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid fa-house"></i>
                Home
            </a>

            <a href="services.php"
               class="<?= $currentPage === 'services.php' ? 'active' : '' ?>"
               <?= $currentPage === 'services.php' ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid fa-stethoscope"></i>
                Health Services
            </a>

            <a href="announcements.php"
               class="<?= $currentPage === 'announcements.php' ? 'active' : '' ?>"
               <?= $currentPage === 'announcements.php' ? 'aria-current="page"' : '' ?>>
                <i class="fa-solid fa-bullhorn"></i>
                Announcements
            </a>

            <a href="../logout.php" class="guest-exit">
                <i class="fa-solid fa-right-from-bracket"></i>
                Exit Guest
            </a>

        </nav>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.guest-menu-toggle');
    const navigation = document.querySelector('.guest-navigation');

    if (!toggle || !navigation) return;
 navigation.classList.add("menu-ready");

    toggle.addEventListener('click', function () {
        const isOpen = navigation.classList.toggle('open');

        toggle.setAttribute('aria-expanded', String(isOpen));

        toggle.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark"></i>'
            : '<i class="fa-solid fa-bars"></i>';
    });
});
</script>

<dialog id="guestResourceDialog" class="guest-resource-dialog" aria-labelledby="guestResourceTitle">
  <div class="resource-dialog-head"><div><span>AGAPBAYAN · RESIDENT RESOURCES</span><h2 id="guestResourceTitle">Community resources</h2></div><button type="button" id="guestResourceClose" aria-label="Close pop-up"><i class="fa-solid fa-xmark"></i></button></div>
  <iframe id="guestResourceFrame" title="Community resource" src="about:blank"></iframe>
</dialog>
<script>
(() => {
 const dialog=document.getElementById('guestResourceDialog'), frame=document.getElementById('guestResourceFrame'), title=document.getElementById('guestResourceTitle');
 let trigger;
 document.addEventListener('click', e=>{const a=e.target.closest('a[data-guest-modal]'); if(!a || !dialog.showModal || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return; e.preventDefault(); trigger=a; title.textContent=a.dataset.guestModal; frame.title=a.dataset.guestModal; const url=new URL(a.href); url.searchParams.set('embedded','1'); frame.src=url.href; dialog.showModal();});
 document.getElementById('guestResourceClose').addEventListener('click',()=>dialog.close());
 dialog.addEventListener('close',()=>{frame.src='about:blank'; if(trigger)trigger.focus();});
 frame.addEventListener('load',()=>{try{const doc=frame.contentDocument;if(!doc)return; const heading=doc.querySelector('h1');if(heading){title.textContent=heading.textContent;frame.title=heading.textContent;} doc.addEventListener('keydown',e=>{if(e.key==='Escape')dialog.close();});}catch(e){}});
})();
</script>
