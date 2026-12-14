<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
iniciar_sessao();

// Página reservada: sem sessão iniciada, volta ao login
exigir_login('conta.php');

try {
    $st = ligar_bd()->prepare(
        'SELECT nome, utilizador, email, telemovel, data_nascimento, criado_em, ultimo_login
         FROM utilizadores WHERE id = :id'
    );
    $st->execute([':id' => $_SESSION['utilizador_id']]);
    $u = $st->fetch();
} catch (PDOException | RuntimeException $ex) {
    error_log('[PixelPrime] Erro na página da conta: ' . $ex->getMessage());
    flash('erro', 'Não foi possível carregar a tua conta. '
        . ($ex instanceof PDOException ? descrever_erro_bd($ex) : $ex->getMessage()));
    redirecionar('index.php');
}

// A conta pode ter sido apagada enquanto a sessão estava ativa
if (!$u) {
    terminar_sessao();
    iniciar_sessao();
    flash('erro', 'A tua conta já não existe.');
    redirecionar('index.php');
}

function data_pt(?string $valor, string $formato = 'd/m/Y'): string
{
    return $valor ? (new DateTimeImmutable($valor))->format($formato) : '—';
}

$pagina = 'conta';
$titulo = 'A minha conta · Pixel Prime';
require __DIR__ . '/includes/cabecalho.php';
?>

  <main class="secao">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
          <div class="form-cartao">
            <p class="eyebrow">Área reservada</p>
            <h1 class="secao-titulo mb-1">Olá, <?= e(explode(' ', $u['nome'])[0]) ?>!</h1>
            <p class="text-muted-pp mb-4">Estes são os dados da tua conta na comunidade Pixel Prime.</p>

            <dl class="row conta-dados mb-4">
              <dt class="col-sm-4">Nome completo</dt>        <dd class="col-sm-8"><?= e($u['nome']) ?></dd>
              <dt class="col-sm-4">Nome de utilizador</dt>   <dd class="col-sm-8"><?= e($u['utilizador']) ?></dd>
              <dt class="col-sm-4">Email</dt>                <dd class="col-sm-8"><?= e($u['email']) ?></dd>
              <dt class="col-sm-4">Telemóvel</dt>            <dd class="col-sm-8"><?= e($u['telemovel']) ?></dd>
              <dt class="col-sm-4">Data de nascimento</dt>   <dd class="col-sm-8"><?= e(data_pt($u['data_nascimento'])) ?></dd>
              <dt class="col-sm-4">Membro desde</dt>         <dd class="col-sm-8"><?= e(data_pt($u['criado_em'])) ?></dd>
              <dt class="col-sm-4">Sessão iniciada em</dt>   <dd class="col-sm-8"><?= e(data_pt($u['ultimo_login'], 'd/m/Y H:i')) ?></dd>
            </dl>

            <div class="d-flex flex-wrap align-items-center gap-3">
              <a href="index.php#catalogo" class="btn btn-primary-pp">Ver catálogo</a>
              <form action="logout.php" method="post" class="d-inline">
                <?= csrf_campo() ?>
                <button type="submit" class="btn btn-outline-pp">Terminar sessão</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
