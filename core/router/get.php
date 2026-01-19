<?php
namespace Core\Router;

trait Get
{
    public function get($path, $callable)
    {
        $this->addRoute('GET', $path, $callable);
    }
}
