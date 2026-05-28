<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Andon System</title>
    <link rel="shortcut icon" href="/img/andon-system_icon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/css/reset.css">
    <link rel="stylesheet" href="/css/base.css">
    <link rel="stylesheet" href="/css/pages/login.css">
</head>

<body>
    <div class="login">
        <div class="login__banner">
            <img class="login__banner-image" src="/img/andon-system_banner.webp" alt="Login Banner Image">
        </div>
        <div class="login__form">
            <div class="login__header">
                <img class="login__logo" src="/img/andon-system_logo.svg" alt="Andon System">
                <h1 class="login__title">Andon System</h1>
            </div>
            <form class="login__inputs" id="login-form" action="/login" method="post" novalidate autocomplete="off">
                <div class="form-field form-field--username">
                    <label class="form-field__label" for="username">Username</label>
                    <input class="form-field__value" type="text" name="username" id="username" required
                        placeholder="Input your username">
                    <span class="form-field__status" id="username-status"></span>
                </div>
                <div class="form-field form-field--password">
                    <label class="form-field__label" for="password">Password</label>
                    <input class="form-field__value" type="password" name="password" id="password" required
                        placeholder="Input your password">
                    <span class="form-field__status" id="password-status"></span>
                </div>
                <button class="form__button form__button--primary" type="submit" id="login-btn">Login</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/validation/login.js"></script>

    <?php require __DIR__ . '/../alerts/info.php'; ?>
</body>

</html>