<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bitcount+Prop+Single+Ink:wght@100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Mozilla+Text:wght@200..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Portfolio</title>
</head>

<body>
    <header>

    <nav class="navbar">
        <ul>

            <li><a href="#inicio">Inicio</a>
            </li>

            <li>
                <a href="#sobre">sobre</a>
            </li>

            <li>
                <a href="#Aulas">Aulas</a>
            </li>
            <li>
                <a href="Projecto/index.php"> projecto final</a>
            </li>



        </ul>
    </nav>
</header>
    <div id="inicio" class="container">

        <div>
            <img class="Foto" src="img/WhatsApp Image 2025-11-23 at 10.47.00_19cc1a40.jpg" alt="Foto de Estudante">
            <h1>Robson Arone Uaila <br>Turma : 2L4LDS1T <br>Codigo de estudante : 202400751 <br> docente: Ednilson Dava
            </h1>
            <p>Estudante de Programação Web na Turma 2L4LDS1T</p>
        </div>
    </div>

    <section id="sobre" class="section">
        <h2 class="sobre-titulo">Sobre mim</h2>

        <div class="sobre-conteudo">
            <p>Olá! Meu nome é Robson Arone Uaila, tenho 20 anos e sou estudante de Programação Web na Turma 2L4LDS1T.
                Estou entusiasmado em aprender mais sobre desenvolvimento web e aprimorar minhas habilidades nessa área
                dinâmica e em constante evolução.</p>
            <p>Estou ansioso para compartilhar meu progresso e projetos com você ao longo do da cadeira. Obrigado por
                visitar meu
                portfólio!</p>

        </div>
    </section>

    <section id="Aulas" class="section-aulas">

        <h2 class="Aulas"> Aulas Assistidas </h2>

      <!-- Conteúdo das aulas -->

        <div id="Aulas" class="aulas-list">
            <div class="aula-item">
                <button class="collapse-btn" data-target="aula1" aria-expanded="false">Mostrar Aula 1</button>
                <div id="aula1" class="collapse-content collapsed">
                    <p>Resumo da Aula 1: Introdução a HTML e estrutura básica de páginas.</p>
                    <ul class="objectives">
                        <li><strong>Objectivos:</strong></li>
                        <li>Compreender a estrutura de um documento HTML (html, head, body).</li>
                        <li>Conhecer as tags básicas: cabeçalhos, parágrafos, imagens e links.</li>
                        <li>Criar uma página HTML simples.</li>
                    </ul>
                    <a href="aulas/aula2/index.html">ver aula</a>
                </div>
            </div>

            <div class="aula-item">
                <button class="collapse-btn" data-target="aula2" aria-expanded="false">Mostrar Aula 2</button>
                <div id="aula2" class="collapse-content collapsed">
                    <p>Resumo da Aula 2: criação de listas ordenadas e não ordenadas.</p>
                    <ul class="objectives">
                        <li><strong>Objectivos:</strong></li>
                        <li>Aprender a criar listas ordenadas (`ol`) e não ordenadas (`ul`).</li>
                        <li>Entender quando usar listas para organizar conteúdo.</li>
                        <li>Praticar a marcação de itens (`li`) em diferentes contextos.</li>
                    </ul>
                    <a href="aulas/aula3/index.html">ver Aula</a>
                </div>
            </div>

            <div class="aula-item">
                <button class="collapse-btn" data-target="aula3" aria-expanded="false">Mostrar Aula 3</button>
                <div id="aula3" class="collapse-content collapsed">
                    <p>Resumo da Aula 3: Formatação de textos (tags para formatar textos).</p>
                    <ul class="objectives">
                        <li><strong>Objectivos:</strong></li>
                        <li>Conhecer tags de formatação: `strong`, `em`, `small`, `mark`, etc.</li>
                        <li>Aplicar cabeçalhos (`h1`-`h6`) e parágrafos corretamente.</li>
                        <li>Organizar o conteúdo textual para melhor legibilidade.</li>
                    </ul>
                    <a href="aulas/aula4/index.html"> ver Aula</a>
                </div>

                <div class="aula-item">
                    <button class="collapse-btn" data-target="aula4" aria-expanded="false">Mostrar Aula 4</button>
                    <div id="aula4" class="collapse-content collapsed">
                        <p>Resumo da Aula 4: Links, imagens e vídeos.</p>
                        <ul class="objectives">
                            <li><strong>Objectivos:</strong></li>
                            <li>Inserir imagens com o atributo `src` e `alt` corretamente.</li>
                            <li>Criar links com `a href` e entender atributos como `target`.</li>
                            <li>Embedar ou referenciar vídeos em páginas HTML.</li>
                        </ul>
                        <a href="aulas/aula5/links.html"> ver aula</a>
                    </div>
                    <div class="aula-item">
                        <button class="collapse-btn" data-target="aula5" aria-expanded="false">Mostrar Aula 5</button>
                        <div id="aula5" class="collapse-content collapsed">
                            <p>Resumo da Aula 5: criação prática de um site de receitas.</p>
                            <ul class="objectives">
                                <li><strong>Objectivos:</strong></li>
                                <li>Aplicar conhecimentos de HTML para estruturar um site simples.</li>
                                <li>Usar imagens, listas e seções para apresentar receitas.</li>
                                <li>Praticar organização de conteúdos reais em projeto pequeno.</li>

                                <a href="aulas/aula6/Receitas.html">ver Aula</a>
                            </ul>


                        </div>
                        <div class="aula-item">
                            <button class="collapse-btn" data-target="aula6" aria-expanded="false">Mostrar Aula
                                6</button>
                            <div id="aula6" class="collapse-content collapsed">
                                <p>Resumo da Aula 6: Tabelas em HTML.</p>
                                <ul class="objectives">
                                    <li><strong>Objectivos:</strong></li>
                                    <li>Construir tabelas com `table`, `tr`, `td` e `th`.</li>
                                    <li>Entender uso de `rowspan` e `colspan` quando necessário.</li>
                                    <li>Usar tabelas apenas para dados tabulares (semântica).</li>
                                </ul>

                                <a href="aulas/aula7/Index.html">ver Aula</a>
                            </div>

                            <div class="aula-item">
                                <button class="collapse-btn" data-target="aula7" aria-expanded="false">Mostrar Aula
                                    7</button>
                                <div id="aula7" class="collapse-content collapsed">
                                    <p>Resumo da Aula 7: Formulários em HTML.</p>
                                    <ul class="objectives">
                                        <li><strong>Objectivos:</strong></li>
                                        <li>Criar formulários com `form`, `input`, `label`, `textarea` e `button`.</li>
                                    <li>Conhecer tipos de `input` (text, email, password, radio, checkbox).</li>
                                        <li>Aplicar atributos básicos de acessibilidade e validação.</li>
                                    </ul>
                                    <a href="aulas/aula8/formulario.html">ver Aula</a>
                                </div>

                                <div class="aula-item">
                                    <button class="collapse-btn" data-target="aula8" aria-expanded="false">Mostrar Aula
                                        8</button>
                                    <div id="aula8" class="collapse-content collapsed">
                                        <p>Resumo da Aula 8: Introdução ao CSS.</p>
                                        <ul class="objectives">
                                            <li><strong>Objectivos:</strong></li>
                                            <li>Entender o papel do CSS na apresentação visual das páginas.</li>
                                            <li>Conhecer seletores, propriedades básicas (color, font, background).</li>
                                            <li>Introdução ao box model e layout simples.</li>
                                        </ul>
                                        <a href="aulas/aula9/bolo.html"> ver aula</a>
                                    </div>

                                    <div class="aula-item">
                                        <button class="collapse-btn" data-target="aula9" aria-expanded="false">Mostrar
                                            Aula 9</button>
                                        <div id="aula9" class="collapse-content collapsed">
                                            <p>Resumo da Aula 9: Estilização de textos e centralização de elementos.</p>
                                            <ul class="objectives">
                                                <li><strong>Objectivos:</strong></li>
                                                <li>Aplicar propriedades de texto (font-size, font-weight, color).</li>
                                                <li>Usar `text-align`, `margin` e `display` para centralizar elementos.
                                                </li>
                                                <li>Melhorar a apresentação visual de blocos textuais.</li>
                                            </ul>
                                            <a href="aulas/aula10/">ver aula</a>
                                        </div>


                                        <div class="aula-item">
                                            <button class="collapse-btn" data-target="aula10"
                                                aria-expanded="false">Mostrar Aula 10</button>
                                            <div id="aula10" class="collapse-content collapsed">
                                                <p>Resumo da Aula 10: Introdução ao JavaScript.</p>
                                                <ul class="objectives">
                                                    <li><strong>Objectivos:</strong></li>
                                                    <li>Compreender variáveis, tipos e operadores básicos em JS.</li>
                                                    <li>Conhecer funções, eventos e manipulação básica do DOM.</li>
                                                    <li>Escrever scripts simples para interatividade.</li>
                                                </ul>
                                                <a href="aulas/aula10/index.html">ver Aula</a>
                                            </div>


                                            <div class="aula-item">
                                                <button class="collapse-btn" data-target="aula11"
                                                    aria-expanded="false">Mostrar Aula 11</button>
                                                <div id="aula11" class="collapse-content collapsed">
                                                    <p>Resumo da Aula 11: Introdução ao AJAX.</p>
                                                    <ul class="objectives">
                                                        <li><strong>Objectivos:</strong></li>
                                                        <li>Entender o conceito de requisições assíncronas ao servidor.
                                                        </li>
                                                        <li>Fazer pedidos simples com `fetch` e processar respostas
                                                            JSON.</li>
                                                        <li>Atualizar o DOM com dados recebidos sem recarregar a página.
                                                        </li>
                                                    </ul>

                                                </div>

                                            </div>
                                        </div>

    </section>

</body>
<script src="script.js"></script>

</html>