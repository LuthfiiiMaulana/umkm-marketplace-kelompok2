<?php
// Front Controller - titik masuk tunggal aplikasi
require_once __DIR__ . '/app/config/app.php';
require_once __DIR__ . '/app/core/Session.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/App.php';

Session::start();
new App();
