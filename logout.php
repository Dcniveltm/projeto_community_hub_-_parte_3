<?php
require_once __DIR__ . '/includes/auth.php';
iniciar_sessao();

// O logout só funciona por POST com token CSRF (um simples link não consegue terminar a sessão de outra pessoa)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_validar() && esta_autenticado()) {
    terminar_sessao();   // apaga as variáveis $_SESSION, o cookie e a sessão no servidor
    iniciar_sessao();    // nova sessão limpa, só para mostrar a mensagem
    flash('info', 'Sessão terminada. Até breve!');
}

redirecionar('index.php');
