<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Salário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">
  <form class="form" action="resposta.php" method="post">
    
    <span class="title">Cálculo</span>

    <div class="input-container">
      <input class="input" type="text" name="nome" placeholder="Informe seu nome" required>
    </div>

    <div class="input-container">
      <input class="input" type="text" name="salario" placeholder="Salário por hora" required>
    </div>

    <div class="input-container">
      <input class="input" type="text" name="horas" placeholder="Horas trabalhadas" required>
    </div>

    <div class="login-button">
      <input class="input" type="submit" value="Calcular">
    </div>

    <div class="texture"></div>

  </form>
</div>

</body>
</html>