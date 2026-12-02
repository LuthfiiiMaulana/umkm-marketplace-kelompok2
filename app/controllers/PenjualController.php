<?php
/**
 * PenjualController: placeholder proteksi role. Fitur dashboard penjual dikerjakan di branch berikutnya.
 */
class PenjualController extends Controller
{
    public function index(): void
    {
        Session::requireRole(['seller']);
        echo '<h1>Dashboard Penjual</h1><p>Halo, ' . htmlspecialchars(Session::user()['name']) . '.</p>';
        echo '<p><a href="' . BASE_URL . '/auth/logout">Logout</a></p>';
    }
}
