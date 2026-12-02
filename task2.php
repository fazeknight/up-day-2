<?php
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

class Cart {
    private $items = [];
    public static $totalCarts = 0;

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    public function getTotal() {
        $sum = 0;

        foreach ($this->items as $item) {
            $sum += $item->price;
        }

        return $sum;
    }

    public function getCount() {
        return count($this->items);
    }

    public function printReceipt() {
        echo "Чек:<br>";

        foreach ($this->items as $item) {
            echo "{$item->title} — {$item->price} руб.<br>";
        }

        echo "Количество товаров: " . $this->getCount() . "<br>";

        $sum = $this->getTotal();

        echo "Сумма: {$sum} руб.<br>";

        if ($sum > 10000) {
            $discount = $sum * 5 / 100;
            echo "Скидка 5%: {$discount} руб.<br>";
            $sum -= $discount;
        }

        echo "Итого: {$sum} руб.<br>";
    }
}

$cart = new Cart();

$cart->addProduct(new Product("Смартфон", 25000));
$cart->addProduct(new Product("Наушники", 3000));
$cart->addProduct(new Product("Чехол", 500));
$cart->addProduct(new Product("Зарядное устройство", 1500));

$cart->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts;
?>