<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>
    <?php

        // Exersise 1: Indexed Array

        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo "Exercise 1: Product Categories\n";
        foreach($categories as $category) {
            echo $category ,"<br>";
        }

        // Exersise 2: Associative Array

        $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
        ];

        echo "\nExercise 2: Associative Array <br><br>";
        echo $product["name"] . "<br>";
        echo $product["price"]. "<br>";
        echo $product["stock"] . "<br><br>";

        // Exersice 3: Multidimensional array
        $products = [
        ["id"=>101, "name"=>"Wireless Mouse", "category"=>"Accessories", "price"=>850, "stock"=>12],
        ["id"=>102, "name"=>"USB-C Cable", "category"=>"Accessories", "price"=>350, "stock"=>25],
        ["id"=>103, "name"=>"Laptop", "category"=>"Accessories", "price"=>50000, "stock"=>20],
        ["id"=>104, "name"=>"Phones", "category"=>"Accessories", "price"=>35000, "stock"=>9],
        ["id"=>105, "name"=>"HeadPhones", "category"=>"Accessories", "price"=>3500, "stock"=>6]
        ];


        // Exersice 4: Display each product using foreach
        echo "\nExercise 4: Product List <br>";
        foreach ($products as $item) {
            echo "Name: " . $item["name"] . "<br>";
            echo "Category: " . $item["category"] . "<br>";
            echo "Price: " . $item["price"] . "<br>";
            echo "Stock: " . $item["stock"] . "<br><br>";
        }

        // Exercise 5: 
        $priceAbove500 = array_filter($products, function ($item) {
            return $item["price"] > 500;
        }); 

        echo "Exercise 5: Products With Price Greater Than 500 <br><br>";
        foreach ($priceAbove500 as $product) {
            echo $product["name"] . " - " . $product["price"] . "<br><br>";
        }

        // Exersice 6: 
        $lowStock = array_filter($products, function($item) {
            return $item["stock"] < 10;
        });

        echo "<br>Exercise 6: Product with stock below 10. <br>";
        foreach ($lowStock as $item) {
            echo $item["name"] . " - " . $item["stock"] . "<br>";
        }

        // Exersice 7: Use array_map() to create a new array containing the names of all products.  Display the resulting names. 
        $productNames = array_map(function ($item) {
            return $item["name"];
        }, $products);

        echo "<br>Exercise 7: Product Names <br>";
        foreach ($productNames as $name) {
            echo $name . "<br>";
        }

        // Exercise 8: Create product display strings using array_map()

        $productDisplay = array_map(function ($item) {
            return sprintf("%s - Rs. %s", $item["name"], $item["price"]);
        }, $products);

        echo "<br>Exercise 8: Product Display Strings<br>";
        foreach ($productDisplay as $product) {
            echo $product . "<br>";
        }

        // Exercise 9: Calculate total value of all stock using array_reduce()
        $totalStockValue = array_reduce($products, function ($total, $item) {
            return $total + ($item["price"] * $item["stock"]);
        }, 0);

        echo "<br>Exercise 9: Total Stock Value<br>";
        echo "Rs. " . $totalStockValue . "<br>";

        // Exercise 10: count the product with stock value greater than zero.
        $productCount = array_reduce($products, function ($count, $item) {
            if ($item["stock"] > 0) {
                return $count + 1;
            }

            return $count;
        }, 0);

        echo "<br>Exercise 10: Available Product Count<br>";
        echo $productCount . "<br>";

        // Exercise 11: array_reverse()

        $reversedProducts = array_reverse($products);

        echo "<br>Exercise 11: Reversed Product Catalogue<br>";
        print_r($reversedProducts) . "<br>";

        // Exercise 12: formatPrice()

        function formatPrice($price) {
            return "Rs. " . $price;
        }

        echo "<br>Exercise 12: Formatted Product Prices<br>";
        foreach ($products as $product) {
            echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
        }

        // Exercise 13: getProductsUnderPrice() function
        function getProductsUnderPrice($products, $maxPrice) {
            return array_filter($products, function ($item) use ($maxPrice) {
                return $item["price"] <= $maxPrice;
            });
        }

        $affordableProducts = getProductsUnderPrice($products, 1000);

        echo "<br>Products Under or Equal to Rs. 1000:<br>";

        foreach ($affordableProducts as $product) {
            echo $product["name"] . " - " . formatPrice($product["price"]) . "<br>";
        }

    ?>
</body>
</html>
