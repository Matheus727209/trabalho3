<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Resultado</title>

<style>
/* From Uiverse.io by HoseinParvaresh */
::selection {
  background-color: gray;
}

body {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  font-family: Arial, sans-serif;
  margin: 0;

  /* Amber Glow Background */
  background-image: radial-gradient(
    125% 125% at 50% 90%,
    #161616 40%,
    #d4b98a 150%
  );
  background-size: 100% 100%;
  background-repeat: no-repeat;
}

.container {
  margin: 0 auto;
  display: flex;
  justify-content: center;
  align-items: center;
}

.form {
  width: 400px;
  height: auto;
  padding: 2rem;
  background-image: linear-gradient(to bottom, #424242, #212121);
  display: flex;
  align-items: center;
  flex-direction: column;
  border-radius: 0.5rem;
}

.title {
  color: wheat;
  margin-bottom: 2rem;
  font-size: 2rem;
}

.resultado {
  color: wheat;
  text-align: center;
  line-height: 1.8rem;
}
</style>

</head>
<body>

<?php
$nome = $_POST["nome"];
$salario = $_POST["salario"];
$horas = $_POST["horas"];

$Tb = $salario * $horas;
$desconto = ($Tb / 100) * 8;
$liquido = $Tb - $desconto;
?>

<div class="container">
  <div class="form">
    <p class="title">Resultado</p>

    <div class="resultado">
      <p>Olá, <?php echo $nome; ?>!</p>
      <p>Salário bruto: R$ <?php echo $Tb; ?></p>
      <p>Desconto (8%): R$ <?php echo $desconto; ?></p>
      <p>Salário líquido: R$ <?php echo $liquido; ?></p>
    </div>

  </div>
</div>

</body>
</html>