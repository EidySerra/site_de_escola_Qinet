<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Matrícula</title>
    <link rel="stylesheet" href="estilo_matricula.css">
</head>
<body>
    <div class="container">
        <h1>Confirmação de Matrícula</h1>
        <p>Obrigado, <?php echo htmlspecialchars($_GET['nome']); ?>! Sua matrícula foi realizada com sucesso.</p>
</div> 
   
    
</body>
</html>