<?php
require_once __DIR__ . '/../config.php';

$pageTitle = 'Question 1';
$activeMenu = 'qone.php';

include __DIR__ . '/../includes/app-header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
    <section id="main-content">
        <section class="wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <section class="panel">
                        <header class="panel-heading">
                            Login & Session Handling (Q1)
                        </header>
                        <div class="panel-body">
                            <p>The login page uses the provided Minimal Admin theme and submits the credentials through jQuery AJAX. Credentials are validated against <code>assdt_users</code> with md5 hashing and active status verification. After successful validation the session stores the user data and the visitor is redirected to the dashboard.</p>
                            <ul>
                                <li><strong>Session rules:</strong> dashboard and question pages redirect unauthenticated visitors to the login page. Logged-in users attempting to revisit the login form are forwarded to the dashboard.</li>
                                <li><strong>Security:</strong> prepared statements are used for credential checks and the last login IP is persisted for audit reference.</li>
                                <li><strong>UX:</strong> the form displays contextual validation failures without reloading the page.</li>
                            </ul>
                            <p>Use the form at <a href="<?= asset('login.php'); ?>">login.php</a> to verify the behaviour.</p>
                        </div>
                    </section>
                </div>
            </div>
        </section>
    </section>
<?php include __DIR__ . '/../includes/app-footer.php'; ?>

