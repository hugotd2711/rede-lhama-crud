<?php
require_once "conexao.php";

$busca = isset($_GET["busca"]) ? trim($_GET["busca"]) : "";

if ($busca !== "") {
    $stmt = $conexao->prepare("SELECT id, nickname, email, idade, `rank`, data_cadastro FROM jogadores WHERE nickname LIKE ? ORDER BY id DESC");
    $termo = "%" . $busca . "%";
    $stmt->bind_param("s", $termo);
} else {
    $stmt = $conexao->prepare("SELECT id, nickname, email, idade, `rank`, data_cadastro FROM jogadores ORDER BY id DESC");
}

$stmt->execute();
$jogadores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta | Rede Lhama</title>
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
                <a href="consulta.php" class="active">Consulta</a>
                <a href="atualizacao.php">Atualização</a>
                <a href="exclusao.php">Exclusão</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="section-title">Consulta de Jogadores</h2>
        <p class="section-subtitle">Read — Visualize e pesquise todos os jogadores cadastrados.</p>

        <form method="GET" class="form-group" style="max-width: 360px; margin-bottom: 24px;">
            <label for="busca">Buscar por nickname</label>
            <input type="text" id="busca" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Digite o nickname e tecle Enter...">
        </form>

        <div id="resultado">
            <?php if (count($jogadores) === 0): ?>
                <div class="alert alert-info">Nenhum jogador encontrado.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nickname</th>
                                <th>E-mail</th>
                                <th>Idade</th>
                                <th>Rank</th>
                                <th>Data Cadastro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jogadores as $j): ?>
                                <tr>
                                    <td><?= (int)$j["id"] ?></td>
                                    <td><strong><?= htmlspecialchars($j["nickname"]) ?></strong></td>
                                    <td><?= htmlspecialchars($j["email"]) ?></td>
                                    <td><?= (int)$j["idade"] ?></td>
                                    <td><?= htmlspecialchars($j["rank"]) ?></td>
                                    <td><?= $j["data_cadastro"] ? date("d/m/Y H:i", strtotime($j["data_cadastro"])) : "—" ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p style="margin-top:14px; color:var(--text-muted); font-size:0.9rem;">
                    Total: <strong style="color:#fff"><?= count($jogadores) ?></strong> jogador(es)
                </p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>© 2026 Rede Lhama — Todos os direitos reservados</p>
        <p style="margin-top: 6px;">Projeto acadêmico com operações CRUD</p>
    </footer>
</body>
</html>
