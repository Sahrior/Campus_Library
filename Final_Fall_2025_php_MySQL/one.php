<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!--<link rel="stylesheet" href="style.css"> -->
</head>
<body>

    <div class="full">

        <form action="one.php" method ="post" class="box" >
            <label class="txt" >CT 1: </label>
            <input class ="boxs" type="text" name ="ct1"><br>

            <label class="txt">CT 2: </label>
            <input class ="boxs" type="text" name ="ct2"><br>

            <label class="txt">CT 3: </label>
            <input class ="boxs" type="text" name ="ct3"><br>

            <label class="txt">Mid Term Marks: </label>
            <input class ="boxs" type="text" name ="mid"><br>

            <label class="txt">Final Marks: </label>
            <input class ="boxs" type="text" name ="final"><br>

            <br><br>
            <input type="submit" name ="sub" ><br>
        </form>


    </div>

    
</body>
</html>

<?php 


    if(isset($_POST["ct1"],$_POST["ct2"],$_POST["ct3"],$_POST["mid"],$_POST["final"],$_POST["sub"])){

        $c1 = $_POST["ct1"];
        $c2 = $_POST["ct2"];
        $c3 = $_POST["ct3"];

        $b1 = 0;
        $b2 = 0;

        if($c1>$c2 && $c1>$c3){
            $b1 = $c1;
        }else if($c2>$c1 && $c2>$c3){
            $b1 = $c2;
        }else{
            $b1 = $c3;
        }

        if($c1>$c2 && $c1<$c3){
            $b2 = $c1;
        }else if($c2>$c1 && $c2<$c3){
            $b2 = $c2;
        }else{
            $b2 = $c3;
        }

        $mid =  $_POST["mid"];
        $final =  $_POST["final"];
        $besttwo = $b1 +$b2;

        $total = $b1 + $b2 + $mid + $final;

        echo "Best two ct total: ". $besttwo . "<br>";
        echo "Mid Term mark: ". $mid . "<br>";
        echo "Final mark: ". $final . "<br>";

        if($total>54){
            echo "Total mark: ". $total . "<br>";
            echo "Passed";
        }else{
            echo "Total mark: ". $total . "<br>";
            echo "Failed";
        }



    }

    

    

    

?>
