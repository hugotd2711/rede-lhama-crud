<?php
require_once "conexao.php";

$ranksValidos = ["Membro", "VIP", "MVP", "Staff"];
$mensagem = "";
$dados = ["nickname" => "", "email" => "", "idade" => "", "rank" => "Membro", "observacao" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dados["nickname"]   = trim($_POST["nickname"] ?? "");
    $dados["email"]      = trim($_POST["email"] ?? "");
    $dados["idade"]      = (int)($_POST["idade"] ?? 0);
    $dados["rank"]       = $_POST["rank"] ?? "Membro";
    $dados["observacao"] = trim($_POST["observacao"] ?? "");

    if ($dados["nickname"] === "" || !filter_var($dados["email"], FILTER_VALIDATE_EMAIL)) {
        $mensagem = '<div class="alert alert-error">Preencha nickname e um e-mail válido.</div>';
    } elseif ($dados["idade"] < 10 || $dados["idade"] > 99) {
        $mensagem = '<div class="alert alert-error">A idade deve estar entre 10 e 99.</div>';
    } elseif (!in_array($dados["rank"], $ranksValidos, true)) {
        $mensagem = '<div class="alert alert-error">Rank inválido.</div>';
    } else {
        try {
            // Verifica se o nickname já existe
            $stmt = $conexao->prepare("SELECT id FROM jogadores WHERE nickname = ?");
            $stmt->bind_param("s", $dados["nickname"]);
            $stmt->execute();
            $stmt->store_result();
            $existe = $stmt->num_rows > 0;
            $stmt->close();

            if ($existe) {
                $mensagem = '<div class="alert alert-error">Já existe um jogador com esse nickname!</div>';
            } else {
                // `rank` precisa de crase: é palavra reservada no MySQL 8
                $stmt = $conexao->prepare("INSERT INTO jogadores (nickname, email, idade, `rank`, observacao) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiss", $dados["nickname"], $dados["email"], $dados["idade"], $dados["rank"], $dados["observacao"]);
                $stmt->execute();
                $stmt->close();

                $mensagem = '<div class="alert alert-success">Jogador cadastrado com sucesso!</div>';
                $dados = ["nickname" => "", "email" => "", "idade" => "", "rank" => "Membro", "observacao" => ""];
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $mensagem = '<div class="alert alert-error">Erro ao cadastrar. Tente novamente.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Rede Lhama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="index.html" class="logo-area">
                <img src="logo.png" alt="Rede Lhama">
                <div class="logo-text">REDE <span>LHAMA</span></div>
            </a>
            <nav>
                <a href="index.html">Home</a>
                <a href="quem-somos.html">Quem somos</a>
                <a href="cadastro.php" class="active">Cadastro</a>
                <a href="consulta.php">Consulta</a>
                <a href="atualizacao.php">Atualização</a>
                <a href="exclusao.php">Exclusão</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="section-title">Cadastro de Jogador</h2>
        <p class="section-subtitle">Create — Registre um novo jogador no sistema.</p>

        <div class="form-card">
            <?= $mensagem ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nickname">Nickname *</label>
                    <input type="text" id="nickname" name="nickname" required placeholder="Ex: SteveBuilder" value="<?= htmlspecialchars($dados["nickname"]) ?>">
                </div>

                <div class="form-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" required placeholder="Ex: jogador@email.com" value="<?= htmlspecialchars($dados["email"]) ?>">
                </div>

                <div class="form-group">
                    <label for="idade">Idade *</label>
                    <input type="number" id="idade" name="idade" required min="10" max="99" placeholder="Ex: 16" value="<?= htmlspecialchars((string)$dados["idade"]) ?>">
                </div>

                <div class="form-group">
                    <label for="rank">Rank</label>
                    <select id="rank" name="rank">
                        <?php foreach ($ranksValidos as $r): ?>
                            <option value="<?= $r ?>" <?= $dados["rank"] === $r ? "selected" : "" ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="observacao">Observação</label>
                    <textarea id="observacao" name="observacao" rows="3" placeholder="Informação extra (opcional)"><?= htmlspecialchars($dados["observacao"]) ?></textarea>
                </div>

                <button type="submit" class="btn">Cadastrar Jogador</button>
            </form>
        </div>
    </div>

    <footer>
        <p>© 2026 Rede Lhama — Todos os direitos reservados</p>
        <p style="margin-top: 6px;">Projeto acadêmico com operações CRUD</p>
    </footer>
</body>
</html>
