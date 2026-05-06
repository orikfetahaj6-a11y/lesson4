<?php

// $x = "hello"
// print_r($x)

//    $x = 5;
//    echo gettype($x)."<br>";
//    $y = 15.4;
//    echo gettype($y)."<br>";
//    $z = "hello";
//    echo gettype($z)."<br>";

   
    //   function diplayPHPVersion(){
    //        echo"this is php" . phpversion();
    //        echo "/n";
    //   }
    //   diplayPHPVersion();

    // function sum(){
    //     $value = 120+20;
    //     echo $value;
    // }
    // sum();



    // funtion maximum($x,$y){
    //     if($x>$y){
    //         return $x
    //     }else{
    //         return $y;
    //     }
    // }

    // $test = maximum(20,40);
    // echo $test;

    function pjestimi($n){
     if(($n%2)==0){
        return "$n eshte i pjestushem me 2";  
    }else{
        return "$n nuk eshte i pjestushem me 2";
    }

    }
    print_r(pjestimi(8));

    // $x = 5;
    // function localVariable(){
    //     $y = 10;
    //     echo $y;
    // }
    // localVariable();
    // echo $x;


    // $x = 5;
    // $y = 10;
    // function sum(){
    //     global $x,$y,$c;
    //     $c = $x +$y;
    // }
    // sum()
    // echo $c;


    

?>