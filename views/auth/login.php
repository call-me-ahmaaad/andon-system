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
                <h1 class="login__header">Login</h1>
            </div>
            <form class="login__inputs" action="/login" method="post" novalidate autocomplete="off">
                <div class="form-field form-field--username">
                    <label class="form-field__label" for="username">Username</label>
                    <input class="form-field__value" type="text" name="username" id="username" required>
                    <span class="form-field__status">Username cannot be empty</span>
                </div>
                <div class="form-field form-field--password">
                    <label class="form-field__label" for="password">Password</label>
                    <input class="form-field__value" type="password" name="password" id="password" required>
                    <span class="form-field__status">Password cannot be empty</span>
                </div>
                <button class="form__button form__button--primary" type="submit">Login</button>
            </form>
        </div>
    </div>
</body>

</html>