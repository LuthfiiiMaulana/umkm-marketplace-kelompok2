<?php
/**
 * HomeController: placeholder sementara. Beranda sebenarnya dikerjakan di branch UI Pembeli.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $user = Session::user();
        echo '<h1>' . APP_NAME . '</h1>';
        if ($user) {
            echo '<p>Halo, ' . htmlspecialchars($user['name']) . ' (' . htmlspecialchars($user['role']) . ')</p>';
            echo '<p><a href="' . BASE_URL . '/auth/logout">Logout</a></p>';
        } else {
            echo '<p><a href="' . BASE_URL . '/auth/login">Masuk</a> | <a href="' . BASE_URL . '/auth/register">Daftar</a></p>';
        }
    }
}
