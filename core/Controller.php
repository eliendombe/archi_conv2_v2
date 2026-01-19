<?php
namespace Core;

abstract class Controller
{
    /**
     * Render a view properly
     * @param string $view Path to view file inside views folder (e.g. 'home/index')
     * @param array $data Data to pass to the view
     */
    protected function render(string $view, array $data = [])
    {
        extract($data);
        
        // Define the path to the view file
        // Assumes a 'views' directory at the root, or within core depending on structure
        // Let's assume a standard structure: root/views/
        $viewPath = dirname(__DIR__, 2 ) . '/views/' . $view . '.php';

        if (file_exists($viewPath)) {
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            // Should verify if we have a layout
            // For now, just echo content
            echo $content;
        } else {
            die("View file not found: $viewPath");
        }
    }

    /**
     * Return JSON response
     * @param mixed $data
     * @param int $status HTTP status code
     */
    protected function json($data, int $status = 200)
    {
        header("Content-Type: application/json");
        http_response_code($status);
        echo json_encode($data);
        exit;
    }
}
