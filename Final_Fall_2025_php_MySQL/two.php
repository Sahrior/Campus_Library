<?php

function calculate($item_sold, $number_of, $target){

    $total = $item_sold * $number_of;

    $perfomance = "";

    if($total >= 500){
        $perfomance = "EXCELLENT";
    }else if($total >= 300){
        $perfomance = "GOOD";
    }else if($total >= 150){
        $perfomance = "AVERAGE";
    }else if($total < 150 && $total >=0){
        $perfomance = "POOR";
    }else{
        $perfomance = "INVALID INPUT";
    }


    $diff = abs($target-$total);

    $result = "";

    if($total<$target){
        $result= "Below target by $diff";
    }else{
        $result= "Avobe target by $diff";
    }


    echo"Total item: $total <br>";
    echo"Perfomance: $perfomance<br>";
    echo"Result: $result <br>";


}

calculate(25,12,300);
calculate(40,10,350);
calculate(15,10,200);
calculate(8,10,120);



?>


