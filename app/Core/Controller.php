<?php

namespace app\Core;

class Controller
{
    protected function render($view, $data = [])
    {
        extract($data);

        // Default values
        $title = $title ?? "Sistema de Facturación";
        $scripts = $scripts ?? [];
        $styles = $styles ?? [];
        $noLayout = $noLayout ?? false;

        require_once __DIR__ . '/../../views/layout/header.php';

        if (!$noLayout) {
            require_once __DIR__ . '/../../views/layout/sidebar.php';
        }

        $viewPath = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            echo "Vista no encontrada: " . $view;
        }

        require_once __DIR__ . '/../../views/layout/footer.php';
    }

    protected function renderPartial($view, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Vista parcial no encontrada: " . $view;
        }
    }

    protected function redirect($path)
    {
        header('Location: /Facturacion_Electronica' . $path);
        exit;
    }

    protected function requireAuth()
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/login');
        }
    }

    protected function jsonResponse($data, $message = null, $extra = null, $statusCode = 200)
    {
        // If first argument is boolean, treat as success/message/data signature
        if (is_bool($data)) {
            $response = [
                'success' => $data,
                'message' => $message
            ];
            if ($extra !== null) {
                $response['data'] = $extra;
            }
            // If message was actually the status code (as per original signature, though unusual)
            if (is_int($message) && $message >= 100 && $message < 600) {
                $statusCode = $message;
            }
        } else {
            // Original signature: jsonResponse($data, $statusCode)
            $response = $data;
            if (is_int($message)) {
                $statusCode = $message;
            }
        }

        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    protected function getJsonInput()
    {
        $json = file_get_contents('php://input');
        return json_decode($json, true);
    }
}
