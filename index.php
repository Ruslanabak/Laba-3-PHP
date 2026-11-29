<?php

require 'vendor/autoload.php';

use App\MagicClass;

echo "1. __construct() — срабатывает при создании нового объекта через new:" . PHP_EOL;
$obj = new MagicClass();

echo PHP_EOL . "2. __set() — срабатывает при записи значения в несуществующее/недоступное свойство:" . PHP_EOL;
$obj->property = 'test';

echo PHP_EOL . "3. __get() — срабатывает при чтении несуществующего/недоступного свойства:" . PHP_EOL;
$value = $obj->property;

echo PHP_EOL . "4. __isset() — срабатывает при проверке несуществующего свойства функциями isset() или empty():" . PHP_EOL;
isset($obj->property);

echo PHP_EOL . "5. __unset() — срабатывает при удалении несуществующего свойства через unset():" . PHP_EOL;
unset($obj->property);

echo PHP_EOL . "6. __call() — срабатывает при вызове несуществующего или недоступного обычного метода:" . PHP_EOL;
$obj->unknownMethod('arg1', 'arg2');

echo PHP_EOL . "7. __callStatic() — срабатывает при вызове несуществующего или недоступного статического метода:" . PHP_EOL;
MagicClass::unknownStaticMethod('arg1');

echo PHP_EOL . "8. __invoke() — срабатывает при попытке вызвать объект как функцию (\$obj()):" . PHP_EOL;
$obj();

echo PHP_EOL . "9. __toString() — срабатывает при попытке преобразовать объект в строку (например, через echo):" . PHP_EOL;
echo $obj . PHP_EOL;

echo PHP_EOL . "10. __clone() — срабатывает при клонировании объекта с помощью ключевого слова clone:" . PHP_EOL;
$clonedObj = clone $obj;

echo PHP_EOL . "11. __serialize() и __unserialize() — срабатывают при сериализации и десериализации объекта (PHP 7.4+):" . PHP_EOL;
$serialized = serialize($obj);
$unserialized = unserialize($serialized);

echo PHP_EOL . "12. __sleep() и __wakeup() — устаревшие методы сериализации (в PHP 8+ перекрываются __serialize/__unserialize):" . PHP_EOL;
$obj->__sleep();
$obj->__wakeup();

echo PHP_EOL . "13. __debugInfo() — срабатывает при выводе отладочной информации об объекте через var_dump():" . PHP_EOL;
var_dump($obj);

echo PHP_EOL . "14. __set_state() — статический метод, срабатывающий при экспорте объекта через var_export():" . PHP_EOL;
$exported = var_export($obj, true);
eval('$restoredObj = ' . $exported . ';');

echo PHP_EOL . "15. __destruct() — срабатывает автоматически при уничтожении объектов в конце работы скрипта:" . PHP_EOL;
// === Геометрия в ООП ===
use App\Point;
use App\Vector;

echo PHP_EOL . "=== ГЕОМЕТРИЯ В ООП ===" . PHP_EOL;

// a. Точка с произвольными координатами T1
$T1 = new Point(2, 5);
echo "Точка T1: ({$T1->x}, {$T1->y})" . PHP_EOL;

// b. Произвольный вектор V1
$V1 = new Vector(3, 4);
echo "Вектор V1: ({$V1->x}, {$V1->y}), длина = " . $V1->length() . PHP_EOL;

// c. Нулевой вектор V2
$V2 = new Vector(0, 0);
echo "Вектор V2: ({$V2->x}, {$V2->y}), нулевой? " . ($V2->isZero() ? 'Да' : 'Нет') . PHP_EOL;

// d. Вектор V3, перпендикулярный V1 (3*(-4) + 4*3 = 0)
$V3 = new Vector(-4, 3);
echo "Вектор V3: ({$V3->x}, {$V3->y}), длина = " . $V3->length() . PHP_EOL;
echo "V3 перпендикулярен V1? " . ($V3->isPerpendicularTo($V1) ? 'Да' : 'Нет') . PHP_EOL;
// 4. Длина каждого вектора
echo PHP_EOL . "4. Длины векторов:" . PHP_EOL;
echo "Длина V1: " . $V1->length() . PHP_EOL;
echo "Длина V2: " . $V2->length() . PHP_EOL;
echo "Длина V3: " . $V3->length() . PHP_EOL;
// 5. Проверка перпендикулярности V3 и V1
echo PHP_EOL . "5. Проверка перпендикулярности:" . PHP_EOL;
echo "V3 перпендикулярен V1? " . ($V3->isPerpendicularTo($V1) ? 'Да' : 'Нет') . PHP_EOL;
echo "V1 перпендикулярен V3? " . ($V1->isPerpendicularTo($V3) ? 'Да' : 'Нет') . PHP_EOL;
// 6. Перенос точки T1 на вектор V1
echo PHP_EOL . "6. Перенос точки T1({$T1->x}, {$T1->y}) на вектор V1({$V1->x}, {$V1->y}):" . PHP_EOL;
$T1->moveX($V1->x);
$T1->moveY($V1->y);
echo "Новые координаты точки T1: ({$T1->x}, {$T1->y})" . PHP_EOL;