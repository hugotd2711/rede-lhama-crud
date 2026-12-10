<?php
require_once "conexao.php";

$mensagem = "";

// Excluir
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);

    if ($id <= 0) {
        $mensagem = '<div class="alert alert-error">Selecione um jogador válido.</div>';
    } else {
        try {
            $stmt = $conexao->prepare("DELETE FROM jogadores WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $removidos = $stmt->affected_rows;
            $stmt->close();

            if ($removidos > 0) {
                $mensagem = '<div class="alert alert-success">Jogador excluído com sucesso!</div>';
            } else {
                $mensagem = '<div class="alert alert-error">Jogador não encontrado.</div>';
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $mensagem = '<div class="alert alert-error">Erro ao excluir. Tente novamente.</div>';
        }
    }
}

// Lista atual (carregada depois da exclusão)
$jogadores = $conexao->query("SELECT id, nickname, email, `rank` FROM jogadores ORDER BY nickname")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusão | Rede Lhama</title>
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
                <a href="cadastro.php">Cadastro</a>
                <a href="consulta.php">Consulta</a>
                <a href="atualizacao.php">Atualização</a>
                <a href="exclusao.php" class="active">Exclusão</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="section-title">Exclusão de Jogador</h2>
        <p class="section-subtitle">Delete — Remova um jogador permanentemente do sistema.</p>

        <div class="form-card" style="margin-bottom: 30px;">
            <?= $mensagem ?>

            <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este jogador?')">
                <div class="form-group">
                    <label>Selecione o jogador para excluir</label>
                    <select name="id" required>
                        <option value="">-- Escolha um jogador --</option>
                        <?php foreach ($jogadores as $j): ?>
                            <option value="<?= (int)$j['id'] ?>">
                                <?= htmlspecialchars($j['nickname']) ?> (<?= htmlspecialchars($j['rank']) ?>) — ID: <?= (int)$j['id'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-danger">Excluir Jogador</button>
            </form>
        </div>

        <h2 class="section-title" style="font-size:1.2rem;">Lista atual</h2>
        <div style="margin-top: 16px;">
            <?php if (count($jogadores) === 0): ?>
                <div class="alert alert-info">Nenhum jogador cadastrado.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nickname</th>
                                <th>E-mail</th>
                                <th>Rank</th>
                                <th>ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jogadores as $j): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($j['nickname']) ?></strong></td>
                                    <td><?= htmlspecialchars($j['email']) ?></td>
                                    <td><?= htmlspecialchars($j['rank']) ?></td>
                                    <td><?= (int)$j['id'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>© 2026 Rede Lhama — Todos os direitos reservados</p>
        <p style="margin-top: 6px;">Projeto acadêmico com operações CRUD</p>
    </footer>
</body>
</html>
