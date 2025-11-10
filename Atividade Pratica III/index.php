<?php
$htmlResultado = "";
$erro = "";
$valorBusca = "";
if (!empty($_POST['pais'])) {
    
    $nomePais = $_POST['pais'];
    $valorBusca = $nomePais;

    $linksite = "<a href='https://restcountries.com/'>restcountries.com</a>";
    $url = "https://restcountries.com/v3.1/name/" . urlencode($nomePais) . "?fullText=true";

    $dadosJSON = @file_get_contents($url);

    if ($dadosJSON) {

        $dados = json_decode($dadosJSON, true);

        $pais = $dados[0];

        $capital = isset($pais['capital'][0]) ? $pais['capital'][0] : 'N/A';

        $area = isset($pais['area']) ? number_format($pais['area'], 0, ',', '.') . ' km²' : 'N/A';

        $moedas = 'N/A';
        if (isset($pais['currencies']) && is_array($pais['currencies'])) {
            $listaMoedas = [];
            foreach ($pais['currencies'] as $codigo => $infoMoeda) {
                $simbolo = isset($infoMoeda['symbol']) ? $infoMoeda['symbol'] : '';
                $listaMoedas[] = $infoMoeda['name'] . " ($simbolo / $codigo)";
            }
            $moedas = implode(', ', $listaMoedas);
        }
        
        $fusoHorario = isset($pais['timezones']) ? implode(', ', $pais['timezones']) : 'N/A';

        
        $htmlResultado = "
            <div class='resultado'>
                <p style='color:blue;'>Todas as informações abaixo são da API fornecida pela $linksite</p>
                <h2>" . $pais['name']['common'] . " (" . $pais['cca2'] . ")</h2>
                <p><strong>Capital:</strong> " . $capital . "</p>
                <p><strong>Região:</strong> " . $pais['region'] . "</p>
                <p><strong>População:</strong> " . $pais['population'] . "</p>
                <p><strong>Área Territorial:</strong> " . $area . "</p>
                <p><strong>Moeda(s):</strong> " . $moedas . "</p> <p><strong>Fuso(s) Horário(s):</strong> " . $fusoHorario . "</p> <img src='" . $pais['flags']['svg'] . "' alt='Bandeira de " . $pais['name']['common'] . "' style='width: 100px;'>
            </div>
        ";
        
    } else {
        $erro = "<p style='color:red;'>País não encontrado. Tente digitar em Inglês</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurar País</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <h1>Pesquisar País</h1>

    <form action="index.php" method="POST">
        <input type="text" id="pais" name="pais" placeholder="Digite o nome do país..." value="<?php echo $valorBusca; ?>">
        <button type="submit">Procurar</button>
    </form>
    <div id="resultado">
        <?php
        if ($erro) {
            echo $erro;
        } else {
            echo $htmlResultado;
        }
        ?>
    </div>

</body>
</html>
