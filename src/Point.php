<?php

namespace App;

class Point
{
    public $x;
    public $y;

    public function __construct(float $x = 0, float $y = 0)
    {
        $this->x = $x;
        $this->y = $y;
    }

    // Перенос точки по оси X
    public function moveX(float $dx): void
    {
        $this->x += $dx;
    }

    // Перенос точки по оси Y
    public function moveY(float $dy): void
    {
        $this->y += $dy;
    }

    // Перенос точки сразу по обеим осям X и Y
    public function move(float $dx, float $dy): void
    {
        $this->x += $dx;
        $this->y += $dy;
    }
}