<?php
require_once __DIR__ . '/../config.php';

if (!function_exists('fetchSidebarTree')) {

    function fetchSidebarTree(): array
    {
        static $tree;
        if ($tree !== null) {
            return $tree;
        }

        $query = <<<SQL
        SELECT sidebar_id, parent_id, tab_name, tab_icon_class, link_url, active_link_name
        FROM assdt_sidebar
        WHERE is_active = 1
        ORDER BY parent_id ASC, tab_order ASC
        SQL;

        $result = db()->query($query);
        if (!$result) {
            throw new RuntimeException('Unable to load sidebar configuration.');
        }

        $tree = [
            'parents' => [],
            'children' => [],
        ];

        while ($row = $result->fetch_assoc()) {
            if ((int)$row['parent_id'] === 0) {
                $tree['parents'][] = $row;
            } else {
                $tree['children'][(int)$row['parent_id']][] = $row;
            }
        }

        return $tree;
    }
}

$nav = fetchSidebarTree();
$activeMenu = $activeMenu ?? '';
?>
<aside>
    <div id="sidebar" class="nav-collapse">
        <div class="leftside-navigation">
            <ul class="sidebar-menu" id="nav-accordion">
                <?php foreach ($nav['parents'] as $parent): ?>
                    <?php
                    $parentId = (int)$parent['sidebar_id'];
                    $hasChildren = !empty($nav['children'][$parentId]);
                    $isActive = $parent['active_link_name'] === $activeMenu;
                    ?>
                    <?php
                    $parentLink = $parent['link_url'];
                    if (!$hasChildren && stripos($parentLink, 'javascript') !== 0 && stripos($parentLink, 'http') !== 0) {
                        $parentLink = asset($parentLink);
                    }
                    ?>
                    <li class="<?= $hasChildren ? 'sub-menu' : ''; ?><?= $isActive ? ' active' : ''; ?>">
                        <a href="<?= $hasChildren ? 'javascript:;' : $parentLink; ?>"
                           class="<?= $parent['active_link_name'] === $activeMenu ? 'active' : ''; ?>">
                            <?php if (!empty($parent['tab_icon_class'])): ?>
                                <i class="<?= htmlspecialchars($parent['tab_icon_class']); ?>"></i>
                            <?php endif; ?>
                            <span><?= htmlspecialchars($parent['tab_name']); ?></span>
                        </a>
                        <?php if ($hasChildren): ?>
                            <ul class="sub">
                                <?php foreach ($nav['children'][$parentId] as $child): ?>
                                    <li class="<?= $child['active_link_name'] === $activeMenu ? 'active' : ''; ?>">
                                        <?php
                                        $childLink = $child['link_url'];
                                        if (stripos($childLink, 'javascript') !== 0 && stripos($childLink, 'http') !== 0) {
                                            $childLink = asset($childLink);
                                        }
                                        ?>
                                        <a href="<?= $childLink; ?>">
                                            <?= htmlspecialchars($child['tab_name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</aside>

