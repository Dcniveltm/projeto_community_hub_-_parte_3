<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
iniciar_sessao();

// Quem já tem sessão iniciada não vê o login
if (esta_autenticado()) {
    redirecionar('index.php');
}

// Hash de uma palavra-passe fictícia: faz a resposta demorar o mesmo tempo quando o email
// não existe, para não revelar quais os emails registados
const HASH_FICTICIO = '$2y$10$qqAzy8CO.PvjqfriK6HIOOECeZfMKYnk17OcVcTfUALyDPUm1f6Su';

$next  = destino_seguro($_POST['next'] ?? $_GET['next'] ?? null);
$erro  = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_validar()) {
        $erro = 'O pedido expirou ou é inválido. Atualiza a página e tenta novamente.';
    } elseif (($_SESSION['bloqueado_ate'] ?? 0) > time()) {
        $resta = $_SESSION['bloqueado_ate'] - time();
        $erro  = "Demasiadas tentativas falhadas. Aguarda {$resta} segundos antes de tentares de novo.";
    } elseif ($email === '' || $password === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Introduz um email válido e a palavra-passe.';
    } else {
        try {
            $pdo = ligar_bd();
            $st  = $pdo->prepare('SELECT id, nome, utilizador, email, password_hash FROM utilizadores WHERE email = :email LIMIT 1');
            $st->execute([':email' => $email]);
            $u = $st->fetch();

            // password_verify() compara a palavra-passe escrita com o hash guardado na base de dados
            $valido = password_verify($password, $u['password_hash'] ?? HASH_FICTICIO) && $u !== false;

            if ($valido) {
                // Atualiza o hash se o algoritmo por omissão entretanto mudou
                if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
                    $pdo->prepare('UPDATE utilizadores SET password_hash = :h WHERE id = :id')
                        ->execute([':h' => password_hash($password, PASSWORD_DEFAULT), ':id' => $u['id']]);
                }
                $pdo->prepare('UPDATE utilizadores SET ultimo_login = NOW() WHERE id = :id')->execute([':id' => $u['id']]);

                iniciar_login($u);
                flash('sucesso', 'Bem-vindo, ' . explode(' ', $u['nome'])[0] . '!');
                redirecionar($next);
            }

            // Credenciais erradas: mensagem genérica e contagem de tentativas
            $_SESSION['tentativas_login'] = ($_SESSION['tentativas_login'] ?? 0) + 1;
            if ($_SESSION['tentativas_login'] >= MAX_TENTATIVAS_LOGIN) {
                $_SESSION['bloqueado_ate']    = time() + BLOQUEIO_LOGIN_SEGUNDOS;
                $_SESSION['tentativas_login'] = 0;
            }
            $erro = 'Email ou palavra-passe incorretos.';
        } catch (PDOException | RuntimeException $ex) {
            if ($ex instanceof PDOException) {
                error_log('[PixelPrime] Erro no login: ' . $ex->getMessage());
            }
            $erro = 'Serviço temporariamente indisponível. '
                  . ($ex instanceof PDOException ? descrever_erro_bd($ex) : $ex->getMessage());
        }
    }
}

// Aviso quando o utilizador chega aqui por tentar usar o carrinho sem sessão
$avisos = [
    'carrinho' => 'Para usar o carrinho tens de iniciar sessão. Se ainda não tens conta, cria uma.',
    'sessao'   => 'A tua sessão terminou. Inicia sessão para continuar.',
];
$aviso = $avisos[$_GET['aviso'] ?? ''] ?? null;

$pagina = 'login';
$titulo = 'Iniciar sessão · Pixel Prime';
require __DIR__ . '/includes/cabecalho.php';
?>

  <main class="secao">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
          <div class="form-cartao">
            <p class="eyebrow">Bem-vindo de volta</p>
            <h1 class="secao-titulo mb-2">Iniciar sessão</h1>
            <p class="text-muted-pp mb-4">Entra com o teu email e palavra-passe para comprar jogos e gerir a tua conta.</p>

            <?php if ($aviso && !$erro): ?>
              <div class="alert alert-info" role="alert"><?= e($aviso) ?></div>
            <?php endif; ?>
            <?php if ($erro): ?>
              <div class="alert alert-danger" role="alert"><?= e($erro) ?></div>
            <?php endif; ?>

            <form id="formLoginPagina" action="login.php" method="post">
              <?= csrf_campo() ?>
              <input type="hidden" name="next" value="<?= e($next) ?>">
              <div class="mb-3">
                <label for="loginEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="loginEmail" name="email" placeholder="nome@exemplo.pt" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" title="Introduz um email válido (ex.: nome@exemplo.pt)" autocomplete="email" value="<?= e($email) ?>" required>
              </div>
              <div class="mb-4">
                <label for="loginPass" class="form-label">Palavra-passe</label>
                <div class="input-group">
                  <input type="password" class="form-control" id="loginPass" name="password" autocomplete="current-password" required>
                  <button type="button" class="btn btn-outline-pp btn-toggle-pass" data-alvo="loginPass" aria-pressed="false">Mostrar</button>
                </div>
              </div>
              <div class="d-flex flex-wrap align-items-center gap-3">
                <button type="submit" class="btn btn-primary-pp btn-lg">Entrar</button>
                <a href="registo.php" class="link-pp">Ainda não tens conta? Criar conta</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
