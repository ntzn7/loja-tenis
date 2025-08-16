<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Runway Sneakers</title>

    <link rel="stylesheet" href="index.css">

    <style>
        /* {box-sizing: border-box}
        body {font-family: Verdana, sans-serif; margin:0}*/
        .mySlides {display: none}
        img {vertical-align: middle;}

        .mySlides img{
            width: 800px;
            height: 600px;
            border: 5px solid white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }

        /* Slideshow container */
        .slideshow-container {
            /* position: absolute; */
            margin: auto;
            margin-top: 100px;
            margin-left: 550px;   
        }

        /* Next & previous buttons */
        .prev, .next {
        cursor: pointer;
        position: absolute;
        top: 50%;
        width: auto;
        padding: 16px;
        margin-top: -22px;
        color: rgb(255, 255, 255);
        font-weight: bold;
        font-size: 28px;
        transition: 0.6s ease;
        border-radius: 0 3px 3px 0;
        user-select: none;
        }

        .prev {
            left: 445px;
        }

        /* Position the "next button" to the right */
        .next {
        right: 452px;
        border-radius: 3px 0 0 3px;
        }

        /* On hover, add a black background color with a little bit see-through */
        .prev:hover, .next:hover {
        background-color: rgba(0,0,0,0.8);
        }

        /* Caption text */
        .text {
        color: #f2f2f2;
        font-size: 15px;
        padding: 8px 12px;
        bottom: 8px;
        margin-left: 345px;
        }

        /* Number text (1/3 etc) */
        .numbertext {
        color: #f2f2f2;
        font-size: 12px;
        padding: 8px 12px;
        top: 0;
        }

        /* The dots/bullets/indicators */
        .dot {
        cursor: pointer;
        height: 15px;
        width: 15px;
        margin: 0 2px;
        background-color: #bbb;
        border-radius: 50%;
        display: inline-block;
        transition: background-color 0.6s ease;
        }

        .active, .dot:hover {
        background-color: #717171;
        }

        /* Fading animation */
        .fade {
        animation-name: fade;
        animation-duration: 2s;
        animation-timing-function: ease-in-out;
        }

        @keyframes fade {
        from {opacity: 0.4} 
        to {opacity: 1}
        }

        /* On smaller screens, decrease text size */
        @media only screen and (max-width: 300px) {
        .prev, .next,.text {font-size: 11px}
        }

         h1 {
        color: #ffffffff;
        margin-left: 240px;
        }
        

    </style>

</head>

<body>
<div class="background"></div> <!--background -->
<div class="overlay"></div>




    <header class="header">       
        <nav>
            <a class="logo" href="index.php">👟Runway Sneakers</a>
            <ul class="nav-list">
                <li><a href="contato.php" class="cabecalho">Contato </a></li>
                <li><a href="#" class="cabecalho">Notícias </a></li>
                <li><a href="blog.php" class="cabecalho">Blog </a></li>
                <li><a href="cadastrar_cliente.php" class="cabecalho"> Cadastro </a></li>
            </ul>               
        </nav>
    </header>



    <div class="slideshow-container">

        <h1 style="color: #ffffffff;">Destaques da Semana</h1>

        <div class="mySlides fade">
            <div class="numbertext">1 / 3</div>
                <a href="https://br.puma.com/tenis-park-lifestyle-easy-sd-bdp-404228-02.html?&utm_source=GGL&utm_medium=PMAX&gad_source=1&gad_campaignid=20434285361&gbraid=0AAAAAC8EoW-3MDPc1OcRDWzzrEFLWn0-r&gclid=Cj0KCQjwm93DBhD_ARIsADR_DjFV2vylaERLIw6YJN1mBplbaulJKHyguaLr32yMQPOHYeU8h5og8osaAiF2EALw_wcB">
                    <img src="imagens/puma.png" style="width:800px" height="600px">
                </a>
            <div class="text">Puma Lifestyle</div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">2 / 3</div>
                <a href="https://www.teslaskate.com.br/tenis-tesla-hertz-black-art?variation=21407213&gad_source=1&gad_campaignid=21438347730&gbraid=0AAAAA99kzt72nyaquEuNqFLij4hX3IRP6&gclid=Cj0KCQjw-NfDBhDyARIsAD-ILeA3j3ngj7WrBDKMJn00P-REHR5Zcfhc0RrgKzhk5MahGJjuHfy0eNsaAsTAEALw_wcB">
                    <img src="imagens/tesla.png" style="width:800px" height="600px">
                </a>
            <div class="text">Tesla Hertz</div>
        </div>

        <div class="mySlides fade">
            <div class="numbertext">3 / 3</div>
                <a href="https://www.adidas.com.br/tenis-campus-00s/JK3369.html?cm_mmc=AdieSEM_Google_PLA-_-Always_On-_-Shopping-_-JK3369-0008-_-dv:eCom-_-cn:Always_On-_-pc:Originals&cm_mmc1=BR&cm_mmc2=PLA-Multiple-Originals-Other-None-BR-LATAM-eCom-Paid_Search&cm_mmc=AdieSEM_Google_PLA-_-adidas-LAM-BR-PMAX-Originals-M-_--_--_-&-_-ds_kid=-_-&-_-ds_agid=-_-&-_-dv:eCom&cm_mmca1=BR&cm_mmc2=&gad_source=1&gad_campaignid=19150453838&gbraid=0AAAAADgMMA_A0kMh5TtA_STfAuN-iFIZ8&gclid=Cj0KCQjw-NfDBhDyARIsAD-ILeDHT-k6iVx1vc4X-gvGT3DyfYAlbWoGT8bn7P9XnDn3Q9f4enD_FxAaAoSyEALw_wcB&gclsrc=aw.ds">
                    <img src="imagens/campus.png" style="width:800px" height="600px">
                </a>
            <div class="text">Adidas Campus</div>
        </div>

        <a class="prev" onclick="plusSlides(-1)">❮</a>
        <a class="next" onclick="plusSlides(1)">❯</a>

        </div>
        <br>

        <div style="text-align:center">
            <span class="dot" onclick="currentSlide(1)"></span> 
            <span class="dot" onclick="currentSlide(2)"></span> 
            <span class="dot" onclick="currentSlide(3)"></span> 
        </div>






<!--ADIDAS-->
        <div class="container">
            <div class="conteudo">
                <a href="https://www.adidas.com.br/tenis-campus-00s/JK3369.html?cm_mmc=AdieSEM_Google_PLA-_-Always_On-_-Shopping-_-JK3369-0008-_-dv:eCom-_-cn:Always_On-_-pc:Originals&cm_mmc1=BR&cm_mmc2=PLA-Multiple-Originals-Other-None-BR-LATAM-eCom-Paid_Search&cm_mmc=AdieSEM_Google_PLA-_-adidas-LAM-BR-PMAX-Originals-M-_--_--_-&-_-ds_kid=-_-&-_-ds_agid=-_-&-_-dv:eCom&cm_mmca1=BR&cm_mmc2=&gad_source=1&gad_campaignid=19150453838&gbraid=0AAAAADgMMA_A0kMh5TtA_STfAuN-iFIZ8&gclid=Cj0KCQjw-NfDBhDyARIsAD-ILeDHT-k6iVx1vc4X-gvGT3DyfYAlbWoGT8bn7P9XnDn3Q9f4enD_FxAaAoSyEALw_wcB&gclsrc=aw.ds">
                    <img src="https://assets.adidas.com/images/h_840,f_auto,q_auto,fl_lossy,c_fill,g_auto/ce738cbe5342421996feaf5001044964_9366/Tenis_Campus_00s_Cinza_HQ8707_01_standard.jpg" alt="" >                
                    <p class="paragrafo">Tênis Campus 00s <br> R$699,99</p>    
                </a>       
            </div>

            <div class="conteudo">
                <a href="https://www.adidas.com.br/tenis-adi2000/GY2081.html">
                    <img src="https://assets.adidas.com/images/h_840,f_auto,q_auto,fl_lossy,c_fill,g_auto/a3b7a40d910f4bb4b02bae92014c14fe_9366/Tenis_Adi2000_Branco_GY2081_01_standard.jpg" alt="" >
                    <p class="paragrafo">Tênis adi2000 <br> R$799,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.adidas.com.br/tenis-grand-court-alpha/JI1719.html">
                    <img src="https://assets.adidas.com/images/h_840,f_auto,q_auto,fl_lossy,c_fill,g_auto/993d557c4a7c433cba032e07b0229d8f_9366/Tenis_Grand_Court_Alpha_Marrom_JI1719_01_00_standard.jpg" alt="">
                    <p class="paragrafo">Tênis Grand Court Alpha <br> R$499,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.adidas.com.br/tenis-forum2000/JQ5260.html">
                    <img src="https://assets.adidas.com/images/h_840,f_auto,q_auto,fl_lossy,c_fill,g_auto/c67ea5cbe56c486184b7177f73018f92_9366/Tenis_Forum2000_Branco_JQ5260_01_00_standard.jpg" alt="" >
                    <p class="paragrafo">Tênis Forum2000 <br> R$799,99</p>
                </a>
            </div>
        </div>
<!--ADIDAS-->

<!--NIKE-->
        <div class="container">         
            <div class="conteudo">
                <a href="https://www.nike.com.br/tenis-nike-air-force-1-07-masculino-011137.html?cor=51">
                    <img src="https://imgnike-a.akamaihd.net/360x360/01113751A3.jpg" alt="" >
                    <p class="paragrafo">Tênis Nike Air Force 1 <br> R$ 759,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.nike.com.br/snkrs/dunk-low-097554.html?cor=59">
                    <img src="https://imgnike-a.akamaihd.net/360x360/09755459A4.jpg" alt="" >
                    <p class="paragrafo">Dunk Low <br> R$ 899,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.nike.com.br/tenis-nike-air-max-90-masculino-009318.html?cor=7T">
                    <img src="https://imgnike-a.akamaihd.net/360x360/0093187TA2.jpg" alt="">
                    <p class="paragrafo">Tênis Nike Air Max 90 <br> R$ 636,49</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.nike.com.br/tenis-nike-downshifter-13-masculino-027915.html?cor=52">
                    <img src="https://imgnike-a.akamaihd.net/360x360/02791552A3.jpg" alt="" >
                    <p class="paragrafo">Tênis Nike Downshifter 13 <br> R$ 427,49</p>
                </a>
            </div>
        </div>
<!--NIKE-->

<!--PUMA-->
        <div class="container">
            <div class="conteudo">
                <a href="https://br.puma.com/tenis-park-lifestyle-easy-sd-bdp-404228-02.html?&utm_source=GGL&utm_medium=PMAX&gad_source=1&gad_campaignid=20434285361&gbraid=0AAAAAC8EoW-3MDPc1OcRDWzzrEFLWn0-r&gclid=Cj0KCQjwm93DBhD_ARIsADR_DjERJryXXctmKeTeM2pkxGfx0qt0fz_WSQox7bCWtRJlh6BnpL-6NvsaAktNEALw_wcBz">
                    <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa/global/404228/02/sv03/fnd/BRA/w/1000/h/1000/fmt/png" alt="" >
                    <p class="paragrafo">Tênis Park Lifestyle Easy <br> R$499,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://br.puma.com/tenis-puma-180-new-pack-401637-01.html">
                    <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa/global/401637/01/sv03/fnd/BRA/w/1000/h/1000/fmt/png" alt="" >
                    <p class="paragrafo">Tênis PUMA-180 <br> R$699,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://br.puma.com/tenis-suede-classic-xxi-392295-01.html">
                    <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa/global/392295/01/sv03/fnd/BRA/w/1000/h/1000/fmt/png" alt="">
                    <p class="paragrafo">Tênis Suede Classic XXI <br> R$499,99</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://br.puma.com/tenis-caven-anos-80-384315-51.html?_sgm_campaign=fcs_a342d791da000&_sgm_source=384315_51%7Cproduct&_sgm_action=search&_sgm_term=caven+bmw&_sgm_pinned=false">
                <img src="https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa/global/384315/51/sv03/fnd/BRA/w/1000/h/1000/fmt/png" alt="" >
                <p class="paragrafo">Tênis Caven Anos 80 <br> R$249,99</p>
                </a>
            </div>
        </div>
<!--PUMA-->        

<!--TESLA--> 
        <div class="container"> 
            <div class="conteudo">
                <a href="https://www.teslaskate.com.br/tenis-tesla-hertz-black-art?variation=21407213&gad_source=1&gad_campaignid=21438347730&gbraid=0AAAAA99kzt72nyaquEuNqFLij4hX3IRP6&gclid=Cj0KCQjw-NfDBhDyARIsAD-ILeA3j3ngj7WrBDKMJn00P-REHR5Zcfhc0RrgKzhk5MahGJjuHfy0eNsaAsTAEALw_wcB">
                    <img src="https://cdn.dooca.store/153486/products/225-tesla-1_1600x1600+fill_ffffff.jpg?v=1727965003" alt="" >
                    <p class="paragrafo">Tênis Tesla Hertz <br> R$ 359,90</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.teslaskate.com.br/tenis-tesla-flow-black-white">
                    <img src="https://cdn.dooca.store/153486/products/imagem-do-whatsapp-de-2025-06-04-as-082120-9d79273b_1600x1600+fill_ffffff.jpg?v=1749037209" alt="" >
                    <p class="paragrafo">Tênis Tesla Flow <br> R$ 299,90</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.teslaskate.com.br/tenis-tesla-coil-black-reflect">
                    <img src="https://cdn.dooca.store/153486/products/061-tesla_1600x1600+fill_ffffff.jpg?v=1717669528&webp=0" alt="">
                    <p class="paragrafo">Tênis Tesla Coil <br> R$ 399,90</p>
                </a>
            </div>

            <div class="conteudo">
                <a href="https://www.teslaskate.com.br/tenis-tesla-fusion-bw-pink">
                    <img src="https://cdn.dooca.store/153486/products/100-tesla-1_1600x1600+fill_ffffff.jpg?v=1719573769" alt="" >
                    <p class="paragrafo">Tênis Tesla Fusion <br> R$ 311,92</p>
                </a>
            </div>
        </div>
<!--TESLA--> 



        <!-- todo conteudo PUMA|ADIAS|NIKE|TESLA  -->
        <div class="container-conteudo">          
            <div class="conteudo1">
                <img src="https://static.vecteezy.com/ti/vetor-gratis/p1/10994433-puma-logotipo-nome-simbolo-branco-design-de-roupas-icone-abstrato-futebol-ilustracaoial-com-fundo-preto-gratis-vetor.jpg" alt="" >
            </div>

            <div class="conteudo1">
                <img src="https://i.pinimg.com/originals/f9/c5/33/f9c53354567c16d3ee75aff62ff5afc5.jpg" alt="" >
            </div>

            <div class="conteudo1">
                <img src="https://static.vecteezy.com/ti/vetor-gratis/p1/10994236-nike-logotipo-branco-com-nome-design-de-roupas-icone-abstrato-futebol-ilustracaoial-com-fundo-preto-gratis-vetor.jpg" alt="">
            </div>

            <div class="conteudo1">
                <img src="https://static.vecteezy.com/ti/vetor-gratis/p1/20927419-tesla-marca-logotipo-carro-simbolo-com-nome-branco-projeto-eua-automovel-ilustracao-com-preto-fundo-gratis-vetor.jpg" alt="" >
            </div>
        </div>
        <!-- todo conteudo PUMA|ADIAS|NIKE|TESLA  -->

        



    <footer class="footer">
        @DireitosReservados-2025
    </footer>

<!--slider-->

    <script>
        let slideIndex = 0;
        showSlides(slideIndex);

        function plusSlides(n) {
        showSlides(slideIndex += n);
        }

        function currentSlide(n) {
        showSlides(slideIndex = n);
        }

        function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        if (n > slides.length) {slideIndex = 0}    
        if (n < 0) {slideIndex = slides.length}
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";  
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}  
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex-1].style.display = "block";  
        dots[slideIndex-1].className += " active";
        setTimeout(showSlides, 6000);
        }
    </script>

<!--fim slider-->

</body>
</html>