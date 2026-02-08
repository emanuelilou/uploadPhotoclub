<?php 
require 'conexao.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photoclub</title>
    <link rel="stylesheet" href="css/style.css" type="text/css">
    <link rel="icon" type="image/jpg" href="figuras/icon.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    
    <nav class="navbar">
        <a href="#" class="logo">PHOTOCLUB</a>
        <div class="nav-links">
            <ul>
                <li class="active"><a href="index.php">Menu principal</a></li>
                <li><a href="about.html">Sobre nós</a></li>
                <li><a href="">Contato</a></li>
                <li><a href="">Galeria</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="cadastro.php">Cadastro</a></li>
            </ul>
        </div>
    </nav>

    <header></header>
    <div class="content"> 
    <h1>✦•┈๑⋅⋯Participe do nosso clube de fotografia!⋯⋅๑┈•✦</h1>
    <br>
    <p> Aqui no Photoclub voce pode participar de workshops, projetos, roda de conversas, fotografia ao ar livre, edição de fotos, oportunidades para criar o seu próprio portfólio e muito mais!</p>

    <div class="figuras"> 
        <img src="figuras/foto1.jpg" alt="Filme de câmera analógica." width="400" height="300">
        <img src="figuras/foto2.jpg" alt="Imagem da câmara escura." width="400" height="300">
        <img src="figuras/foto6.jpg" alt="Imagem de foto polaroid." width="400" height="300">
    </div>
    <br><br>
    <div class="texto">
              <h2>Nosso estúdio possui:</h2>
    <ul>
        <li>2 câmaras escuras</li>
        <li>Câmeras disponíveis para empréstimo</li>
        <li>Sala de computadores com 4 computadores a disposição</li>
        <li>Filmes para venda</li>
    
    </ul>
    <br>

     <h2>Aqui no nosso estúdio você vai poder:</h2>
    <dl>
        <dt>✶Fazer uso da câmara escura</dt>
        <dd>(Você poderá fazer uso da câmara desde que faça reserva com 2 dias de antecedência. ) </dd>
        <dt>✶Fazer o empréstimo de câmeras</dt>
        <dd>(O empréstimo de câmeras estarão disponíveis somente para uso dentro do estúdio, durante workshops e aulas de campo.) </dd>
        <dt>✶Fazer uso da sala de computadores</dt>
        <dd>(A sala de computadores poderá ser usada mediante a disponibilidade. Não é necessário fazer reserva.)</dd>
<!--Aqui repeti o conteúdo para mostrar que o footer está fixo no pé da página-->
        <dt>✶Fazer uso da câmara escura</dt>
        <dd>(Você poderá fazer uso da câmara desde que faça reserva com 2 dias de antecedência. ) </dd>
        <dt>✶Fazer o empréstimo de câmeras</dt>
        <dd>(O empréstimo de câmeras estarão disponíveis somente para uso dentro do estúdio, durante workshops e aulas de campo.) </dd>
        <dt>✶Fazer uso da sala de computadores</dt>
        <dd>(A sala de computadores poderá ser usada mediante a disponibilidade. Não é necessário fazer reserva.)</dd>
                <dt>✶Fazer uso da câmara escura</dt>
        <dd>(Você poderá fazer uso da câmara desde que faça reserva com 2 dias de antecedência. ) </dd>
        <dt>✶Fazer o empréstimo de câmeras</dt>
        <dd>(O empréstimo de câmeras estarão disponíveis somente para uso dentro do estúdio, durante workshops e aulas de campo.) </dd>
        <dt>✶Fazer uso da sala de computadores</dt>
        <dd>(A sala de computadores poderá ser usada mediante a disponibilidade. Não é necessário fazer reserva.)</dd>
    </dl>
</div>

</div>
<br><br>
    <!--footer-->
<div class="footer">
    <div class="footer-content">
        <div class="footer-section about">
            <h1 class="logo-text"> <span>Lorem</span> Ipsum </h1>
            <p>
                Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.
            </p>

            <div class="contact">
                <span><i class="fa fa-phone"></i> &nbsp; 123-456-789</span>
                <span><i class="fa fa-envelope"></i> &nbsp; info@photoclub.com</span>
            </div>
            <div class="socials">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-instagram"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-youtube"></i></a>
            </div>
        </div>
        <div class="footer-section contact-form">
            <h2> Entre em contato</h2>
            <form action="index.html" method="post">
                <input type="email" name="email" class="text-input contact-input" placeholder="Seu endereço de email...">
                <textarea name="message" class="text-input contact-input" placeholder="Sua mensagem..."></textarea>
                <button type="submit" class="btn btn-big contact-btn">
                <i class="fa fa-envelope"></i>
                Enviar</button>
            </form>
</div>
    </div>
    <div class="footer-bottom">
        &copy; Designed by Emanueli L. Santos 
    </div>
</div>
<!--//footer-->

</body>
</html>