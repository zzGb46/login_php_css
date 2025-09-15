
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../index.css">
    <title>Document</title>
</head>
<body>
<?php 
require '../conexao.php';
?>
<div id="alinhamento3">
    <label>Já tem cadastro?</label>
    <a href="../index.php"><button>Voltar</button></a>
</div>


<div id="alinhamento4">
    <form action="cadastro.php" method="POST" class="frm">
        <input type="text" name="user" placeholder="user">
        <input type="password" name="senha" placeholder="senha">
        <input type="text" name="nome" placeholder="nome">
        <input type="submit" placeholder="ENVIAR">
    </form>
</div>
    
</body>
</html>