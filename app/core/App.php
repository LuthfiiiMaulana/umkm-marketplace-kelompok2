<?php
/**
 * App: router utama. URL /controller/method/param1/param2
 * Contoh: /auth/login -> AuthController::login()
 * (Router.php bawaan kerangka proyek digantikan oleh App.php.)
 */
class App
{
    protected string $controller = DEFAULT_CONTROLLER;
    protected string $method = 'index';
    protected array $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (!empty($url[0])) {
            $name = ucfirst(strtolower($url[0])) . 'Controller';
            if (preg_match('/^[A-Za-z]+$/', $url[0]) && file_exists(BASE_PATH . "/app/controllers/{$name}.php")) {
                $this->controller = $name;
                array_shift($url);
            } else {
                $this->notFound();
            }
        }

        require_once BASE_PATH . '/app/controllers/' . $this->controller . '.php';
        $instance = new $this->controller();

        if (!empty($url[0])) {
            if (method_exists($instance, $url[0]) && (new ReflectionMethod($instance, $url[0]))->isPublic()) {
                $this->method = $url[0];
                array_shift($url);
            } else {
                $this->notFound();
            }
        }

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$instance, $this->method], $this->params);
    }

    protected function parseUrl(): array
    {
        if (!isset($_GET['url'])) {
            return [];
        }
        return explode('/', filter_var(trim($_GET['url'], '/'), FILTER_SANITIZE_URL));
    }

    protected function notFound(): void
    {
        http_response_code(404);
        die('404 - Halaman tidak ditemukan.');
    }
}
