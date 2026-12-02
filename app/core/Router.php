<?php
class Router {
    private array $routes = [];

    public function get(string $pattern, array $handler): void {
        $this->routes[] = [$pattern, $handler];
    }

    public function dispatch(string $uri): void {
        foreach ($this->routes as [$pattern, $handler]) {
            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';
            if (preg_match($regex, $uri, $m)) {
                $args = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                [$class, $method] = $handler;
                (new $class())->$method(...array_values($args));
                return;
            }
        }
        (new PageController())->notFound();
    }
}
