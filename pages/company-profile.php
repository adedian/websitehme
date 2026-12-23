<?php
/**
 * Company Profile page: opens the official company profile inside a single clean command bar shell under the site header.
 *  - presentation/index.html  -> interactive presentation (its own duplicate header is hidden via profile-viewer.js)
 *  - *.pdf                    -> used (full-height viewer) when there is no presentation
 *  - HME-Company-Profile.zip  -> offline copy, offered as a download
 * Links are only rendered for files that actually exist.
 */
$dir = ROOT . '/assets/company-profile';
$presentation = is_file($dir . '/presentation/index.html');
$pdfFiles = glob($dir . '/*.pdf') ?: [];
$pdf = $pdfFiles ? basename($pdfFiles[0]) : null;
$zip = is_file($dir . '/HME-Company-Profile.zip') ? 'HME-Company-Profile.zip' : null;

$fmt = static function (string $file): string {
    $b = filesize($file);
    return $b >= 1048576 ? num($b / 1048576, 1) . ' MB' : num($b / 1024, 0) . ' KB';
};

$presentationUrl = url('assets/company-profile/presentation/index.html') . (current_lang() === DEFAULT_LANG ? '' : '?lang=' . current_lang());
$pdfUrl = $pdf ? url('assets/company-profile/' . $pdf) : null;
$hasContent = $presentation || $pdf;

if ($hasContent) {
    $GLOBALS['page']['hide_footer'] = true; // the profile owns the whole screen
}

$playIcon = '<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15a1 1 0 0 0 1.55.83l11-7.5a1 1 0 0 0 0-1.66l-11-7.5A1 1 0 0 0 7 4.5z"/></svg>';
$dlIcon = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg>';
$extIcon = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 5h5v5M10 14L19 5M19 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></svg>';
?>
<h1 class="sr-only"><?= e(t('profile.h1')) ?></h1>

<?php if ($hasContent): ?>
    <section class="profile-shell" aria-label="<?= e(t('profile.frame_title')) ?>">
        <div class="profile-bar">
            <div class="wrap profile-bar-in">
                <?php if ($presentation): ?>
                    <nav class="profile-chapters" aria-label="<?= e(t('profile.chapters')) ?>" data-profile-chapters data-overview="<?= e(t('profile.overview')) ?>"></nav>
                <?php else: ?>
                    <span class="profile-bar-title"><?= e(t('profile.h1')) ?></span>
                <?php endif; ?>

                <div class="profile-actions" role="group" aria-label="<?= e(t('profile.options')) ?>">
                    <?php if ($presentation): ?>
                        <button type="button" class="profile-act profile-act--primary" data-profile-present>
                            <?= $playIcon ?>
                            <span><?= e(t('profile.present')) ?></span>
                        </button>
                    <?php endif; ?>
                    <?php if ($pdf): ?>
                        <a class="profile-act" href="<?= e($pdfUrl) ?>" download title="<?= e(t('profile.download_pdf', ['size' => $fmt($dir . '/' . $pdf)])) ?>" aria-label="<?= e(t('profile.download_pdf', ['size' => $fmt($dir . '/' . $pdf)])) ?>">
                            <?= $dlIcon ?>
                            <span><?= e(t('profile.download_short', ['size' => $fmt($dir . '/' . $pdf)])) ?></span>
                        </a>
                    <?php endif; ?>
                    <?php if ($zip): ?>
                        <a class="profile-act" href="<?= e(url('assets/company-profile/' . $zip)) ?>" download title="<?= e(t('profile.download_zip', ['size' => $fmt($dir . '/' . $zip)])) ?>" aria-label="<?= e(t('profile.download_zip', ['size' => $fmt($dir . '/' . $zip)])) ?>">
                            <?= $dlIcon ?>
                            <span><?= e(t('profile.download_short', ['size' => $fmt($dir . '/' . $zip)])) ?></span>
                        </a>
                    <?php endif; ?>
                    <a class="profile-act profile-act--icon" href="<?= e($presentation ? $presentationUrl : $pdfUrl) ?>" target="_blank" rel="noopener" title="<?= e(t('profile.open_new_tab')) ?>" aria-label="<?= e(t('profile.open_new_tab')) ?>">
                        <?= $extIcon ?>
                        <span class="profile-act-label"><?= e(t('profile.new_tab')) ?></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="profile-stage" data-profile-stage>
            <div class="profile-loader" data-profile-loader aria-hidden="true">
                <span class="hex hex--num">H</span>
                <span><?= e(t('profile.loading')) ?></span>
            </div>
            <?php if ($presentation): ?>
                <iframe data-profile-frame src="<?= e($presentationUrl) ?>" title="<?= e(t('profile.frame_title')) ?>" allow="fullscreen"></iframe>
            <?php else: ?>
                <object data="<?= e($pdfUrl) ?>#view=FitH" type="application/pdf" aria-label="<?= e(t('profile.pdf_label')) ?>">
                    <p class="profile-fallback"><?= e(t('profile.pdf_unsupported')) ?> <a href="<?= e($pdfUrl) ?>" target="_blank" rel="noopener"><?= e(t('profile.pdf_open_new')) ?></a>.</p>
                </object>
            <?php endif; ?>
        </div>
    </section>
<?php else: ?>
    <section class="section">
        <div class="wrap">
            <div class="empty-state card">
                <span class="hex hex--xl" aria-hidden="true">!</span>
                <h2><?= e(t('profile.missing_title')) ?></h2>
                <p><?= e(t('profile.missing_text')) ?> <a href="<?= e(site('whatsapp_href')) ?>" target="_blank" rel="noopener">WhatsApp</a>.</p>
            </div>
        </div>
    </section>
<?php endif; ?>
