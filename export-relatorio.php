<?php
/**
 * Exporta relatório de reposição em CSV
 */
require_once 'includes/auth.php';
exigirLogin();
require_once 'includes/produtos_helper.php';

$produtosAtivos = getProdutos(true);
$estoqueBaixo = array_values(array_filter($produtosAtivos, fn($p) => ($p['status'] ?? '') === 'baixo'));

$linhas = [];
$linhas[] = ['Prioridade', 'Codigo', 'Produto', 'Qtd atual', 'Minimo', 'Comprar', 'Fornecedor', 'Custo estimado'];

foreach ($estoqueBaixo as $p) {
    $falta = max(0, (int)$p['minimo'] - (int)$p['quantidade']);
    $sugerido = max($falta, (int)ceil($p['minimo'] * 0.5));
    if ($falta > 0) {
        $sugerido = max($falta, $sugerido);
    } else {
        $sugerido = max(1, (int)ceil($p['minimo'] * 0.3));
    }
    $prioridade = ((int)$p['quantidade'] === 0)
        ? 'Urgente'
        : (((int)$p['quantidade'] <= (int)$p['minimo'] / 2) ? 'Alta' : 'Média');
    $custo = $sugerido * (float)$p['preco'];

    $linhas[] = [
        $prioridade,
        $p['codigo'],
        $p['nome'],
        (int)$p['quantidade'],
        (int)$p['minimo'],
        $sugerido,
        $p['fornecedor'] ?? '',
        number_format($custo, 2, '.', ''),
    ];
}

$nome = 'mecstock-reposicao-' . date('Y-m-d-His') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nome . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');
// BOM para Excel reconhecer UTF-8
fwrite($out, "\xEF\xBB\xBF");
foreach ($linhas as $linha) {
    fputcsv($out, $linha, ';');
}
fclose($out);
exit;
