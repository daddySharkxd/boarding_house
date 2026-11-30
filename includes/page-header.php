<?php
$pageEyebrow = $pageEyebrow ?? '';
$pageHeading = $pageHeading ?? ($pageTitle ?? 'Boarding House Management');
$pageDescription = $pageDescription ?? '';
$pageActionLabel = $pageActionLabel ?? '';
$pageActionHref = $pageActionHref ?? '';
$pageActionType = $pageActionType ?? 'link';
?>
<div class="page-header flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0">
        <?php if ($pageEyebrow !== ''): ?>
            <p class="eyebrow mb-2 text-xs font-bold uppercase text-house-600"><?= htmlspecialchars($pageEyebrow, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <h2 class="m-0 text-2xl font-bold leading-tight text-house-900"><?= htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8'); ?></h2>
        <?php if ($pageDescription !== ''): ?>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600"><?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>
    <?php if ($pageActionLabel !== ''): ?>
        <?php if ($pageActionType === 'print'): ?>
            <button type="button" class="btn btn-primary shrink-0 shadow-sm" onclick="window.print()"><?= htmlspecialchars($pageActionLabel, ENT_QUOTES, 'UTF-8'); ?></button>
        <?php else: ?>
            <a href="<?= htmlspecialchars($pageActionHref, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-primary shrink-0 shadow-sm"><?= htmlspecialchars($pageActionLabel, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endif; ?>
    <?php endif; ?>
</div>
