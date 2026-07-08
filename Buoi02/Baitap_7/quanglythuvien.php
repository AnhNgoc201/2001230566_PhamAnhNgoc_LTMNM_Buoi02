<?php

// Interface Downloadable
interface Downloadable
{
    public function download();
}

// Lớp Book
class Book
{
    public $title;
    public $author;
    public $price;

    // Constructor
    public function __construct($title, $author, $price)
    {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    // Hiển thị thông tin sách
    public function display()
    {
        echo "<h3>Thông tin sách</h3>";
        echo "Tên sách: " . $this->title . "<br>";
        echo "Tác giả: " . $this->author . "<br>";
        echo "Giá: " . number_format($this->price) . " VNĐ<br>";
    }
}

// Lớp Ebook kế thừa Book và implements Downloadable
class Ebook extends Book implements Downloadable
{
    public $fileSize;

    // Constructor
    public function __construct($title, $author, $price, $fileSize)
    {
        parent::__construct($title, $author, $price);
        $this->fileSize = $fileSize;
    }

    // Ghi đè phương thức display()
    public function display()
    {
        parent::display();
        echo "Dung lượng file: " . $this->fileSize . " MB<br>";
    }

    // Cài đặt phương thức của Interface
    public function download()
    {
        echo "Đang tải Ebook \"" . $this->title . "\"...<br>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quản lý thư viện</title>
</head>
<body>

<h2>Quản Lý Thư Viện</h2>

<form method="post">

    Tên sách:
    <input type="text" name="title" required><br><br>

    Tác giả:
    <input type="text" name="author" required><br><br>

    Giá:
    <input type="number" name="price" required><br><br>

    Dung lượng file (MB):
    <input type="number" name="fileSize" required><br><br>

    <input type="submit" name="btn" value="Hiển thị">

</form>

<?php

if(isset($_POST["btn"]))
{
    $ebook = new Ebook(
        $_POST["title"],
        $_POST["author"],
        $_POST["price"],
        $_POST["fileSize"]
    );

    echo "<hr>";

    $ebook->display();

    echo "<br>";

    $ebook->download();
}

?>

</body>
</html>