<?php
class Fraction {
    private $numerator;
    private $denominator;

    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;

        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть равен 0. Установлено значение 1.<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();
            case "numerator":
                return $this->numerator;
            case "denominator":
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

$fraction1 = new Fraction(3, 4);
$fraction2 = new Fraction(10, 0);

echo $fraction1 . "<br>";
echo $fraction1->decimal . "<br>";

echo $fraction2 . "<br>";
echo $fraction2->decimal . "<br>";
?>