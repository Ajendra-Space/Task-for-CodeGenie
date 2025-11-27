<?php
require_once __DIR__ . '/config.php';
redirectIfAuthenticated();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Assessment Panel</title>
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/style-responsive.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/font.css'); ?>">
    <link rel="stylesheet" href="<?= asset('css/font-awesome.css'); ?>">
    <script src="<?= asset('js/jquery2.0.3.min.js'); ?>"></script>
</head>
<body class="login-body">
    <div class="container">
        <form class="login-form" id="loginForm" autocomplete="off">
            <h2 class="form-heading">Assessment Login</h2>
            <div class="login-wrap">
                <div id="loginAlert" class="alert alert-danger" style="display:none;"></div>
                <input type="email" class="form-control" placeholder="Email Address" name="email" required autofocus>
                <input type="password" class="form-control" placeholder="Password" name="password" minlength="8" required>
                <button class="btn btn-lg btn-login btn-block" type="submit" id="loginSubmit">
                    Sign in
                </button>
            </div>
        </form>
    </div>

    <script>
        $('#loginForm').on('submit', function (event) {
            event.preventDefault();
            $('#loginSubmit').prop('disabled', true).text('Signing in...');
            $('#loginAlert').hide();

            $.ajax({
                method: 'POST',
                url: 'api/login.php',
                data: $(this).serialize(),
                dataType: 'json'
            }).done(function (response) {
                if (response.success) {
                    window.location.href = response.redirect;
                    return;
                }
                $('#loginAlert').text(response.message || 'Unable to login').show();
            }).fail(function () {
                $('#loginAlert').text('Unexpected error. Please retry.').show();
            }).always(function () {
                $('#loginSubmit').prop('disabled', false).text('Sign in');
            });
        });
    </script>
</body>
</html>

