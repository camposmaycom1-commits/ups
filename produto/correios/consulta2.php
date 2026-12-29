<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');

if (isset($_GET['cpf'])) {
    $cpf = $_GET['cpf'];
    $apiUrl = "https://api.apinow.sbs/api/cpf?token=43700f90e8667e05ff3ba0466a25e5e0d3c2c55ff32fdc48652078b9644d745c&cpf=" . urlencode($cpf);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    
    if ($response === false) {
        echo json_encode([
            'erro' => true, 
            'mensagem' => curl_error($ch)
        ]);
    } else {
        // Imprime diretamente a resposta
        echo $response;
    }
    
    curl_close($ch);
} else {
    echo json_encode([
        'erro' => true, 
        'mensagem' => 'CPF não fornecido'
    ]);
}
?>