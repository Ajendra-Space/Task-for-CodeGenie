<?php
require_once __DIR__ . '/../config.php';

$pageTitle = 'My Profile';
$activeMenu = 'MyProfile.php';

$user = currentUser();

include __DIR__ . '/../includes/app-header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
                <div class="col-lg-8">
                    <section class="panel">
                        <header class="panel-heading">
                            Profile Overview
                        </header>
                        <div class="panel-body">
                            <p><strong>Name:</strong> <?= htmlspecialchars($user['full_name']); ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
                            <p>Profile details can be extended here as needed.</p>
                        </div>
                    </section>
                </div>
            </div>  
        </section>
    </section>
<?php include __DIR__ . '/../includes/app-footer.php'; ?>

