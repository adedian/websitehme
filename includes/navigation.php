<?php
/** Primary navigation (desktop bar + mobile drawer share the same markup). */
$s = site();
$current = $GLOBALS['page']['key'] ?? '';
$waIcon = '<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.46 15.05L2.2 21.8l4.9-1.28A9.9 9.9 0 1 0 12.04 2zm0 18.1a8.15 8.15 0 0 1-4.15-1.14l-.3-.18-2.9.76.78-2.82-.2-.3A8.17 8.17 0 1 1 12.04 20.1zm4.48-6.12c-.25-.12-1.46-.72-1.69-.8-.22-.08-.39-.12-.55.12-.17.25-.64.8-.78.97-.14.16-.29.18-.53.06a6.7 6.7 0 0 1-1.97-1.22 7.4 7.4 0 0 1-1.36-1.7c-.14-.24-.01-.37.11-.5.11-.11.25-.29.37-.43.12-.14.16-.24.24-.41.08-.16.04-.3-.02-.43-.06-.12-.55-1.33-.76-1.82-.2-.48-.4-.41-.55-.42h-.47c-.16 0-.43.06-.65.3-.22.25-.86.84-.86 2.05s.88 2.38 1 2.54c.12.16 1.73 2.64 4.2 3.7.59.25 1.04.4 1.4.51.59.19 1.12.16 1.54.1.47-.07 1.46-.6 1.66-1.17.21-.58.21-1.07.15-1.17-.06-.1-.22-.16-.47-.29z"/></svg>';
?>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?= e(t('nav.toggle')) ?>">
    <span class="menu-icon" aria-hidden="true"><i></i><i></i><i></i></span>
    <span class="menu-label"><?= e(t('nav.menu')) ?></span>
</button>

<nav class="primary-nav" id="primary-nav" aria-label="<?= e(t('nav.primary')) ?>">
    <ul class="nav-list">
        <?php foreach ($s['nav'] as $item):
            $active = nav_is_active($item, $current);
            $hasKids = !empty($item['children']);
            $isHl = !empty($item['highlight']);
            $liCls = 'nav-item' . ($hasKids ? ' has-sub' : '') . ($isHl ? ' nav-item--highlight' : '');
            $cls = 'nav-link' . ($active ? ' is-active' : '') . ($isHl ? ' nav-link--highlight' : '');
            ?>
            <li class="<?= e($liCls) ?>">
                <?php if ($hasKids): ?>
                    <div class="nav-split">
                        <a class="<?= e($cls) ?>" href="<?= e(url($item['path'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
                        <button class="sub-toggle" type="button" aria-expanded="false" aria-label="<?= e(t('nav.open_submenu', ['item' => $item['label']])) ?>">
                            <svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true"><path d="M5 7.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <ul class="sub-list">
                        <?php foreach ($item['children'] as $child): ?>
                            <li><a href="<?= e(url($child['path'])) ?>"<?= $child['key'] === $current ? ' aria-current="page"' : '' ?>><?= e($child['label']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <a class="<?= e($cls) ?>" href="<?= e(url($item['path'])) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                        <?php if ($isHl): ?><span class="hex hex--sm" aria-hidden="true"></span><?php endif; ?>
                        <?= e($item['label']) ?>
                    </a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        <li class="nav-item nav-cta">
            <a class="btn btn-amber btn-sm" href="<?= e($s['whatsapp_href']) ?>" target="_blank" rel="noopener"><?= $waIcon ?><span><?= e(t('nav.whatsapp')) ?></span></a>
        </li>
    </ul>
</nav>
