<html>
<body>
<h2>Book Registration</h2>

<form method="post">
    Title: <input type="text" name="title"><br><br>
    Author: <input type="text" name="author"><br><br>
    Price: <input type="number" name="price"><br><br>

    <input type="submit" name="add" value="Add Book">
    <input type="submit" name="search" value="Search">
    <input type="submit" name="update" value="Update Price">
    <input type="submit" name="show" value="Show All">
</form>

<?php
$conn = mysqli_connect("localhost", "root", "", "library");

if(!$conn)
    die("Connection Failed");

if(isset($_POST['add']))
{
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    $sql = "INSERT INTO books(title,author,price)
            VALUES('$title','$author','$price')";

    mysqli_query($conn, $sql);

    echo "Book Added Successfully";
}

if(isset($_POST['search']))
{
    $title = $_POST['title'];

    $sql = "SELECT * FROM books WHERE title='$title'";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result))
    {
        echo "Title: ".$row['title']."<br>";
        echo "Author: ".$row['author']."<br>";
        echo "Price: ".$row['price']."<br>";
    }
}

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $price = $_POST['price'];

    $sql = "UPDATE books SET price='$price'
            WHERE title='$title'";

    mysqli_query($conn, $sql);

    echo "Book Price Updated Successfully";
}

if(isset($_POST['show']))
{
    $sql = "SELECT * FROM books";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result))
    {
        echo $row['id']." | ";
        echo $row['title']." | ";
        echo $row['author']." | ";
        echo $row['price']."<br>";
    }
}

mysqli_close($conn);
?>

</body>
</html>
