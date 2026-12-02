<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Создан персонаж {$this->name}";
    }

    public function takeDamage($dmg) {
        $this->hp -= $dmg;

        if ($this->hp < 0) {
            $this->hp = 0;
        }

        $this->log[] = "Персонаж получил урон: {$dmg}";
    }

    public function heal($amount) {
        $this->hp += $amount;

        if ($this->hp > self::MAX_HP) {
            $this->hp = self::MAX_HP;
        }

        $this->log[] = "Персонаж восстановил здоровье: {$amount}";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}";
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $enemy = $args[0];

            $this->log[] = "Атака оружием {$weapon}: урон {$damage}";
            return "Персонаж атаковал {$enemy}";
        }

        return "Такой способности нет";
    }

    public function printLog() {
        echo "<ol>";

        foreach ($this->log as $entry) {
            echo "<li>{$entry}</li>";
        }

        echo "</ol>";
    }
}

$character = new GameCharacter("Артур");

echo $character->attackWithSword("Орк") . "<br>";
echo $character->attackWithBow("Гоблин") . "<br>";
echo $character->attackWithAxe("Дракон") . "<br>";

$character->takeDamage(20);
$character->heal(10);
$character->levelUp();

echo $character . "<br>";

$character->printLog();
?>