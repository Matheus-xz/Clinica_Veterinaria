<?php
$host = "localhost";   // ou o IP/host do seu MySQL
$port = "3306";        // porta padrão (confirme no Workbench)
$db   = "clinicaVeterinaria"; // nome do banco
$user = "root";        // usuário configurado no MySQL
$pass = "Matheus25*";  // senha configurada no MySQL

try {
    // tenta conectar
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Conexão realizada com sucesso!<br>";

    // testa listando os bancos disponíveis
    $stmt = $pdo->query("SHOW DATABASES;");
    echo "📂 Bancos disponíveis:<br>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Database'] . "<br>";
    }

} catch (PDOException $e) {
    echo "❌ Erro na conexão: " . $e->getMessage();
}
?>