<?php
require '../model/Contato.php'; // importa a Classe Contato

$contato = new Contato(); // instancia da Classe Contato

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contato->insert($_POST);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Contatos</title>
    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Tema claro é padrão no Bootstrap 5; opcionalmente, você pode manter seu CSS -->
    <!-- <link rel="stylesheet" href="assets/Style.css"> -->
</head>
<body class="bg-light">
<header class="py-4 mb-4 border-bottom bg-white">
    <div class="container">
        <h1 class="h3 m-0">Cadastro de Contatos</h1>
    </div>
</header>

<main class="container">
    <!-- Formulário de cadastro -->
    <section class="row">
        <div class="col-12 col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Novo Contato</strong>
                </div>
                <div class="card-body">
                    <form action="Index.php" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" id="nome" name="nome" class="form-control" required>
                            <div class="invalid-feedback">Informe o nome.</div>
                        </div>

                        <div class="mb-3">
                            <label for="endereco" class="form-label">Endereço</label>
                            <input type="text" id="endereco" name="endereco" class="form-control" required>
                            <div class="invalid-feedback">Informe o endereço.</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                            <div class="invalid-feedback">Informe um e-mail válido.</div>
                        </div>

                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de contatos -->
        <div class="col-12 col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <strong>Contatos</strong>
                    <!-- Espaço para ações futuras (buscar, filtros, etc.) -->
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nome</th>
                                    <th>Endereço</th>
                                    <th>E-mail</th>
                                    <th class="text-center" colspan="2">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $registros = $contato->select(); ?>
                                <?php if (empty($registros)) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Nenhum contato cadastrado</td>
                                    </tr>
                                <?php } else { ?>
                                    <?php foreach ($registros as $c) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($c[1]); ?></td>
                                            <td><?php echo htmlspecialchars($c[2]); ?></td>
                                            <td><?php echo htmlspecialchars($c[3]); ?></td>
                                            <td class="text-center">
                                                <a class="btn btn-sm btn-outline-secondary" href="Edit.php?id=<?php echo urlencode($c[0]); ?>">Editar</a>
                                            </td>
                                            <td class="text-center">
                                                <a class="btn btn-sm btn-outline-danger" href="Delete.php?id=<?php echo urlencode($c[0]); ?>" onclick="return confirm('Deseja realmente excluir este contato?');">Excluir</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Bootstrap JS (Bundle inclui Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Validação de formulário do Bootstrap -->
<script>
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
</body>
</html>