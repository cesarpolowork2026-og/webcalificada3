<?php
// Calcular el factorial del número enviado en el formulario
$n = isset($_GET['n']) ? (int) $_GET['n'] : null;
$factorial = null;
$error = null;

if ($n !== null) {
    if ($n < 0) {
        $factorial = 'indefinido';
    } elseif ($n > 20) {
        $error = 'El número debe ser menor o igual a 20';
    } else {
        $factorial = 1;
        for ($i = 2; $i <= $n; $i++) {
            $factorial *= $i;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factorial de un número</title>
    <style>
        body   { font-family: Arial, sans-serif; text-align: center; background: #f0f4f8; }
        input  { padding: 8px; font-size: 16px; width: 100px; }
        button { padding: 8px 16px; font-size: 16px; }
        .res   { margin-top: 20px; font-size: 22px; }
    </style>
</head>
<body>
    <h1>Factorial de un número</h1>

    <form method="get">
        <input type="number" name="n" max="20" required value="<?php echo $n ?? ''; ?>">
        <button type="submit">Calcular</button>
    </form>

    <?php if ($error) { ?>
        <p class="res" style="color:red"><?php echo $error; ?></p>
    <?php } elseif ($factorial !== null) { ?>
        <p class="res"><?php echo $n; ?>! = <strong><?php echo $factorial; ?></strong></p>
    <?php } ?>
</body>
</html>
