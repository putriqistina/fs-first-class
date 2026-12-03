<?php

    /*DFP40443: Full Stack Web Development
    Activity: My First PHP Script
    Name: Putri
    */

    // This line prints a message to the browser
    echo "Hello Putri!";

    $name = "Putri";
    $umur = 19;
    $berat = 50;
    $isStudent = true;

    # you can include HTML tags inside echo
    echo "<h1>Welcome to my Full Stack Web Development Class</h1>";
    echo "<br>";
    echo "<h2>Selamat Datang</h2>";

    echo "<hr>";

    //Display output
    echo $umur ."<br>"; 
    echo $berat ."<br>";
    echo $isStudent ."<br>";

    $name = "Putri";

    echo "Name $name" ."<br>"; //produces --Name Putri
    echo 'Name $name' ."<br>"; //produces --Name $nama

    echo "<hr>";
    echo "<h3>Variable vs Constant</h3>";

    //1. Defining a Constant ( Fixed VALUE)
    define("TAX_RATE", 0.06); //6% Sales Tax
    
    //2. Declaraing Variables ( Can Changes)
    $itemName = "Laptop";
    $price = 2500;

    $itemName = "Keyboard";
    $price = 15;

    //3. Calculation
    $totalTax = $price * TAX_RATE;
    $totalPrice = $price + $totalTax;

    //4. Output
    echo "Item: " . $itemName . "<br>";
    echo "Base Price: RM " . $price . "<br>";
    echo "Total with Tax: RM " . $totalPrice;

    echo "<hr>";

    //Define constant
    define("SITE_URL", "https://pkt.mypolycc.edu.my");

    //Using Constant
    echo 'Thank you for visitng - ' . SITE_URL ."<br>";
?>



