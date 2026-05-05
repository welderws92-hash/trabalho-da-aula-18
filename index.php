<?php
//matriz
$filmes = [
    ["titulo" => "Clube da Luta", "ano" => 1999, "genero" => "Drama", "nota" => 8.8, "imagem" => "https://image.tmdb.org/t/p/w300/bptfVGEQuv6vDTIMVCHjJ9Dz8PX.jpg"],
    ["titulo" => "Vingadores: Ultimato", "ano" => 2019, "genero" => "Ação", "nota" => 8.4, "imagem" => "https://image.tmdb.org/t/p/w300/or06FN3Dka5tukK1e9sl16pB3iy.jpg"],
    ["titulo" => "Interestelar", "ano" => 2014, "genero" => "Ficção Científica", "nota" => 8.6, "imagem" => "https://image.tmdb.org/t/p/w300/rAiYTfKGqDCRIIqo664sY9XZIvQ.jpg"],
    ["titulo" => "Coringa", "ano" => 2019, "genero" => "Drama", "nota" => 8.4, "imagem" => "https://image.tmdb.org/t/p/w300/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg"],
    ["titulo" => "Batman: O Cavaleiro das Trevas", "ano" => 2008, "genero" => "Ação", "nota" => 9.0, "imagem" => "https://image.tmdb.org/t/p/w300/qJ2tW6WMUDux911r6m7haRef0WH.jpg"],
    ["titulo" => "Matrix", "ano" => 1999, "genero" => "Cyberpunk", "nota" => 8.7, "imagem" => "https://image.tmdb.org/t/p/w300/aOIuZAjPaRIE6CMzbazvcHuHXDc.jpg"],
    ["titulo" => "It: A Coisa", "ano" => 2017, "genero" => "Terror", "nota" => 7.3, "imagem" => "https://image.tmdb.org/t/p/w300/9E2y5Q7WlCVNEhP5GiVTjhEhx1o.jpg"],
    ["titulo" => "Homem-Aranha 2", "ano" => 2004, "genero" => "Ação", "nota" => 7.4, "imagem" => "https://image.tmdb.org/t/p/w300/olxpyq9kJAZ2NU1siLshhhXEPR7.jpg"],
    ["titulo" => "O Sexto Sentido", "ano" => 1999, "genero" => "Thriller", "nota" => 8.2, "imagem" => "https://image.tmdb.org/t/p/w300/fIssD3w3SvIhPPmVo4WMgZDVLID.jpg"],
    ["titulo" => "Blade Runner", "ano" => 1982, "genero" => "Ficção Científica", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/vfzE3pjE5G7G7kcZWrA3fnbZo7V.jpg"],
    ["titulo" => "Drácula de Bram Stoker", "ano" => 1992, "genero" => "Terror", "nota" => 7.4, "imagem" => "https://image.tmdb.org/t/p/w300/xf9wuDcqlUPWABZNeDKPbZUjWx0.jpg"],
    ["titulo" => "As Pontes de Madison", "ano" => 1995, "genero" => "Romance", "nota" => 7.6, "imagem" => "https://www.themoviedb.org/t/p/w1280/rwmVAGodqvd3g5V3qIjI8Jw7ltr.jpg"],
    ["titulo" => "De Olhos Bem Fechados", "ano" => 1999, "genero" => "Drama", "nota" => 7.5, "imagem" => "https://www.themoviedb.org/t/p/w1280/pmU8WQ2fOdxLuYaNe1kHE2L8SlI.jpg"],
    ["titulo" => "Shrek 2", "ano" => 2004, "genero" => "Animação", "nota" => 7.4, "imagem" => "https://image.tmdb.org/t/p/w300/2yYP0PQjG8zVqturh1BAqu2Tixl.jpg"],
    ["titulo" => "Mad Max: Estrada da Fúria", "ano" => 2015, "genero" => "Ação", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/8tZYtuWezp8JbcsvHYO0O46tFbo.jpg"],
    ["titulo" => "Que Horas Ela Volta?", "ano" => 2015, "genero" => "Drama", "nota" => 7.8, "imagem" => "https://www.themoviedb.org/t/p/w1280/d5aIZjwdG87YradTjmtmyZtR1dy.jpg"],
    ["titulo" => "Gladiador", "ano" => 2000, "genero" => "Ação", "nota" => 8.5, "imagem" => "https://image.tmdb.org/t/p/w300/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg"],
    ["titulo" => "Titanic", "ano" => 1997, "genero" => "Romance", "nota" => 7.9, "imagem" => "https://image.tmdb.org/t/p/w300/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg"],
    ["titulo" => "O Poderoso Chefão", "ano" => 1972, "genero" => "Crime", "nota" => 9.2, "imagem" => "https://image.tmdb.org/t/p/w300/3bhkrj58Vtu7enYsRolD1fZdja1.jpg"],
    ["titulo" => "Clube da Luta", "ano" => 1999, "genero" => "Drama", "nota" => 8.8, "imagem" => "https://image.tmdb.org/t/p/w300/bptfVGEQuv6vDTIMVCHjJ9Dz8PX.jpg"],
    ["titulo" => "Forrest Gump", "ano" => 1994, "genero" => "Drama", "nota" => 8.8, "imagem" => "https://image.tmdb.org/t/p/w300/saHP97rTPS5eLmrLQEcANmKrsFl.jpg"],
    ["titulo" => "O Senhor dos Anéis: A Sociedade do Anel", "ano" => 2001, "genero" => "Fantasia", "nota" => 8.8, "imagem" => "https://image.tmdb.org/t/p/w300/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg"],
    ["titulo" => "O Senhor dos Anéis: As Duas Torres", "ano" => 2002, "genero" => "Fantasia", "nota" => 8.7, "imagem" => "https://image.tmdb.org/t/p/w300/5VTN0pR8gcqV3EPUHHfMGnJYN9L.jpg"],
    ["titulo" => "O Senhor dos Anéis: O Retorno do Rei", "ano" => 2003, "genero" => "Fantasia", "nota" => 8.9, "imagem" => "https://image.tmdb.org/t/p/w300/rCzpDGLbOoPwLjy3OAm5NUPOTrC.jpg"],
    ["titulo" => "Jurassic Park", "ano" => 1993, "genero" => "Aventura", "nota" => 8.1, "imagem" => "https://www.themoviedb.org/t/p/w1280/mgjJ7FH4V3exsmoHwXrmsUhn0h1.jpg"],
    ["titulo" => "O Rei Leão", "ano" => 1994, "genero" => "Animação", "nota" => 8.5, "imagem" => "https://image.tmdb.org/t/p/w300/sKCr78MXSLixwmZ8DyJLrpMsd15.jpg"],
    ["titulo" => "Homem de Ferro", "ano" => 2008, "genero" => "Ação", "nota" => 7.9, "imagem" => "https://image.tmdb.org/t/p/w300/78lPtwv72eTNqFW9COBYI0dWDJa.jpg"],
    ["titulo" => "Thor", "ano" => 2011, "genero" => "Ação", "nota" => 7.0, "imagem" => "https://image.tmdb.org/t/p/w300/prSfAi1xGrhLQNxVSUFh61xQ4Qy.jpg"],
    ["titulo" => "Capitão América: O Primeiro Vingador", "ano" => 2011, "genero" => "Ação", "nota" => 6.9, "imagem" => "https://image.tmdb.org/t/p/w300/vSNxAJTlD0r02V9sPYpOjqDZXUK.jpg"],
    ["titulo" => "Pantera Negra", "ano" => 2018, "genero" => "Ação", "nota" => 7.3, "imagem" => "https://image.tmdb.org/t/p/w300/uxzzxijgPIY7slzFvMotPv8wjKA.jpg"],
    ["titulo" => "Duna", "ano" => 2021, "genero" => "Ficção Científica", "nota" => 8.0, "imagem" => "https://image.tmdb.org/t/p/w300/d5NXSklXo0qyIYkgV94XAgMIckC.jpg"],
    ["titulo" => "Duna: Parte 2", "ano" => 2024, "genero" => "Ficção Científica", "nota" => 8.5, "imagem" => "https://image.tmdb.org/t/p/w300/1pdfLvkbY9ohJlCjQH2CZjjYVvJ.jpg"],
    ["titulo" => "Avatar", "ano" => 2009, "genero" => "Ficção Científica", "nota" => 7.8, "imagem" => "https://image.tmdb.org/t/p/w300/kyeqWdyUXW608qlYkRqosgbbJyK.jpg"],
    ["titulo" => "Avatar: O Caminho da Água", "ano" => 2022, "genero" => "Ficção Científica", "nota" => 7.7, "imagem" => "https://image.tmdb.org/t/p/w300/t6HIqrRAclMCA60NsSmeqe9RmNV.jpg"],
    ["titulo" => "Top Gun: Maverick", "ano" => 2022, "genero" => "Ação", "nota" => 8.3, "imagem" => "https://image.tmdb.org/t/p/w300/62HCnUTziyWcpDaBO2i1DX17ljH.jpg"],
    ["titulo" => "John Wick", "ano" => 2014, "genero" => "Ação", "nota" => 7.4, "imagem" => "https://image.tmdb.org/t/p/w300/fZPSd91yGE9fCcCe6OoQr6E3Bev.jpg"],
    ["titulo" => "John Wick 2", "ano" => 2017, "genero" => "Ação", "nota" => 7.5, "imagem" => "https://image.tmdb.org/t/p/w300/hXWBc0ioZP3cN4zCu6SN3YHXZVO.jpg"],
    ["titulo" => "John Wick 3", "ano" => 2019, "genero" => "Ação", "nota" => 7.7, "imagem" => "https://image.tmdb.org/t/p/w300/ziEuG1essDuWuC5lpWUaw1uXY2O.jpg"],
    ["titulo" => "John Wick 4", "ano" => 2023, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://image.tmdb.org/t/p/w300/vZloFAK7NmvMGKE7VkF5UHaz0I.jpg"],
    ["titulo" => "Deadpool", "ano" => 2016, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/tekExNqal2kcHp8BKiHX5jjxK9J.jpg"],
    ["titulo" => "Deadpool 2", "ano" => 2018, "genero" => "Ação", "nota" => 7.7, "imagem" => "https://image.tmdb.org/t/p/w300/to0spRl1CMDvyUbOnbb4fTk3VAd.jpg"],
    ["titulo" => "Logan", "ano" => 2017, "genero" => "Drama", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/gGBu0hKw9BGddG8RkRAMX7B6NDB.jpg"],
    ["titulo" => "X-Men: Primeira Classe", "ano" => 2011, "genero" => "Ação", "nota" => 7.7, "imagem" => "https://www.themoviedb.org/t/p/w1280/hMVzCXh2vmCMzZS2mM2QvMqQZZs.jpg"],
    ["titulo" => "X-Men: Dias de um Futuro Esquecido", "ano" => 2014, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/cAGrjXVQoNyqHgxPoXr68JGqmp0.jpg"],
    ["titulo" => "O Lobo de Wall Street", "ano" => 2013, "genero" => "Drama", "nota" => 8.2, "imagem" => "https://image.tmdb.org/t/p/w300/sOxr33wnRuKazR9ClHek73T8qnK.jpg"],
    ["titulo" => "A Origem", "ano" => 2010, "genero" => "Ficção Científica", "nota" => 8.8, "imagem" => "https://image.tmdb.org/t/p/w300/edv5CZvWj09upOsy2Y6IwDhK8bt.jpg"],
    ["titulo" => "Django Livre", "ano" => 2012, "genero" => "Drama", "nota" => 8.4, "imagem" => "https://www.themoviedb.org/t/p/w1280/ar63Sx8jeqk0OOu2uchS477S2zE.jpg"],
    ["titulo" => "Bastardos Inglórios", "ano" => 2009, "genero" => "Guerra", "nota" => 8.3, "imagem" => "https://image.tmdb.org/t/p/w300/7sfbEnaARXDDhKm0CZ7D7uc2sbo.jpg"],
    ["titulo" => "Kill Bill Vol. 1", "ano" => 2003, "genero" => "Ação", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/v7TaX8kXMXs5yFFGR41guUDNcnB.jpg"],
    ["titulo" => "Kill Bill Vol. 2", "ano" => 2004, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/qUe5LcD5gnbRFHNZBZf5qt56ylv.jpg"],
    ["titulo" => "O Grande Truque", "ano" => 2006, "genero" => "Drama", "nota" => 8.5, "imagem" => "https://www.themoviedb.org/t/p/w1280/4AUW2bGbQjWACUREckGJWXmyF0d.jpg"],
    ["titulo" => "Tenet", "ano" => 2020, "genero" => "Ficção Científica", "nota" => 7.3, "imagem" => "https://image.tmdb.org/t/p/w300/k68nPLbIST6NP96JmTxmZijEvCA.jpg"],
    ["titulo" => "O Regresso", "ano" => 2015, "genero" => "Drama", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/x1jViuXsm5ZmrR6uFmxU6AVdXzs.jpg"],
    ["titulo" => "1917", "ano" => 2019, "genero" => "Guerra", "nota" => 8.3, "imagem" => "https://image.tmdb.org/t/p/w300/iZf0KyrE25z1sage4SYFLCCrMi9.jpg"],
    ["titulo" => "Cisne Negro", "ano" => 2010, "genero" => "Drama", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/tqlmLBt2i5SHNpXEj2nqk10Crwa.jpg"],
    ["titulo" => "Garota Exemplar", "ano" => 2014, "genero" => "Thriller", "nota" => 8.1, "imagem" => "https://www.themoviedb.org/t/p/w1280/54nI3vSKlPp42WhJmKVRdmMbkzl.jpg"],
    ["titulo" => "Homem-Aranha: Sem Volta Para Casa", "ano" => 2021, "genero" => "Ação", "nota" => 8.2, "imagem" => "https://image.tmdb.org/t/p/w300/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg"],
    ["titulo" => "Doutor Estranho", "ano" => 2016, "genero" => "Ação", "nota" => 7.5, "imagem" => "https://image.tmdb.org/t/p/w300/xf8PbyQcR5ucXErmZNzdKR0s8ya.jpg"],
    ["titulo" => "Doutor Estranho no Multiverso da Loucura", "ano" => 2022, "genero" => "Ação", "nota" => 7.0, "imagem" => "https://image.tmdb.org/t/p/w300/9Gtg2DzBhmYamXBS1hKAhiwbBKS.jpg"],
    ["titulo" => "Guardiões da Galáxia", "ano" => 2014, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/xaY92XMToaSnBuvCui3LHzNGqZB.jpg"],
    ["titulo" => "Guardiões da Galáxia Vol. 2", "ano" => 2017, "genero" => "Ação", "nota" => 7.6, "imagem" => "https://image.tmdb.org/t/p/w300/y4MBh0EjBlMuOzv9axM4qJlmhzz.jpg"],
    ["titulo" => "Guardiões da Galáxia Vol. 3", "ano" => 2023, "genero" => "Ação", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/r2J02Z2OpNTctfOSN1Ydgii51I3.jpg"],
    ["titulo" => "Capitã Marvel", "ano" => 2019, "genero" => "Ação", "nota" => 6.8, "imagem" => "https://image.tmdb.org/t/p/w300/AtsgWhDnHTq68L0lLsUrCnM7TjG.jpg"],
    ["titulo" => "Viúva Negra", "ano" => 2021, "genero" => "Ação", "nota" => 6.7, "imagem" => "https://image.tmdb.org/t/p/w300/qAZ0pzat24kLdO3o8ejmbLxyOac.jpg"],
    ["titulo" => "Harry Potter e a Pedra Filosofal", "ano" => 2001, "genero" => "Fantasia", "nota" => 7.6, "imagem" => "https://image.tmdb.org/t/p/w300/wuMc08IPKEatf9rnMNXvIDxqP4W.jpg"],
    ["titulo" => "Harry Potter e o Prisioneiro de Azkaban", "ano" => 2004, "genero" => "Fantasia", "nota" => 7.9, "imagem" => "https://image.tmdb.org/t/p/w300/aWxwnYoe8p2d2fcxOqtvAtJ72Rw.jpg"],
    ["titulo" => "Harry Potter e as Relíquias da Morte: Parte 2", "ano" => 2011, "genero" => "Fantasia", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/c54HpQmuwXjHq2C9wmoACjxoom3.jpg"],
    ["titulo" => "Star Wars: O Despertar da Força", "ano" => 2015, "genero" => "Ficção Científica", "nota" => 7.8, "imagem" => "https://image.tmdb.org/t/p/w300/wqnLdwVXoBjKibFRR5U3y0aDUhs.jpg"],
    ["titulo" => "Rogue One: Uma História Star Wars", "ano" => 2016, "genero" => "Ficção Científica", "nota" => 7.8, "imagem" => "https://image.tmdb.org/t/p/w300/i0yw1mFbB7sNGHCs7EXZPzFkdA1.jpg"],
    ["titulo" => "Transformers", "ano" => 2007, "genero" => "Ação", "nota" => 7.0, "imagem" => "https://www.themoviedb.org/t/p/w1280/lkZ9gqCEjzX85lKR6Jjd1uGAXNp.jpg"],
    ["titulo" => "Transformers: O Lado Oculto da Lua", "ano" => 2011, "genero" => "Ação", "nota" => 6.2, "imagem" => "https://image.tmdb.org/t/p/w300/28YlCLrFhONteYSs9hKjD1Km0Cj.jpg"],
    ["titulo" => "Missão: Impossível - Protocolo Fantasma", "ano" => 2011, "genero" => "Ação", "nota" => 7.4, "imagem" => "https://image.tmdb.org/t/p/w300/eRZTGx7GsiKqPch96k27LK005ZL.jpg"],
    ["titulo" => "Missão: Impossível - Efeito Fallout", "ano" => 2018, "genero" => "Ação", "nota" => 8.0, "imagem" => "https://image.tmdb.org/t/p/w300/AkJQpZp9WoNdj7pLYSj1L0RcMMN.jpg"],
    ["titulo" => "Velozes e Furiosos 5", "ano" => 2011, "genero" => "Ação", "nota" => 7.3, "imagem" => "https://image.tmdb.org/t/p/w300/gEfQjjQwY7fh5bI4GlG0RrBu7Pz.jpg"],
    ["titulo" => "Velozes e Furiosos 7", "ano" => 2015, "genero" => "Ação", "nota" => 7.1, "imagem" => "https://www.themoviedb.org/t/p/w1280/spydMyyD81HjGJVwZvjajkrWW1h.jpg"],
    ["titulo" => "Frozen: Uma Aventura Congelante", "ano" => 2013, "genero" => "Animação", "nota" => 7.4, "imagem" => "https://www.themoviedb.org/t/p/w1280/hOZKUJGN0m717LRSQDxhgABqWrf.jpg"],
    ["titulo" => "Frozen 2", "ano" => 2019, "genero" => "Animação", "nota" => 6.8, "imagem" => "https://image.tmdb.org/t/p/w300/mINJaa34MtknCYl5AjtNJzWj8cD.jpg"],
    ["titulo" => "Toy Story", "ano" => 1995, "genero" => "Animação", "nota" => 8.3, "imagem" => "https://image.tmdb.org/t/p/w300/uXDfjJbdP4ijW5hWSBrPrlKpxab.jpg"],
    ["titulo" => "Toy Story 3", "ano" => 2010, "genero" => "Animação", "nota" => 8.3, "imagem" => "https://image.tmdb.org/t/p/w300/AbbXspMOwdvwWZgVN0nabZq03Ec.jpg"],
    ["titulo" => "Os Incríveis", "ano" => 2004, "genero" => "Animação", "nota" => 8.0, "imagem" => "https://image.tmdb.org/t/p/w300/2LqaLgk4Z226KkgPJuiOQ58wvrm.jpg"],
    ["titulo" => "Os Incríveis 2", "ano" => 2018, "genero" => "Animação", "nota" => 7.6, "imagem" => "https://image.tmdb.org/t/p/w300/x1txcDXkcM65gl7w20PwYSxAYah.jpg"],
    ["titulo" => "Procurando Nemo", "ano" => 2003, "genero" => "Animação", "nota" => 8.1, "imagem" => "https://image.tmdb.org/t/p/w300/eHuGQ10FUzK1mdOY69wF5pGgEf5.jpg"],
    ["titulo" => "Procurando Dory", "ano" => 2016, "genero" => "Animação", "nota" => 7.3, "imagem" => "https://www.themoviedb.org/t/p/w1280/5MOyKnmtE2hd778bIybw9v8HkiP.jpg"]
];
?>

<?php

// filtros
$filmesFiltrados = $filmes;

if (isset($_GET["busca"])) {
    $filmesFiltrados = buscarFilme($filmesFiltrados, $_GET["busca"]);
}

if (isset($_GET["genero"])) {
    $filmesFiltrados = filtrarPorGenero($filmesFiltrados, $_GET["genero"]);
}

if (isset($_GET["ano"])) {
    $filmesFiltrados = buscarAno($filmesFiltrados, $_GET["ano"]);
}

if (isset($_GET["ordem"])) {
    $filmesFiltrados = ordenarFilmes($filmesFiltrados, $_GET["ordem"]);
}

//paginas
$porPagina = 12;

$paginaAtual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($paginaAtual < 1)
    $paginaAtual = 1;

$totalFilmes = count($filmesFiltrados);
$totalPaginas = ceil($totalFilmes / $porPagina);

$inicio = ($paginaAtual - 1) * $porPagina;

$filmesPaginados = array_slice($filmesFiltrados, $inicio, $porPagina);

// média
$media = calcularMedia($filmesFiltrados);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Catálogo de Filmes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>🎬 Catálogo de Filmes</h1>

    <h3>Média das notas:
        <?= number_format($media, 1) ?>
    </h3>

    <form method="GET">

        <input class="input" type="text" name="busca" placeholder="Buscar...">

        <select class="genero" name="genero">
            <option value="">Todos</option>
            <option>Ação</option>
            <option>Ficção Científica</option>
            <option>Drama</option>
            <option>Thriller</option>
            <option>Terror</option>
            <option>Cyberpunk</option>
            <option>Romance</option>
            <option>Animação</option>
            <option>Fantasia</option>
            <option>Crime</option>
            <option>Aventura</option>
        </select>

        <select class="ano" name="ano">
            <option value="">Todos os anos</option>

            <?php
            $anos = array_unique(array_column($filmes, 'ano'));
            rsort($anos);

            foreach ($anos as $ano) {
                echo "<option value='$ano'>$ano</option>";
            }
            ?>
        </select>

        <select name="ordem" class="genero">
            <option value="">Ordenar por</option>
            <option value="nota">Nota (maior primeiro)</option>
            <option value="ano">Ano (mais novo)</option>
            <option value="titulo">Título (A-Z)</option>
        </select>

        <button class="botao">Filtrar</button>
        <button type="button" class="botao" onclick="abrirModal()">Clique aqui</button>

    </form>

    <!-- Fundo animado -->
    <div class="bg-filmes">
        <div class="bg-track">

            <?php foreach ($filmesFiltrados as $filme): ?>
                <img src="<?= $filme["imagem"] ?>">
            <?php endforeach; ?>

            <?php foreach ($filmesFiltrados as $filme): ?>
                <img src="<?= $filme["imagem"] ?>">
            <?php endforeach; ?>

        </div>
    </div>

    <!-- grid -->
    <div class="grid">

        <?php foreach ($filmesPaginados as $filme): ?>
            <div class="card">

                <img src="<?= $filme["imagem"] ?>">

                <div class="card-content">
                    <h2><?= $filme["titulo"] ?></h2>

                    <p><?= $filme["genero"] ?> - <?= $filme["ano"] ?></p>

                    <p style="color: <?= $filme["nota"] >= 8 ? 'lime' : 'orange' ?>">
                        ⭐ <?= $filme["nota"] ?>
                    </p>

                    <p><?= classificarFilme($filme["nota"]) ?></p>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

    <!-- Paginas -->
    <div class="paginacao">

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

            <a href="?pagina=<?= $i ?>
        &busca=<?= $_GET['busca'] ?? '' ?>
        &genero=<?= $_GET['genero'] ?? '' ?>
        &ano=<?= $_GET['ano'] ?? '' ?>
        &ordem=<?= $_GET['ordem'] ?? '' ?>">

                <?= $i ?>

            </a>

        <?php endfor; ?>

    </div>
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="fechar" onclick="fecharModal()">&times;</span>

            <h1>🎉 Projeto Concluído</h1>

            <p>Um Muito Obrigado do grupo 4:</p>

            <h3><strong>Integrantes:</strong></h3>

            <p><strong>Leticia, Carlos Vinicius, Ravi, Welder</strong></p>
        </div>
    </div>
    <script>
        function abrirModal() {
            document.getElementById("modal").style.display = "flex";
        }

        function fecharModal() {
            document.getElementById("modal").style.display = "none";
        }

        window.onclick = function (event) {
            const modal = document.getElementById("modal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>

</html>

<?php

//funcoes
function buscarFilme($filmes, $texto)
{
    if (trim($texto) == "")
        return $filmes;

    $resultado = [];

    foreach ($filmes as $filme) {
        if (stripos($filme["titulo"], $texto) !== false) {
            $resultado[] = $filme;
        }
    }

    return $resultado;
}

function buscarAno($filmes, $ano)
{
    if (trim($ano) == "")
        return $filmes;

    $resultado = [];

    foreach ($filmes as $filme) {
        if ($filme["ano"] == $ano) {
            $resultado[] = $filme;
        }
    }

    return $resultado;
}

function filtrarPorGenero($filmes, $genero)
{
    if (trim($genero) == "")
        return $filmes;

    $resultado = [];

    foreach ($filmes as $filme) {
        if (strtolower($filme["genero"]) == strtolower($genero)) {
            $resultado[] = $filme;
        }
    }

    return $resultado;
}

function classificarFilme($nota)
{
    if ($nota >= 8)
        return "Excelente";
    if ($nota >= 6)
        return "Bom";
    return "Ruim";
}

function calcularMedia($filmes)
{
    $soma = 0;

    foreach ($filmes as $filme) {
        $soma += $filme["nota"];
    }

    return count($filmes) > 0 ? $soma / count($filmes) : 0;
}

function ordenarFilmes($filmes, $tipo)
{
    if (trim($tipo) == "")
        return $filmes;

    usort($filmes, function ($a, $b) use ($tipo) {

        if ($tipo == "nota")
            return $b["nota"] <=> $a["nota"];
        if ($tipo == "ano")
            return $b["ano"] <=> $a["ano"];
        if ($tipo == "titulo")
            return strcmp($a["titulo"], $b["titulo"]);

    });

    return $filmes;
}
?>