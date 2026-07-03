<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>BiblioVerse | Compra e Venda de Livros</title>
</head>

<body>

    <header>
        <nav class="bg-glassmorphism">
            <h1 class="logo">Biblio<span>Verse</span></h1>
            <div class="search search1">
                <input class="bg-transparent" type="text" placeholder="Busque por títulos, autores ou gêneros...">
            </div>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Livros</a></li>
                <li><a href="#">Vender</a></li>
                <li><a href="#">Suporte</a></li>
            </ul>
        </nav>
    </header>

    <section class="banner">
        <div class="banner-content">
            <h2>Descubra Novas Histórias</h2>
            <p>Compre livros usados com as melhores ofertas ou desapegue daquela sua coleção de forma rápida e segura.</p>
            <a href="#produtos" class="btn-banner">Explorar Catálogo</a>
        </div>
    </section>

    <main id="produtos" class="container">
        <h2 class="section-title">Destaques da Semana</h2>
        
        <div class="grid-produtos">
            <?php
            // Simulação de produtos que virão do Banco de Dados MySQL futuramente
            $livros = [
                ['titulo' => 'O Senhor dos Anéis', 'autor' => 'J.R.R. Tolkien', 'preco' => 'R$ 45,00', 'img' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400'],
                ['titulo' => 'Corte de Espinhos e Rosas', 'autor' => 'Sarah J. Maas', 'preco' => 'R$ 39,90', 'img' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400'],
                ['titulo' => 'Duna', 'autor' => 'Frank Herbert', 'preco' => 'R$ 52,00', 'img' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=400'],
                ['titulo' => '1984', 'autor' => 'George Orwell', 'preco' => 'R$ 29,90', 'img' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400'],
            ];

            foreach ($livros as $livro) {
                echo "
                <div class='card-produto'>
                    <div class='img-container'>
                        <img src='{$livro['img']}' alt='Capa do livro'>
                    </div>
                    <div class='info-produto'>
                        <h3>{$livro['titulo']}</h3>
                        <p class='autor'>{$livro['autor']}</p>
                        <p class='preco'>{$livro['preco']}</p>
                        <button class='btn-comprar'>Ver Detalhes</button>
                    </div>
                </div>
                ";
            }
            ?>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2026 BiblioVerse - Trabalho de Desenvolvimento de Loja Virtual. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>