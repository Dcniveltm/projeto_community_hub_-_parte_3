<?php
$pagina = 'index';
$titulo = 'Pixel Prime';
require __DIR__ . '/includes/cabecalho.php';
?>

  <!-- Cabeçalho: título e frase de apresentação -->
  <header class="hero" id="inicio">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6 order-2 order-lg-1">
          <p class="eyebrow">Jogos digitais · Chaves de ativação</p>
          <h1 class="hero-titulo">O próximo nível começa aqui.</h1>
          <p class="hero-texto">A comunidade de jogadores onde partilhas a tua paixão pelos videojogos, descobres novos títulos e aproveitas os melhores preços.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#catalogo" class="btn btn-primary-pp btn-lg">Explorar catálogo</a>
            <a href="#ofertas" class="btn btn-outline-pp btn-lg">Ver ofertas</a>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 text-center">
          <img src="https://media.base44.com/images/public/6adf3355e84c2fba70ab3949/a37c2311b_generated_a4111132.png/v1/fill/w_800,h_540,al_c,q_90,usm_0.66_1.00_0.01,enc_auto,quality_auto/a37c2311b_generated_a4111132.png" alt="Guerreiro em cidade neon" class="hero-img img-fluid" onerror="this.onerror=null;this.src='imagens/imagem1.png';">
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- Conteúdo principal: apresentação da comunidade e dos seus objetivos -->
    <section class="secao" id="comunidade">
      <div class="container">
        <div class="row g-5 align-items-start">
          <div class="col-lg-6">
            <p class="eyebrow">Sobre nós</p>
            <h2 class="secao-titulo">Uma comunidade feita por jogadores, para jogadores</h2>
            <p class="text-muted-pp">A Pixel Prime é uma comunidade de pessoas que partilham a mesma paixão: os videojogos. Aqui encontras um espaço para descobrir novos títulos, trocar experiências e aproveitar as melhores ofertas em jogos digitais e chaves de ativação.</p>
            <p class="text-muted-pp">Seja em PC ou consola, no RPG, no FPS ou na estratégia, o nosso objetivo é aproximar jogadores e tornar cada nova aventura mais acessível.</p>
            <div class="row g-3 mt-2">
              <div class="col-sm-6">
                <div class="card card-pp h-100"><div class="card-body">
                  <h3 class="card-title">Jogadores</h3>
                  <p class="card-text">Conhece quem joga o mesmo que tu e partilha as tuas descobertas.</p>
                </div></div>
              </div>
              <div class="col-sm-6">
                <div class="card card-pp h-100"><div class="card-body">
                  <h3 class="card-title">Eventos</h3>
                  <p class="card-text">Atividades e momentos para jogar em conjunto e celebrar os grandes lançamentos.</p>
                </div></div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <h3 class="h5 mb-3">Os nossos objetivos</h3>
            <div class="accordion accordion-pp" id="objetivos">
              <div class="accordion-item">
                <h4 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#obj1" aria-expanded="true" aria-controls="obj1">Reunir jogadores</button></h4>
                <div id="obj1" class="accordion-collapse collapse show" data-bs-parent="#objetivos"><div class="accordion-body">Criar um espaço onde jogadores de todos os géneros e plataformas se sentem em casa.</div></div>
              </div>
              <div class="accordion-item">
                <h4 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#obj2" aria-expanded="false" aria-controls="obj2">Partilhar conteúdos</button></h4>
                <div id="obj2" class="accordion-collapse collapse" data-bs-parent="#objetivos"><div class="accordion-body">Dar a conhecer novos jogos, recomendações e novidades do mundo dos videojogos.</div></div>
              </div>
              <div class="accordion-item">
                <h4 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#obj3" aria-expanded="false" aria-controls="obj3">Divulgar atividades e eventos</button></h4>
                <div id="obj3" class="accordion-collapse collapse" data-bs-parent="#objetivos"><div class="accordion-body">Promover encontros e iniciativas que juntem a comunidade dentro e fora do ecrã.</div></div>
              </div>
              <div class="accordion-item">
                <h4 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#obj4" aria-expanded="false" aria-controls="obj4">Facilitar o acesso aos jogos</button></h4>
                <div id="obj4" class="accordion-collapse collapse" data-bs-parent="#objetivos"><div class="accordion-body">Oferecer uma loja com chaves de ativação verificadas, entrega imediata e preços competitivos.</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Destaques -->
    <section class="secao secao-alt" id="destaques">
      <div class="container">
        <h2 class="secao-titulo">Porquê a Pixel Prime</h2>
        <div class="row g-4">
          <div class="col-sm-6 col-lg-3"><div class="card card-pp h-100"><div class="card-body"><h3 class="card-title">Entrega imediata</h3><p class="card-text">Recebe a tua chave de ativação por email logo após o pagamento.</p></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card card-pp h-100"><div class="card-body"><h3 class="card-title">Compra segura</h3><p class="card-text">Chaves verificadas e pagamento protegido, sem surpresas.</p></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card card-pp h-100"><div class="card-body"><h3 class="card-title">Preços imbatíveis</h3><p class="card-text">Descontos todas as semanas nos maiores lançamentos.</p></div></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card card-pp h-100"><div class="card-body"><h3 class="card-title">Apoio ao cliente</h3><p class="card-text">Equipa pronta para ajudar na ativação em Steam, Epic e Xbox.</p></div></div></div>
        </div>
      </div>
    </section>

    <!-- Catálogo -->
    <section class="secao" id="catalogo">
      <div class="container">
        <h2 class="secao-titulo">Catálogo</h2>
        <div class="pesquisa mb-3" role="search">
          <label for="pesquisaJogos" class="visually-hidden">Pesquisar jogos</label>
          <div class="input-group">
            <span class="input-group-text" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/></svg></span>
            <input type="search" id="pesquisaJogos" class="form-control" placeholder="Pesquisar jogos por nome, categoria ou plataforma…" autocomplete="off">
            <button type="button" class="btn btn-outline-pp d-none" id="limparPesquisa">Limpar</button>
          </div>
          <p class="small text-muted-pp mt-2 mb-0" id="resultadosPesquisa" aria-live="polite"></p>
        </div>
        <div class="filtros d-flex flex-wrap gap-2 mb-4">
          <button type="button" class="btn btn-filtro active" data-filtro="Todos">Todos</button>
          <button type="button" class="btn btn-filtro" data-filtro="RPG">RPG</button>
          <button type="button" class="btn btn-filtro" data-filtro="Ação">Ação</button>
          <button type="button" class="btn btn-filtro" data-filtro="FPS">FPS</button>
          <button type="button" class="btn btn-filtro" data-filtro="Corrida">Corrida</button>
          <button type="button" class="btn btn-filtro" data-filtro="Sci-Fi">Sci-Fi</button>
          <button type="button" class="btn btn-filtro" data-filtro="Terror">Terror</button>
          <button type="button" class="btn btn-filtro" data-filtro="Estratégia">Estratégia</button>
          <button type="button" class="btn btn-filtro" data-filtro="Desporto">Desporto</button>
          <button type="button" class="btn btn-filtro" data-filtro="Aventura">Aventura</button>
        </div>
        <div class="row g-4" id="listaJogos">
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/library_600x900.jpg" class="card-img-top" alt="Cyberpunk 2077" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1091500/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1091500/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Cyberpunk 2077" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">Cyberpunk 2077</h3>
              <p class="jogo-preco"><span class="preco-atual">29,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1245620/library_600x900.jpg" class="card-img-top" alt="ELDEN RING" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1245620/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1245620/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1245620/header.jpg">
              <span class="badge-desconto">-33%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="ELDEN RING" data-preco="39,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1245620/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">ELDEN RING</h3>
              <p class="jogo-preco"><span class="preco-atual">39,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1086940/library_600x900.jpg" class="card-img-top" alt="Baldur&#39;s Gate 3" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1086940/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1086940/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1086940/header.jpg">
              <span class="badge-desconto">-20%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Baldur&#39;s Gate 3" data-preco="47,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1086940/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">Baldur&#39;s Gate 3</h3>
              <p class="jogo-preco"><span class="preco-atual">47,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Ação">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1174180/library_600x900.jpg" class="card-img-top" alt="Red Dead Redemption 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1174180/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1174180/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1174180/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Red Dead Redemption 2" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1174180/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Ação · Epic Games</p>
              <h3 class="jogo-titulo">Red Dead Redemption 2</h3>
              <p class="jogo-preco"><span class="preco-atual">29,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Ação">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1593500/library_600x900.jpg" class="card-img-top" alt="God of War" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1593500/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1593500/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1593500/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="God of War" data-preco="24,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1593500/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Ação · Steam</p>
              <h3 class="jogo-titulo">God of War</h3>
              <p class="jogo-preco"><span class="preco-atual">24,99 €</span> <span class="preco-antigo">49,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Ação">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/2358720/library_600x900.jpg" class="card-img-top" alt="Black Myth: Wukong" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2358720/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/2358720/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2358720/header.jpg">
              <span class="badge-desconto">-25%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Black Myth: Wukong" data-preco="44,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/2358720/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Ação · Steam</p>
              <h3 class="jogo-titulo">Black Myth: Wukong</h3>
              <p class="jogo-preco"><span class="preco-atual">44,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Ação">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/3240220/library_600x900.jpg" class="card-img-top" alt="Grand Theft Auto V Enhanced" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/3240220/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/3240220/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/3240220/header.jpg">
              <span class="badge-desconto">-34%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Grand Theft Auto V Enhanced" data-preco="19,79" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/3240220/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Ação · Epic Games</p>
              <h3 class="jogo-titulo">Grand Theft Auto V Enhanced</h3>
              <p class="jogo-preco"><span class="preco-atual">19,79 €</span> <span class="preco-antigo">29,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="FPS">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/553850/library_600x900.jpg" class="card-img-top" alt="HELLDIVERS 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/553850/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/553850/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/553850/header.jpg">
              <span class="badge-desconto">-30%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="HELLDIVERS 2" data-preco="27,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/553850/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">FPS · Steam</p>
              <h3 class="jogo-titulo">HELLDIVERS 2</h3>
              <p class="jogo-preco"><span class="preco-atual">27,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/2050650/library_600x900.jpg" class="card-img-top" alt="Resident Evil 4" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2050650/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/2050650/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2050650/header.jpg">
              <span class="badge-desconto">-40%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Resident Evil 4" data-preco="23,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/2050650/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Resident Evil 4</h3>
              <p class="jogo-preco"><span class="preco-atual">23,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Corrida">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1551360/library_600x900.jpg" class="card-img-top" alt="Forza Horizon 5" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1551360/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1551360/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1551360/header.jpg">
              <span class="badge-desconto">-42%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Forza Horizon 5" data-preco="34,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1551360/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Corrida · Xbox</p>
              <h3 class="jogo-titulo">Forza Horizon 5</h3>
              <p class="jogo-preco"><span class="preco-atual">34,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Desporto">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="imagens/capas/fc27.jpg" class="card-img-top" alt="EA SPORTS FC 27" loading="lazy">
              <span class="badge-desconto">-29%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="EA SPORTS FC 27" data-preco="49,99" data-img="imagens/capas/fc27.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Desporto · Steam</p>
              <h3 class="jogo-titulo">EA SPORTS FC 27</h3>
              <p class="jogo-preco"><span class="preco-atual">49,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Sci-Fi">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/275850/library_600x900.jpg" class="card-img-top" alt="No Man&#39;s Sky" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/275850/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/275850/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/275850/header.jpg">
              <span class="badge-desconto">-53%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="No Man&#39;s Sky" data-preco="27,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/275850/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Sci-Fi · Steam</p>
              <h3 class="jogo-titulo">No Man&#39;s Sky</h3>
              <p class="jogo-preco"><span class="preco-atual">27,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Estratégia">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/289070/library_600x900.jpg" class="card-img-top" alt="Civilization VI" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/289070/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/289070/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/289070/header.jpg">
              <span class="badge-desconto">-60%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Civilization VI" data-preco="11,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/289070/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Estratégia · Steam</p>
              <h3 class="jogo-titulo">Civilization VI</h3>
              <p class="jogo-preco"><span class="preco-atual">11,99 €</span> <span class="preco-antigo">29,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/292030/library_600x900.jpg" class="card-img-top" alt="The Witcher 3: Wild Hunt" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/292030/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/292030/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/292030/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="The Witcher 3: Wild Hunt" data-preco="9,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/292030/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">The Witcher 3: Wild Hunt</h3>
              <p class="jogo-preco"><span class="preco-atual">9,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/489830/library_600x900.jpg" class="card-img-top" alt="The Elder Scrolls V: Skyrim SE" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/489830/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/489830/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/489830/header.jpg">
              <span class="badge-desconto">-63%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="The Elder Scrolls V: Skyrim SE" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/489830/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">The Elder Scrolls V: Skyrim SE</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="RPG">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/990080/library_600x900.jpg" class="card-img-top" alt="Hogwarts Legacy" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/990080/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/990080/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/990080/header.jpg">
              <span class="badge-desconto">-58%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Hogwarts Legacy" data-preco="24,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/990080/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">RPG · Steam</p>
              <h3 class="jogo-titulo">Hogwarts Legacy</h3>
              <p class="jogo-preco"><span class="preco-atual">24,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Ação">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/814380/library_600x900.jpg" class="card-img-top" alt="Sekiro: Shadows Die Twice" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/814380/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/814380/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/814380/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Sekiro: Shadows Die Twice" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/814380/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Ação · Steam</p>
              <h3 class="jogo-titulo">Sekiro: Shadows Die Twice</h3>
              <p class="jogo-preco"><span class="preco-atual">29,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="FPS">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/782330/library_600x900.jpg" class="card-img-top" alt="DOOM Eternal" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/782330/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/782330/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/782330/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="DOOM Eternal" data-preco="9,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/782330/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">FPS · Steam</p>
              <h3 class="jogo-titulo">DOOM Eternal</h3>
              <p class="jogo-preco"><span class="preco-atual">9,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="FPS">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/550/library_600x900.jpg" class="card-img-top" alt="Left 4 Dead 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/550/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/550/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/550/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Left 4 Dead 2" data-preco="2,49" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/550/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">FPS · Steam</p>
              <h3 class="jogo-titulo">Left 4 Dead 2</h3>
              <p class="jogo-preco"><span class="preco-atual">2,49 €</span> <span class="preco-antigo">9,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1196590/library_600x900.jpg" class="card-img-top" alt="Resident Evil Village" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1196590/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1196590/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1196590/header.jpg">
              <span class="badge-desconto">-63%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Resident Evil Village" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1196590/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Resident Evil Village</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/381210/library_600x900.jpg" class="card-img-top" alt="Dead by Daylight" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/381210/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/381210/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/381210/header.jpg">
              <span class="badge-desconto">-60%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Dead by Daylight" data-preco="7,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/381210/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Dead by Daylight</h3>
              <p class="jogo-preco"><span class="preco-atual">7,99 €</span> <span class="preco-antigo">19,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Sci-Fi">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1716740/library_600x900.jpg" class="card-img-top" alt="Starfield" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1716740/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1716740/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1716740/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Starfield" data-preco="34,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1716740/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Sci-Fi · Xbox</p>
              <h3 class="jogo-titulo">Starfield</h3>
              <p class="jogo-preco"><span class="preco-atual">34,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Aventura">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1426210/library_600x900.jpg" class="card-img-top" alt="It Takes Two" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1426210/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1426210/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1426210/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="It Takes Two" data-preco="9,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1426210/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Aventura · Steam</p>
              <h3 class="jogo-titulo">It Takes Two</h3>
              <p class="jogo-preco"><span class="preco-atual">9,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Corrida">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1846380/library_600x900.jpg" class="card-img-top" alt="Need for Speed Unbound" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1846380/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1846380/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1846380/header.jpg">
              <span class="badge-desconto">-71%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Need for Speed Unbound" data-preco="19,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1846380/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Corrida · Steam</p>
              <h3 class="jogo-titulo">Need for Speed Unbound</h3>
              <p class="jogo-preco"><span class="preco-atual">19,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Corrida">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/2488620/library_600x900.jpg" class="card-img-top" alt="F1 24" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2488620/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/2488620/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/2488620/header.jpg">
              <span class="badge-desconto">-64%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="F1 24" data-preco="24,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/2488620/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Corrida · Steam</p>
              <h3 class="jogo-titulo">F1 24</h3>
              <p class="jogo-preco"><span class="preco-atual">24,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Corrida">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/227300/library_600x900.jpg" class="card-img-top" alt="Euro Truck Simulator 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/227300/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/227300/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/227300/header.jpg">
              <span class="badge-desconto">-65%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Euro Truck Simulator 2" data-preco="6,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/227300/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Corrida · Steam</p>
              <h3 class="jogo-titulo">Euro Truck Simulator 2</h3>
              <p class="jogo-preco"><span class="preco-atual">6,99 €</span> <span class="preco-antigo">19,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Desporto">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="imagens/capas/fc26.jpg" class="card-img-top" alt="EA SPORTS FC 26" loading="lazy">
              <span class="badge-desconto">-60%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="EA SPORTS FC 26" data-preco="27,99" data-img="imagens/capas/fc26.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Desporto · Steam</p>
              <h3 class="jogo-titulo">EA SPORTS FC 26</h3>
              <p class="jogo-preco"><span class="preco-atual">27,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Desporto">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="imagens/capas/fm27.jpg" class="card-img-top" alt="Football Manager 27" loading="lazy">
              <span class="badge-desconto">-18%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Football Manager 27" data-preco="44,99" data-img="imagens/capas/fm27.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Desporto · Steam</p>
              <h3 class="jogo-titulo">Football Manager 27</h3>
              <p class="jogo-preco"><span class="preco-atual">44,99 €</span> <span class="preco-antigo">54,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Desporto">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="imagens/capas/nba2k27.jpg" class="card-img-top" alt="NBA 2K27" loading="lazy">
              <span class="badge-desconto">-43%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="NBA 2K27" data-preco="39,99" data-img="imagens/capas/nba2k27.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Desporto · Steam</p>
              <h3 class="jogo-titulo">NBA 2K27</h3>
              <p class="jogo-preco"><span class="preco-atual">39,99 €</span> <span class="preco-antigo">69,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Estratégia">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/813780/library_600x900.jpg" class="card-img-top" alt="Age of Empires II: Definitive Edition" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/813780/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/813780/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/813780/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Age of Empires II: Definitive Edition" data-preco="9,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/813780/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Estratégia · Steam</p>
              <h3 class="jogo-titulo">Age of Empires II: Definitive Edition</h3>
              <p class="jogo-preco"><span class="preco-atual">9,99 €</span> <span class="preco-antigo">19,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Estratégia">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/268500/library_600x900.jpg" class="card-img-top" alt="XCOM 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/268500/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/268500/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/268500/header.jpg">
              <span class="badge-desconto">-80%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="XCOM 2" data-preco="9,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/268500/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Estratégia · Steam</p>
              <h3 class="jogo-titulo">XCOM 2</h3>
              <p class="jogo-preco"><span class="preco-atual">9,99 €</span> <span class="preco-antigo">49,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Estratégia">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1158310/library_600x900.jpg" class="card-img-top" alt="Crusader Kings III" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1158310/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1158310/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1158310/header.jpg">
              <span class="badge-desconto">-70%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Crusader Kings III" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1158310/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Estratégia · Steam</p>
              <h3 class="jogo-titulo">Crusader Kings III</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">49,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Aventura">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1817070/library_600x900.jpg" class="card-img-top" alt="Marvel&#39;s Spider-Man Remastered" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1817070/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1817070/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1817070/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Marvel&#39;s Spider-Man Remastered" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1817070/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Aventura · Steam</p>
              <h3 class="jogo-titulo">Marvel&#39;s Spider-Man Remastered</h3>
              <p class="jogo-preco"><span class="preco-atual">29,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Aventura">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1659420/library_600x900.jpg" class="card-img-top" alt="Uncharted: Legacy of Thieves Collection" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1659420/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1659420/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1659420/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Uncharted: Legacy of Thieves Collection" data-preco="24,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1659420/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Aventura · Steam</p>
              <h3 class="jogo-titulo">Uncharted: Legacy of Thieves Collection</h3>
              <p class="jogo-preco"><span class="preco-atual">24,99 €</span> <span class="preco-antigo">49,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Aventura">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1151640/library_600x900.jpg" class="card-img-top" alt="Horizon Zero Dawn" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1151640/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1151640/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1151640/header.jpg">
              <span class="badge-desconto">-70%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Horizon Zero Dawn" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1151640/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Aventura · Steam</p>
              <h3 class="jogo-titulo">Horizon Zero Dawn</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">49,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Aventura">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/105600/library_600x900.jpg" class="card-img-top" alt="Terraria" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/105600/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/105600/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/105600/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Terraria" data-preco="4,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/105600/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Aventura · Steam</p>
              <h3 class="jogo-titulo">Terraria</h3>
              <p class="jogo-preco"><span class="preco-atual">4,99 €</span> <span class="preco-antigo">9,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Sci-Fi">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1328670/library_600x900.jpg" class="card-img-top" alt="Mass Effect Legendary Edition" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1328670/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1328670/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1328670/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Mass Effect Legendary Edition" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1328670/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Sci-Fi · Steam</p>
              <h3 class="jogo-titulo">Mass Effect Legendary Edition</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Sci-Fi">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/620/library_600x900.jpg" class="card-img-top" alt="Portal 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/620/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/620/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/620/header.jpg">
              <span class="badge-desconto">-80%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Portal 2" data-preco="1,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/620/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Sci-Fi · Steam</p>
              <h3 class="jogo-titulo">Portal 2</h3>
              <p class="jogo-preco"><span class="preco-atual">1,99 €</span> <span class="preco-antigo">9,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Sci-Fi">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/976730/library_600x900.jpg" class="card-img-top" alt="Halo: The Master Chief Collection" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/976730/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/976730/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/976730/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Halo: The Master Chief Collection" data-preco="19,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/976730/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Sci-Fi · Steam</p>
              <h3 class="jogo-titulo">Halo: The Master Chief Collection</h3>
              <p class="jogo-preco"><span class="preco-atual">19,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="FPS">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1237970/library_600x900.jpg" class="card-img-top" alt="Titanfall 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1237970/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1237970/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1237970/header.jpg">
              <span class="badge-desconto">-83%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Titanfall 2" data-preco="4,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1237970/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">FPS · Steam</p>
              <h3 class="jogo-titulo">Titanfall 2</h3>
              <p class="jogo-preco"><span class="preco-atual">4,99 €</span> <span class="preco-antigo">29,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="FPS">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/49520/library_600x900.jpg" class="card-img-top" alt="Borderlands 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/49520/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/49520/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/49520/header.jpg">
              <span class="badge-desconto">-75%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Borderlands 2" data-preco="4,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/49520/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">FPS · Steam</p>
              <h3 class="jogo-titulo">Borderlands 2</h3>
              <p class="jogo-preco"><span class="preco-atual">4,99 €</span> <span class="preco-antigo">19,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/883710/library_600x900.jpg" class="card-img-top" alt="Resident Evil 2" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/883710/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/883710/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/883710/header.jpg">
              <span class="badge-desconto">-63%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Resident Evil 2" data-preco="14,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/883710/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Resident Evil 2</h3>
              <p class="jogo-preco"><span class="preco-atual">14,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1693980/library_600x900.jpg" class="card-img-top" alt="Dead Space" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1693980/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/1693980/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/1693980/header.jpg">
              <span class="badge-desconto">-50%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Dead Space" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1693980/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Dead Space</h3>
              <p class="jogo-preco"><span class="preco-atual">29,99 €</span> <span class="preco-antigo">59,99 €</span></p>
            </div>
          </article>
        </div>
        <div class="col-6 col-md-4 col-lg-3 jogo" data-categoria="Terror">
          <article class="card card-jogo h-100">
            <div class="capa">
              <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/214490/library_600x900.jpg" class="card-img-top" alt="Alien: Isolation" loading="lazy" data-fallback="https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/214490/library_600x900.jpg|https://cdn.cloudflare.steamstatic.com/steam/apps/214490/header.jpg|https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/214490/header.jpg">
              <span class="badge-desconto">-80%</span>
              <button type="button" class="btn btn-carrinho" data-jogo="Alien: Isolation" data-preco="7,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/214490/library_600x900.jpg">Adicionar ao carrinho</button>
            </div>
            <div class="card-body">
              <p class="jogo-meta">Terror · Steam</p>
              <h3 class="jogo-titulo">Alien: Isolation</h3>
              <p class="jogo-preco"><span class="preco-atual">7,99 €</span> <span class="preco-antigo">39,99 €</span></p>
            </div>
          </article>
        </div>
        </div>
        <p id="semResultados" class="text-center text-muted-pp py-5 d-none">Nenhum jogo encontrado. Tenta outro nome, categoria ou plataforma.</p>
      </div>
    </section>

    <!-- Ofertas -->
    <section class="secao secao-ofertas" id="ofertas">
      <div class="container">
        <p class="eyebrow">Tempo limitado</p>
        <h2 class="secao-titulo">Ofertas da semana</h2>
        <div class="row g-4">
        <div class="col-12 col-md-4">
          <div class="oferta d-flex align-items-center gap-3">
            <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/289070/library_600x900.jpg" alt="Civilization VI" loading="lazy">
            <div class="flex-grow-1">
              <h3 class="oferta-titulo">Civilization VI</h3>
              <p class="mb-2"><span class="preco-atual">11,99 €</span> <span class="badge-desconto static">-60%</span></p>
              <button type="button" class="btn btn-primary-pp btn-sm" data-jogo="Civilization VI" data-preco="11,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/289070/library_600x900.jpg">Comprar</button>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="oferta d-flex align-items-center gap-3">
            <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/275850/library_600x900.jpg" alt="No Man&#39;s Sky" loading="lazy">
            <div class="flex-grow-1">
              <h3 class="oferta-titulo">No Man&#39;s Sky</h3>
              <p class="mb-2"><span class="preco-atual">27,99 €</span> <span class="badge-desconto static">-53%</span></p>
              <button type="button" class="btn btn-primary-pp btn-sm" data-jogo="No Man&#39;s Sky" data-preco="27,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/275850/library_600x900.jpg">Comprar</button>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="oferta d-flex align-items-center gap-3">
            <img src="https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/library_600x900.jpg" alt="Cyberpunk 2077" loading="lazy">
            <div class="flex-grow-1">
              <h3 class="oferta-titulo">Cyberpunk 2077</h3>
              <p class="mb-2"><span class="preco-atual">29,99 €</span> <span class="badge-desconto static">-50%</span></p>
              <button type="button" class="btn btn-primary-pp btn-sm" data-jogo="Cyberpunk 2077" data-preco="29,99" data-img="https://cdn.cloudflare.steamstatic.com/steam/apps/1091500/library_600x900.jpg">Comprar</button>
            </div>
          </div>
        </div>
        </div>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/rodape.php'; ?>
