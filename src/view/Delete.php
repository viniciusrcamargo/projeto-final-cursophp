<?php
require_once '../model/Contato.php'; // importa a Classe Contato

$contato = new Contato();

$listClients = [];
if (!empty($_GET['id'])) { // não está vazio o id
    $listClients = $contato->selectOne($_GET['id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($contato->delete($_POST) === true) {
        header('Location: Index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exclusão de Contato</title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <!-- Opcional: seu CSS para ajustes finos
    <link rel="stylesheet" href="assets/style.css">
    -->
</head>
<body class="bg-light">
<header class="py-4 mb-4 border-bottom bg-white">
    <div class="container">
        <h1 class="h3 m-0">Exclusão de Contato</h1>
    </div>
</header>

<main class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Confirmar Exclusão</strong>
                </div>
                <div class="card-body">
                    <?php if (!empty($listClients)) { ?>
                        <?php foreach ($listClients as $list) { ?>
                            <div class="alert alert-danger" role="alert">
                                Esta ação é irreversível. Tem certeza de que deseja excluir este contato?
                            </div>

                            <form action="Delete.php" method="post" onsubmit="return confirm('Deseja realmente excluir este contato?');">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($list['ID']); ?>">

                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nome"
                                        name="nome"
                                        value="<?php echo htmlspecialchars($list['NOME']); ?>"
                                        readonly
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="endereco" class="form-label">Endereço</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="endereco"
                                        name="endereco"
                                        value="<?php echo htmlspecialchars($list['ENDERECO']); ?>"
                                        readonly
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        value="<?php echo htmlspecialchars($list['EMAIL']); ?>"
                                        readonly
                                    >
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-danger">Excluir</button>
                                    <a href="Index.php" class="btn btn-outline-secondary">Cancelar</a>
                                </div>
                            </form>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="alert alert-warning mb-0" role="alert">
                            Nenhum contato encontrado para o ID informado.
                            <div class="mt-2">
                                <a href="Index.php" class="btn btn-sm btn-outline-secondary">Voltar</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>
</html>