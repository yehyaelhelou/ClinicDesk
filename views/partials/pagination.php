<?php
// تأكد من وجود $paginator و $currentPage
if (!isset($paginator) || !isset($currentPage)) {
    return;
}
$currentPageName = $_GET['page'] ?? 'dashboard';
?>
<?php if ($paginator->totalPages() > 1): ?>
<nav aria-label="Page navigation">
    <ul class="pagination pagination-sm m-0 float-right">
        <li class="page-item <?= !$paginator->hasPrev() ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= urlencode($currentPageName) ?>&p=<?= ($currentPage - 1) ?>">السابق</a>
        </li>

        <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
            <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= urlencode($currentPageName) ?>&p=<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= !$paginator->hasNext() ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= urlencode($currentPageName) ?>&p=<?= ($currentPage + 1) ?>">التالي</a>
        </li>
    </ul>
</nav>
<?php endif; ?>