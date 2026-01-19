<?php
namespace Core\Router;

trait Delete
{
    public function delete($path, $callable)
    {
        $this->addRoute('DELETE', $path, $callable);
    }
}
