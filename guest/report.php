
<?php

require __DIR__.'/portal.php';
require __DIR__.'/resident.php';

$types = [
    'Fever',
    'Cough',
    'Flu-like symptoms',
    'Diarrhea',
    'Skin concern',
    'Environmental concern',
    'Other'
];

$areas = [
    'Purok 1',
    'Purok 2',
    'Purok 3'
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $type = guest_value('report_type');
    $area = guest_value('area');
    $desc = guest_value('description');

    if (
        guest_value('website') !== '' ||
        time() - (int) ($_SESSION['guest_last_report'] ?? 0) < 60
    ) {
        $error = 'Please wait before submitting another report.';

    } elseif (
        !in_array($type, $types, true) ||
        !in_array($area, $areas, true) ||
        strlen($desc) < 10 ||
        strlen($desc) > 500 ||
        guest_value('consent') !== 'yes'
    ) {
        $error = 'Complete all fields and confirm the privacy notice.';

    } else {

        try {

            resident_action(
                guest_value('mode') === 'new',
                function ($db, $id) use ($area, $type, $desc) {

                    $s = $db->prepare(
                        'CALL public.sp_submit_resident_report(CAST(? AS integer),CAST(? AS varchar),CAST(? AS varchar),CAST(? AS text),TRUE)'
                    );

                    $s->execute([
                        $id,
                        $area,
                        $type,
                        $desc
                    ]);
                }
            );

            $_SESSION['guest_last_report'] = time();
            $_SESSION['guest_receipt'] = true;

            header(
                'Location: report.php' .
                (portal_embedded() ? '?embedded=1' : '')
            );

            exit;

        } catch (Throwable $e) {

            $error = (
                $e instanceof RuntimeException &&
                !($e instanceof PDOException)
            )
                ? $e->getMessage()
                : 'Unable to submit. Please try again.';
        }
    }
}

$receipt = $_SESSION['guest_receipt'] ?? null;

unset($_SESSION['guest_receipt']);

portal_start(
    'Report a Concern',
    'Share a non-emergency health or environmental concern for staff review.'
);

?>

<div class="portal-note">
    For urgent medical needs, seek immediate help in person.
    This form is not an emergency response service.
</div>

<?php if ($receipt): ?>

    <section class="portal-panel">

        <h2>Report submitted</h2>

        <p>
            Your report is pending review.
            Use your name, contact number and personal PIN
            to track your reports.
        </p>

        <p>
            <a
                class="guest-login-button"
                href="track.php<?= portal_embedded() ? '?embedded=1' : '' ?>"
            >
                Track My Report
            </a>
        </p>

    </section>

<?php else: ?>

    <form method="post" class="portal-panel portal-form">

        <h2>Community concern details</h2>

        <?php if ($error): ?>

            <p role="alert" class="portal-error">
                <?= ge($error) ?>
            </p>

        <?php endif; ?>

        <input
            type="hidden"
            name="csrf"
            value="<?= ge(guest_token()) ?>"
        >

        <div hidden>

            <label>
                Website

                <input
                    name="website"
                    tabindex="-1"
                    autocomplete="off"
                >
            </label>

        </div>

        <h3>Reporter information</h3>

        <?php resident_fields(); ?>

       

        <label>
            Report category

            <select name="report_type" required>

                <option value="">
                    Select category
                </option>

                <?php foreach ($types as $t): ?>

                    <option <?= guest_value('report_type') === $t ? 'selected' : '' ?>>
                        <?= ge($t) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </label>

        <label>
            Area

            <select name="area" required>

                <option value="">
                    Select Purok
                </option>

                <?php foreach ($areas as $a): ?>

                    <option <?= guest_value('area') === $a ? 'selected' : '' ?>>
                        <?= ge($a) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </label>

        <label>
            Description

            <textarea
                name="description"
                required
                minlength="10"
                maxlength="500"
                rows="5"
                placeholder="Describe the concern without names or exact addresses."
            ><?= ge(guest_value('description')) ?></textarea>

        </label>

        <p>
            Your name and contact are collected in the fields above.
            Do not include other identifying information in the description.
            Authorized staff can review the submitted concern.
        </p>

        <label class="portal-check">

            <input
                type="checkbox"
                name="consent"
                value="yes"
                required
            >

            I understand and agree to submit this concern for staff review.

        </label>

        <button class="guest-login-button" type="submit">
            Submit concern
        </button>

    </form>

<?php endif; ?>

<?php portal_end(); ?>
