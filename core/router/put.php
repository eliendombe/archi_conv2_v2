<?php
namespace Core\Router;

trait Put
{
    public function put($path, $callable)
    {
        $this->addRoute('PUT', $path, $callable);
    }
}
