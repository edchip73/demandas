<?php
namespace App\Core;

class Router
{
    private $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
        'PATCH' => []
    ];
    
    private $notFoundHandler;
    private $middlewares = [];
    private $groupMiddleware = [];
    private $currentGroupPrefix = '';

    public function add($method, $path, $callback)
    {
        $method = strtoupper($method);
        $path = $this->currentGroupPrefix . $path;
        
        $this->routes[$method][$path] = [
            'callback' => $callback,
            'middleware' => $this->groupMiddleware
        ];
        
        return $this;
    }

    public function before(callable $middleware)
    {
        $this->middlewares[] = $middleware;
        return $this;
    }

    public function group(string $prefix, callable $callback, array $middleware = [])
    {
        $previousPrefix = $this->currentGroupPrefix;
        $previousMiddleware = $this->groupMiddleware;
        
        $this->currentGroupPrefix = $previousPrefix . $prefix;
        $this->groupMiddleware = array_merge($previousMiddleware, $middleware);
        
        call_user_func($callback, $this);
        
        $this->currentGroupPrefix = $previousPrefix;
        $this->groupMiddleware = $previousMiddleware;
        
        return $this;
    }

    public function notFound($callback)
    {
        $this->notFoundHandler = $callback;
        return $this;
    }

    public function redirect($url, $statusCode = 302)
    {
        header("Location: $url", true, $statusCode);
        exit;
    }

    private function executeMiddleware(array $middlewares)
    {
        foreach ($middlewares as $middleware) {
            if (is_callable($middleware)) {
                $result = call_user_func($middleware);
                
                if ($result === false) {
                    return false;
                }
            }
        }
        return true;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $found = false;

        // Executa middlewares globais
        if (!$this->executeMiddleware($this->middlewares)) {
            return;
        }

        foreach ($this->routes[$method] as $route => $routeData) {
            $callback = $routeData['callback'];
            $routeMiddleware = $routeData['middleware'];
            
            // Converte a rota para padrão regex
            $pattern = '#^' . preg_replace('/\{(\w+)(?::([^}]+))?\}/', '(?P<$1>$2)', $route) . '$#';
            
            if (preg_match($pattern, $uri, $matches)) {
                // Executa middlewares da rota
                if (!$this->executeMiddleware($routeMiddleware)) {
                    return;
                }
                
                $found = true;
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                if (is_callable($callback)) {
                    call_user_func_array($callback, $params);
                } elseif (is_string($callback)) {
                    list($controller, $action) = explode('@', $callback);
                    $controllerClass = "App\\Controllers\\{$controller}";
                    
                    if (class_exists($controllerClass)) {
                        $controllerInstance = new $controllerClass();
                        
                        if (method_exists($controllerInstance, $action)) {
                            call_user_func_array([$controllerInstance, $action], $params);
                        } else {
                            throw new \Exception("Método {$action} não existe no controlador {$controllerClass}");
                        }
                    } else {
                        throw new \Exception("Controlador {$controllerClass} não encontrado");
                    }
                }
                break;
            }
        }

        if (!$found) {
            if ($this->notFoundHandler) {
                call_user_func($this->notFoundHandler);
            } else {
                http_response_code(404);
                echo "Página não encontrada";
            }
        }
    }
}