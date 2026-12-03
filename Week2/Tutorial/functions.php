<?php

// Exercise 12: Format a price
function formatPrice($price)
{
    return "Rs. " . number_format($price);
}


// Exercise 13: Get products at or below a maximum price
function getProductsUnderPrice($products, $maximumPrice)
{
    return array_filter($products, function ($product) use ($maximumPrice) {
        return $product["price"] <= $maximumPrice;
    });
}

?>
