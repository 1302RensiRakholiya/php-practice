<?php
function result($percentage){
    if ($percentage >=40){
        return "Pass";
    }
    return "Fail";
}
// echo result(89)."<br>";
// // echo "<br>";
// echo result(7);

?>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Mark1:<input type="number" name="mark1" ><br>
    Mark2:<input type="number" name="mark2" ><br>
    Marks3:<input type="number" name="mark3" ><br>
    <button type="submit" name="submit">Submit</button>
</form>
<?php
    if(isset($_POST["submit"])){
        
        $mark1=$_POST["mark1"];
        $mark2=$_POST["mark2"];
        $mark3= $_POST["mark3"];
        echo "<br> Marks:".$mark1."-".$mark2."-".$mark3;
        $total=$mark1+$mark2+$mark3;
        $percentage= $total/3;
        echo "<br> Total: ".$total;
        echo "percentage:".$percentage."<br>";
        echo "result:".result($percentage);
        echo "<hr>";
    }
?>
<?php
function  square($n){
    return $n*$n;

}
echo square(5);
?>
