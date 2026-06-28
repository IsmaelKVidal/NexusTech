<?php
require_once("conexao.php");
include("templates/header.php");


$sql = "SELECT * FROM produtos WHERE categoria_id = 3";
$resultado = mysqli_query($conexao, $sql);


$lista_produtos = [];
while ($linha = mysqli_fetch_assoc($resultado)) {
    $lista_produtos[] = $linha;
}
?>

<?php
function formatarPreco($valor)
{
    $valor_formatado = "R$ " . number_format($valor, 2, ',', '.');
    return $valor_formatado;
}
?>

<h2 class="container mt-4 text-white text-center">ACESSÓRIOS</h2>

<div class="container mt-4">
    <div class="row">

        <?php if (empty($lista_produtos)): ?>

            <div class="col-12">
                <div class="alert alert-info text-center" role="alert">
                    Desculpe, nenhum produto foi encontrado nesta categoria!
                </div>
            </div>

        <?php else: ?>



            <?php foreach ($lista_produtos as $produto): ?>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center p-3">
                        <img src="img/<?php echo $produto['imagem'] ?>" class="card-img-top mx-auto" alt="Imagem" style="max-height: 200px; object-fit: contain;">

                        <div class="card-body">
                            <h5 class="card-title"><?php echo $produto['nome'] ?></h5>
                            <h4 class="preco_color"><?php echo formatarPreco($produto['preco']); ?></h4>
                            <a href="#" class="btn btn-success w-100 mt-2" onclick="alert('Produto adicionado ao carrinho com sucesso!')">Comprar</a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
include("templates/footer.php");
?>