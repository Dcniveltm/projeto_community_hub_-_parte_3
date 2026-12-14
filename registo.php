<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validacao.php';
iniciar_sessao();

// Quem já tem sessão iniciada não precisa de se registar outra vez
if (esta_autenticado()) {
    flash('info', 'Já tens sessão iniciada.');
    redirecionar('index.php');
}

$erros   = [];
$valores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validar()) {
        $erros['geral'] = 'O pedido expirou ou é inválido. Atualiza a página e tenta novamente.';
    } else {
        [$erros, $d] = validar_registo($_POST);
        $valores = $d;   // para repor o que o utilizador escreveu (as palavras-passe nunca são repostas)

        if (!$erros) {
            try {
                $pdo = ligar_bd();

                // Impedir registos duplicados (email e nome de utilizador)
                $st = $pdo->prepare('SELECT email, utilizador FROM utilizadores WHERE email = :email OR utilizador = :utilizador');
                $st->execute([':email' => $d['email'], ':utilizador' => $d['utilizador']]);
                foreach ($st->fetchAll() as $linha) {
                    if ($linha['email'] === $d['email']) {
                        $erros['email'] = 'Já existe uma conta com este email.';
                    }
                    if (strcasecmp($linha['utilizador'], $d['utilizador']) === 0) {
                        $erros['utilizador'] = 'Este nome de utilizador já está em uso.';
                    }
                }

                if (!$erros) {
                    $ins = $pdo->prepare(
                        'INSERT INTO utilizadores (nome, utilizador, email, telemovel, data_nascimento, password_hash)
                         VALUES (:nome, :utilizador, :email, :telemovel, :nascimento, :hash)'
                    );
                    $ins->execute([
                        ':nome'       => $d['nome'],
                        ':utilizador' => $d['utilizador'],
                        ':email'      => $d['email'],
                        ':telemovel'  => $d['telemovel'],
                        ':nascimento' => $d['nascimento_iso'],
                        ':hash'       => password_hash($d['password'], PASSWORD_DEFAULT),
                    ]);
                    flash('sucesso', 'Conta criada com sucesso! Já podes iniciar sessão.');
                    redirecionar('login.php');
                }
            } catch (PDOException $ex) {
                if ($ex->getCode() === '23000') {   // violação de UNIQUE (dois registos em simultâneo)
                    $erros['geral'] = 'Já existe uma conta com esse email ou nome de utilizador.';
                } else {
                    error_log('[PixelPrime] Erro no registo: ' . $ex->getMessage());
                    $erros['geral'] = 'Ocorreu um erro ao criar a conta. ' . descrever_erro_bd($ex);
                }
            } catch (RuntimeException $ex) {
                $erros['geral'] = 'Serviço temporariamente indisponível. ' . $ex->getMessage();
            }
        }
    }
}

function valor(array $v, string $campo): string { return e((string) ($v[$campo] ?? '')); }
function invalido(array $e, string $campo): string { return isset($e[$campo]) ? ' is-invalid' : ''; }
function mensagem(array $e, string $campo, string $padrao): string { return e($e[$campo] ?? $padrao); }

$pagina  = 'registo';
$titulo  = 'Criar conta · Pixel Prime';
$scripts = ['js/registo.js'];
require __DIR__ . '/includes/cabecalho.php';
?>

  <main class="secao">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
          <div class="form-cartao">
            <p class="eyebrow">Junta-te à comunidade</p>
            <h1 class="secao-titulo mb-2">Criar conta</h1>
            <p class="text-muted-pp mb-4">Preenche os dados abaixo para te registares na Pixel Prime. Todos os campos são obrigatórios.</p>

            <?php if ($erros): ?>
              <div class="alert alert-danger" role="alert">
                <?= e($erros['geral'] ?? 'Não foi possível criar a conta. Corrige os campos assinalados.') ?>
              </div>
            <?php endif; ?>

            <form id="formRegisto" action="registo.php" method="post" novalidate>
              <?= csrf_campo() ?>
              <div class="row g-3">
                <div class="col-12">
                  <label for="nome" class="form-label">Nome completo</label>
                  <input type="text" class="form-control<?= invalido($erros, 'nome') ?>" id="nome" name="nome" minlength="3" maxlength="80" pattern=".{3,80}" autocomplete="name" value="<?= valor($valores, 'nome') ?>" required>
                  <div class="invalid-feedback"><?= mensagem($erros, 'nome', 'O nome completo deve ter entre 3 e 80 caracteres.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="utilizador" class="form-label">Nome de utilizador</label>
                  <input type="text" class="form-control<?= invalido($erros, 'utilizador') ?>" id="utilizador" name="utilizador" minlength="4" maxlength="20" pattern="[A-Za-z0-9_]{4,20}" autocomplete="username" value="<?= valor($valores, 'utilizador') ?>" required>
                  <div class="invalid-feedback"><?= mensagem($erros, 'utilizador', 'Entre 4 e 20 caracteres, só letras, números e underscore (_).') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control<?= invalido($erros, 'email') ?>" id="email" name="email" maxlength="150" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" autocomplete="email" value="<?= valor($valores, 'email') ?>" required>
                  <div class="invalid-feedback"><?= mensagem($erros, 'email', 'Introduz um email válido (ex.: nome@exemplo.pt).') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="telemovel" class="form-label">Telemóvel</label>
                  <input type="tel" class="form-control<?= invalido($erros, 'telemovel') ?>" id="telemovel" name="telemovel" pattern="(91|92|93|96)[0-9]{7}" maxlength="9" inputmode="numeric" autocomplete="tel-national" value="<?= valor($valores, 'telemovel') ?>" required>
                  <div class="invalid-feedback"><?= mensagem($erros, 'telemovel', '9 dígitos, a começar por 91, 92, 93 ou 96.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="nascimento" class="form-label">Data de nascimento</label>
                  <div class="input-group has-validation">
                    <input type="text" class="form-control<?= invalido($erros, 'nascimento') ?>" id="nascimento" name="nascimento" placeholder="dd/mm/aaaa" inputmode="numeric" maxlength="10" autocomplete="bday" value="<?= valor($valores, 'nascimento') ?>" required>
                    <button type="button" class="btn btn-outline-pp" id="btnCalendario" aria-label="Abrir calendário">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/></svg>
                    </button>
                    <input type="date" id="nascimentoCalendario" class="calendario-oculto" tabindex="-1" aria-hidden="true">
                    <div class="invalid-feedback" id="erroNascimento"><?= mensagem($erros, 'nascimento', 'Indica a tua data de nascimento (dd/mm/aaaa).') ?></div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label for="password" class="form-label">Palavra-passe</label>
                  <div class="input-group has-validation">
                    <input type="password" class="form-control<?= invalido($erros, 'password') ?>" id="password" name="password" minlength="12" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{12,}" autocomplete="new-password" required>
                    <button type="button" class="btn btn-outline-pp btn-toggle-pass" data-alvo="password" aria-pressed="false">Mostrar</button>
                    <div class="invalid-feedback"><?= mensagem($erros, 'password', 'Mínimo de 12 caracteres, com maiúscula, minúscula, número e carácter especial.') ?></div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label for="confirmar" class="form-label">Confirmar palavra-passe</label>
                  <div class="input-group has-validation">
                    <input type="password" class="form-control<?= invalido($erros, 'confirmar') ?>" id="confirmar" name="confirmar" autocomplete="new-password" required>
                    <button type="button" class="btn btn-outline-pp btn-toggle-pass" data-alvo="confirmar" aria-pressed="false">Mostrar</button>
                    <div class="invalid-feedback" id="erroConfirmar"><?= mensagem($erros, 'confirmar', 'Confirma a palavra-passe.') ?></div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input<?= invalido($erros, 'termos') ?>" type="checkbox" id="termos" name="termos" value="1"<?= !empty($valores['termos']) ? ' checked' : '' ?> required>
                    <label class="form-check-label" for="termos">Li e aceito os termos e condições</label>
                    <div class="invalid-feedback"><?= mensagem($erros, 'termos', 'Tens de aceitar os termos e condições para continuares.') ?></div>
                  </div>
                </div>

                <div class="col-12 d-flex flex-wrap align-items-center gap-3 mt-4">
                  <button type="submit" class="btn btn-primary-pp btn-lg">Criar conta</button>
                  <a href="login.php" class="link-pp">Já tens conta? Inicia sessão</a>
                  <a href="index.php" class="link-pp">Voltar à página inicial</a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
