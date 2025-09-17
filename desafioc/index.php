<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscricão</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1 id="h3">Calculadora</h1>

    
    <form action="processar.php" method="POST" class="forms">
        <div>
            <label for="numero1">numero 1</label>
            <input type="number" id="numero1" name="numero1" required>
        </div>
        
        <div>
            <label for="numero1">numero 2</label>
            <input type="number" id="numero2" name="numero2" required>
        </div>

        <div>
            <label for="calc">Escolha sua operaçao</label>
            
            <select id="calc" name="calc" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
        </div>
        
        <button type="submit">
            Fazer calculo
        </button>
    </form>
</body>
</html>
