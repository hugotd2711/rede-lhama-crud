<?php
require_once "conexao.php";

$ranksValidos = ["Membro", "VIP", "MVP", "Staff"];
$mensagem = "";
$jogador = null;

function buscarJogador(mysqli $conexao, int $id): ?array
{
    $stmt = $conexao->prepare("SELECT id, nickname, email, idade, `rank`, observacao FROM jogadores WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $res ?: null;
}

// Atualiza (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id         = (int)($_POST["id"] ?? 0);
    $nickname   = trim($_POST["nickname"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $idade      = (int)($_POST["idade"] ?? 0);
    $rank       = $_POST["rank"] ?? "";
    $observacao = trim($_POST["observacao"] ?? "");

    if ($id <= 0 || $nickname === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = '<div class="alert alert-error">Preencha nickname e um e-mail válido.</div>';
    } elseif ($idade < 10 || $idade > 99) {
        $mensagem = '<div class="alert alert-error">A idade deve estar entre 10 e 99.</div>';
    } elseif (!in_array($rank, $ranksValidos, true)) {
        $mensagem = '<div class="alert alert-error">Rank inválido.</div>';
    } else {
        try {
            // Nickname não pode repetir em outro jogador
            $stmt = $conexao->prepare("SELECT id FROM jogadores WHERE nickname = ? AND id <> ?");
            $stmt->bind_param("si", $nickname, $id);
            $stmt->execute();
            $stmt->store_result();
            $duplicado = $stmt->num_rows > 0;
            $stmt->close();

            if ($duplicado) {
                $mensagem = '<div class="alert alert-error">Já existe outro jogador com esse nickname!</div>';
            } else {
                // `rank` com crase: palavra reservada no MySQL 8
                $stmt = $conexao->prepare("UPDATE jogadores SET nickname = ?, email = ?, idade = ?, `rank` = ?, observacao = ? WHERE id = ?");
                $stmt->bind_param("ssissi", $nickname, $email, $idade, $rank, $observacao, $id);
                $stmt->execute();
                $stmt->close();
                $mensagem = '<div class="alert alert-success">Jogador atualizado com sucesso!</div>';
            }
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $mensagem = '<div class="alert alert-error">Erro ao atualizar. Tente novamente.</div>';
        }
    }
    $jogador = buscarJogador($conexao, $id);
} elseif (isset($_GET["id"])) {
    $jogador = buscarJogador($conexao, (int)$_GET["id"]);
}

// Lista para o select (depois do UPDATE, para refletir mudanças)
$lista = $conexao->query("SELECT id, nickname, `rank` FROM jogadores ORDER BY nickname")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualização | Rede Lhama</title>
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
                <a href="atualizacao.php" class="active">Atualização</a>
                <a href="exclusao.php">Exclusão</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="section-title">Atualização de Jogador</h2>
        <p class="section-subtitle">Update — Edite os dados de um jogador existente.</p>

        <div class="form-card">
            <?= $mensagem ?>

            <div class="form-group">
                <label>Selecione o jogador</label>
                <select onchange="if(this.value) window.location='atualizacao.php?id='+this.value">
                    <option value="">-- Escolha um jogador --</option>
                    <?php foreach ($lista as $j): ?>
                        <option value="<?= (int)$j['id'] ?>" <?= ($jogador && (int)$jogador['id'] === (int)$j['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($j['nickname']) ?> (<?= htmlspecialchars($j['rank']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($jogador): ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= (int)$jogador['id'] ?>">

                <div class="form-group">
                    <label>Nickname</label>
                    <input type="text" name="nickname" value="<?= htmlspecialchars($jogador['nickname']) ?>" required>
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($jogador['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Idade</label>
                    <input type="number" name="idade" value="<?= (int)$jogador['idade'] ?>" required min="10" max="99">
                </div>
                <div class="form-group">
                    <label>Rank</label>
                    <select name="rank">
                        <?php foreach ($ranksValidos as $r): ?>
                            <option value="<?= $r ?>" <?= $jogador['rank'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Observação</label>
                    <textarea name="observacao" rows="3"><?= htmlspecialchars($jogador['observacao'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn">Salvar Alterações</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>© 2026 Rede Lhama — Todos os direitos reservados</p>
        <p style="margin-top: 6px;">Projeto acadêmico com operações CRUD</p>
    </footer>
</body>
</html>
