<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        background-color: #972144;
        font-family: 'Segoe UI', sans-serif;
    }
    #c{
        background-color: #df4870;
        max-width: 50%;
        margin: auto;
        padding: 30px;
        color: black;
        border-radius: 15px;
        text-align: center;
    }
    input[type="number"]{
     width: 100%;
     padding: 10px;
     border-radius: 8px;
     border: none;
     margin: 10px 0;
     box-sizing: border-box;
    }
    #d{
        background-color: #e9d4d9;
        max-width: 50%;
        margin: auto;
        padding: 10px;
        color: black;
        border-radius: 15px;
        text-align: center;
    }
</style>
<body>
<div id="c">
<?php
session_start();
$_SESSION ["aterior"] = "Número";
if(isset($_POST ["numero"])){
$numero = $_POST ["numero"];
$anterior = $numero - 1;
$sucessor = $numero + 1;


echo "<strong><div id='d'>RESULTADOS:</div></strong><br>";
echo "<strong>Número anterior:</strong> $anterior<br>";
echo "<strong>Número Sucessor:</strong> $sucessor";
}
?>
</div>
</body>
</html>