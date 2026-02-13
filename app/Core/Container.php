<?php
namespace App\Core;

final class Container
{
    private array $bindings = [];
    private array $instances = [];

    public function bind(string $id, callable $factory): void
    {
        $this->bindings[$id] = $factory;
    }

    public function singleton(string $id, callable $factory): void
    {
        $this->bindings[$id] = function ($c) use ($id, $factory) {
            if (!isset($this->instances[$id])) {
                $this->instances[$id] = $factory($c);
            }
            return $this->instances[$id];
        };
    }

    public function get(string $id): mixed
    {
        if (isset($this->instances[$id])) return $this->instances[$id];

        if (!isset($this->bindings[$id])) {
            // auto-resolve classes with no args (simple)
            if (class_exists($id)) {
                return new $id();
            }
            throw new \RuntimeException("Container cannot resolve: {$id}");
        }

        return ($this->bindings[$id])($this);
    }
}
