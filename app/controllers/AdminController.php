<?php
/**
 * AdminController: placeholder proteksi role. Fitur panel admin dikerjakan di branch berikutnya.
 */
class AdminController extends Controller
{
    public function index(): void
    {
        Session::requireRole(['admin']);
        echo '<h1>Panel Admin</h1><p>Halo, ' . htmlspecialchars(Session::user()['name']) . '.</p>';
        echo '<p><a href="' . BASE_URL . '/auth/logout">Logout</a></p>';
    }
}
