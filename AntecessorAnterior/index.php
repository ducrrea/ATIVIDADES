<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor & Anterior</title>
</head>
<style>
    body{
        background-color: #972144;
        font-family: 'Segoe UI', sans-serif;
    }
    #a{
        background-color: #df4870;
        max-width: 50%;
        margin: auto;
        padding: 10px;
        color: black;
        border-radius: 15px;
    }
    input[type="number"]{
     width: 100%;
     padding: 10px;
     border-radius: 8px;
     border: none;
     margin: 10px 0;
     box-sizing: border-box;
    }
    button{
        background-color: #a12848bd;
        max-width: 50%;
        margin: auto;
        padding: 10px;
        color: black;
        border-radius: 15px;
        border-color: #a12848bd;
    }
    h1{
        text-align: center;
        color: #e2c7cf;
    }
</style>
<body>
    <h1>Sistema - Anterior & Sucessor</h1>
    <div id ="a">
    <form method="POST" action="resposta.php">
        <label>Número escolhido:</label>
        <input type="number" name="numero" id="numero">
        <button type="submit">Enviar</button>
    </div>
    </form>
</body>
</html>