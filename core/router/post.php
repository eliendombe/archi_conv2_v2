<?php
namespace Core\Router;

trait Post
{
    public function post($path, $callable)
    {
        $this->addRoute('POST', $path, $callable);
    }
}
