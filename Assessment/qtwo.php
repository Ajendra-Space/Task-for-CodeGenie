<?php
require_once __DIR__ . '/../config.php';

$pageTitle = 'Question 2';
$activeMenu = 'qtwo.php';

$sidebarResult = db()->query('SELECT sidebar_id, parent_id, tab_name, tab_icon_class, link_url, tab_order, is_active FROM assdt_sidebar ORDER BY parent_id ASC, tab_order ASC');
$sidebarRows = $sidebarResult ? $sidebarResult->fetch_all(MYSQLI_ASSOC) : [];

include __DIR__ . '/../includes/app-header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<section id="main-content">
    <section class="wrapper">
        <div class="row">
            <div class="col-lg-12">
                <section class="panel">
                    <header class="panel-heading">
                        Dynamic Sidebar Tabs (Q2)
                    </header>
                    <div class="panel-body">
                        <p>The sidebar that appears on every authenticated page is built directly from the <code>assdt_sidebar</code> table. Parent tabs (where <code>parent_id = 0</code>) render as top-level menu items, and each child row attaches itself beneath the matching parent with order controlled by <code>tab_order</code>. Icons use the configured Font Awesome classes. Toggle any record in the database to hide/show entries without code changes.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Parent</th>
                                        <th>Tab</th>
                                        <th>Icon</th>
                                        <th>URL</th>
                                        <th>Order</th>
                                        <th>Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- here display all items when `is_active` -->
                                    <?php foreach ($sidebarRows as $row): ?>
                                        <tr>
                                            <td><?= (int)$row['sidebar_id']; ?></td>
                                            <td><?= (int)$row['parent_id']; ?></td>
                                            <td><?= htmlspecialchars($row['tab_name']); ?></td>
                                            <td><?= htmlspecialchars($row['tab_icon_class'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($row['link_url']); ?></td>
                                            <td><?= (int)$row['tab_order']; ?></td>
                                            <td><?= $row['is_active'] ? 'Yes' : 'No'; ?></td> <!-- only show active item `is_active` -->
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
</section>
<?php include __DIR__ . '/../includes/app-footer.php'; ?>