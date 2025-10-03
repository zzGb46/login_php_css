<?php
echo '<pre>';
session_start();
require '../conexao.php';

function foi2()
{
  global $pdo;
  return $pdo->query("SELECT * from tb_user ORDER BY id_user DESC");


}

// function chamando($usuario, $senha, $nome){
//     global $pdo;
//     $query = ('SELECT * from tb_user where usuario = :usuario and senha = :senha and nome= :nome ORDER BY id DESC');
//     $resultado2= $pdo->prepare($query); 
//     $resultado2->bindParam(':usuario', $usuario);
//     $resultado2->bindParam(':senha', $senha);
//     $resultado2->bindParam(':nome', $nome);
//     $resultado2->execute();
//     return $resultado2;
// }


echo 'hi ' . $_SESSION['usuario'];


// var_export($logado);

// var_export(foi2());






// var_export(foi2());

// echo '</pre>';


// if (!empty($_GET['id_user'])) {
//   require 'conexao.php';
//   $id = $_GET['id_user'];

// }


?>



<!DOCTYPE html>
<html lang="en">
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: arial, sans-serif;
        }
        body{
            background-image: linear-gradient(to top, yellow, white, blue );
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
        }
        header{
            width: 100%;
            padding: 20px;
            background: black;
            color: white;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
        }
        main{
            margin-top: 40px;
            background-image: linear-gradient(to top, white, grey, black);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            width: 80%;
            max-width: 900px;
        }
        h2{
            color: white;
            margin-bottom: 20px;
            text-align: center;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td{
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th{
            background: black;
            color: white;
        }
        tr:hover{
            background: #f2f2f2;
        }
        .mensagem{
            margin-top: 20px;
            padding: 15px;
            background-color: black;
            color: white;
            text-align: center;
            font-size: 18px;
            border-radius: 10px;
        }
    </style>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Document</title>
</head>

<body>
  <a href="../index.php"><button>Voltar para login ou cadastrado</button></a>
  <div>
    <table class="table">
      <thead>
        <tr>
          <th>id_user</th>
          <th>usuario</th>
          <th>senha</th>
          <th>nome</th>
          <th>...</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $resultado = foi2();
        while ($lista = $resultado->fetch(PDO::FETCH_ASSOC)) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($lista['id_user']) . "</td>";
          echo "<td>" . htmlspecialchars($lista['usuario']) . "</td>";
          echo "<td>" . htmlspecialchars($lista['senha']) . "</td>";
          echo "<td>" . htmlspecialchars($lista['nome']) . "</td>";
          echo "<td>" . "<a href='../alterar_dash.php?id_user=" .  $lista['id_user'] . "'><button>ALTERAR</button></a>" . "</td>";
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </div>

    <?php
  if (isset($_POST['entrada'], $_POST['saida'], $_POST['calendario'], $_POST['nome'])) {
    $entrada = $_POST['entrada'];
    $saida = $_POST['saida'];
    $data = $_POST['calendario'];
    $nome = $_POST['nome'];

    $agendamento = "INSERT INTO tb_horario(entrada, saida, calendario, nome)
    values(:entrada, :saida, :calendario, :nome);";
    $resolucao = $pdo->prepare($agendamento);
    $resolucao->bindParam(':entrada', $entrada);
    $resolucao->bindParam(':saida', $saida);
    $resolucao->bindParam(':calendario', $data);
    $resolucao->bindParam(':nome', $nome);
    $sucess = $resolucao->execute();

    if ($sucess) {
      echo "<span style='color:green;'>horario cadastrado com sucesso";
    } else {
      echo "<span style='color:red;'>erro";
    }
  }

  ?>


    <h2>Cadastrar horario de agendamento?</h2>
  <form method="POST" action="">
    <label>Nome interessado:</label>
    <input type="text" name="nome" required><br><br>

    <label>Data:</label>
    <input type="date" name="calendario" required><br><br>

    <label>Entrada:</label>
    <input type="time" name="entrada" required><br><br>

    <label>Saida:</label>
    <input type="time" name="saida" required><br><br>

    <input type="submit" value="cadastra" name="SendCadHorario">
  </form>
</body>

</html>