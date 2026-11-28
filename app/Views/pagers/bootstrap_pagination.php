<?php
use CodeIgniter\Pager\PagerRenderer;
/** @var PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<?php if ($pager->getPageCount() >= 1 && $pager->getTotal() > 0) : ?>
<nav aria-label="Navigasi Halaman" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">
    <div class="small text-muted">
        Menampilkan <strong><?= $pager->getPerPageStart() ?></strong> - <strong><?= $pager->getPerPageEnd() ?></strong> dari <strong><?= $pager->getTotal() ?></strong> narasumber (Halaman <strong><?= $pager->getCurrentPageNumber() ?></strong> dari <strong><?= $pager->getPageCount() ?></strong>)
    </div>
    <ul class="pagination pagination-sm mb-0 shadow-sm rounded-3 overflow-hidden">
        <?php if ($pager->hasPreviousPage()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="Halaman Pertama" title="Halaman Pertama">
                    <span aria-hidden="true">&laquo;&laquo;</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getPreviousPage() ?>" aria-label="Sebelumnya" title="Sebelumnya">
                    <span aria-hidden="true">&lsaquo;</span>
                </a>
            </li>
        <?php else : ?>
            <li class="page-item disabled">
                <span class="page-link" aria-hidden="true">&laquo;&laquo;</span>
            </li>
            <li class="page-item disabled">
                <span class="page-link" aria-hidden="true">&lsaquo;</span>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNextPage()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getNextPage() ?>" aria-label="Berikutnya" title="Berikutnya">
                    <span aria-hidden="true">&rsaquo;</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="Halaman Terakhir" title="Halaman Terakhir">
                    <span aria-hidden="true">&raquo;&raquo;</span>
                </a>
            </li>
        <?php else : ?>
            <li class="page-item disabled">
                <span class="page-link" aria-hidden="true">&rsaquo;</span>
            </li>
            <li class="page-item disabled">
                <span class="page-link" aria-hidden="true">&raquo;&raquo;</span>
            </li>
        <?php endif ?>
    </ul>
</nav>
<?php endif ?>
