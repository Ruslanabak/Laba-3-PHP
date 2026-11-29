<?php

namespace App;

class MagicClass
{
    private $data = [];

    public function __construct()
    {
        echo __METHOD__ . PHP_EOL;
    }

    public function __destruct()
    {
        echo __METHOD__ . PHP_EOL;
    }

    public function __call(string $name, array $arguments)
    {
        echo __METHOD__ . PHP_EOL;
    }

    public static function __callStatic(string $name, array $arguments)
    {
        echo __METHOD__ . PHP_EOL;
    }

    public function __get(string $name)
    {
        echo __METHOD__ . PHP_EOL;
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        echo __METHOD__ . PHP_EOL;
        $this->data[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        echo __METHOD__ . PHP_EOL;
        return isset($this->data[$name]);
    }

    public function __unset(string $name): void
    {
        echo __METHOD__ . PHP_EOL;
        unset($this->data[$name]);
    }

    public function __sleep(): array
    {
        echo __METHOD__ . PHP_EOL;
        return ['data'];
    }

    public function __wakeup(): void
    {
        echo __METHOD__ . PHP_EOL;
    }

    public function __serialize(): array
    {
        echo __METHOD__ . PHP_EOL;
        return $this->data;
    }

    public function __unserialize(array $data): void
    {
        echo __METHOD__ . PHP_EOL;
        $this->data = $data;
    }

    public function __toString(): string
    {
        echo __METHOD__ . PHP_EOL;
        return "Объект MagicClass";
    }

    public function __invoke(...$args): void
    {
        echo __METHOD__ . PHP_EOL;
    }

    public static function __set_state(array $an_array): self
    {
        echo __METHOD__ . PHP_EOL;
        return new self();
    }

    public function __clone()
    {
        echo __METHOD__ . PHP_EOL;
    }

    public function __debugInfo(): array
    {
        echo __METHOD__ . PHP_EOL;
        return ['info' => 'debug data'];
    }
}