<?php

namespace App;

class Vector
{
    public $x;
    public $y;

    public function __construct(float $x = 0, float $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
    }

    // Определение длины вектора
    public function length(): float
    {
        return hypot($this->x, $this->y);
    }

    // Проверка на то, что вектор является нулевым
    public function isZero(): bool
    {
        return $this->x == 0 && $this->y == 0;
    }

    // Проверка на перпендикулярность другому вектору
    public function isPerpendicularTo(Vector $other): bool
    {
        return ($this->x * $other->x + $this->y * $other->y) == 0;
    }
}