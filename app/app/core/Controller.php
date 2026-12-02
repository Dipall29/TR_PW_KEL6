<?php
abstract class Controller {
    protected function view(string $name, array $data = [], string $pageTitle = 'Lattea Coffee', string $active = ''): void {
        extract($data);
        ob_start();
        require BASE_PATH . "/app/views/$name.php";
        $content = ob_get_clean();
        require BASE_PATH . '/app/views/layout.php';
    }
}
