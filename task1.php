<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = $pages;
    }

    private function validateYear($y) {
        if ($y < 1450 || $y > date("Y")) {
            return 0;
        }
        return $y;
    }

    public function getInfo() {
        return "\"{$this->title}\", {$this->author}, {$this->year} г., {$this->pages} стр.";
    }

    public function isThick() {
        return $this->pages > 500;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Преступление и наказание", "Ф. М. Достоевский", 1866, 671);
$book3 = new Book("Капитанская дочка", "А. С. Пушкин", 1836, 192);

echo $book1->getInfo();
if ($book1->isThick()) {
    echo " — объёмное издание";
}
echo "<br>";

echo $book2->getInfo();
if ($book2->isThick()) {
    echo " — объёмное издание";
}
echo "<br>";

echo $book3->getInfo();
if ($book3->isThick()) {
    echo " — объёмное издание";
}
echo "<br>";
?>