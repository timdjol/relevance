<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<!-- header -->
	<!-- <base href="/"> -->
	<title><?php bloginfo('name'); ?>|<?php wp_title("", true); ?></title>


	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Template Basic Images Start -->

	<link rel="icon" href="<?php echo get_stylesheet_directory_uri(); ?>/img/favicon1.png">
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_stylesheet_directory_uri(); ?>/img/favicon1.png">
	<!-- Template Basic Images End -->
	<!-- Custom Browsers Color Start -->
	<meta name="theme-color" content="#000">
	<!-- Custom Browsers Color End -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,500;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
	<meta name="yandex-verification" content="34263245c41819d0" />
	<script>
var yaParams = {ip_adress: "<? echo $_SERVER['REMOTE_ADDR'];?>"};
</script>
	<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(91083999, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true,
	    params:window.yaParams
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/91083999" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
		<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-NCCG30LHB9"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-NCCG30LHB9');
</script>
</head>

<body>
    
    <header class="is_page" style="background-image: url(<?php the_field('mainimage', 42); ?>);">
	    <div class="overlay" style="background-color: rgba(0,0,0,.<?php the_field('maincolor', 42); ?>);"></div>

		<div class="top-head head d-xl-block d-lg-block d-md-block d-none">
			<div class="container">
				<div class="row">
					<div class="col-md-3 col-10">
						<a href="<?php echo get_home_url(); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo2.svg" alt=""></a>
					</div>
					<div class="col-md-9 col-2">
						<ul class="cont">
							<li><a href="tel:<?php the_field('phone', 'option'); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phonew.svg" alt=""> <?php the_field('phone', 'option'); ?></a></li>
							<li><a href="mailto:<?php the_field('email', 'option'); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/emailw.svg" alt=""> <?php the_field('email', 'option'); ?></a></li>
						</ul>
                        <div class="btn-wrap">
							<a href="#callback">связаться с нами</a>
						</div>
                        <nav>
							<a href="#" class="toggle-mnu"><span></span></a>
							<?php wp_nav_menu(array('theme_location' => 'main-menu', 'container' => false, 'menu_class'    => 'menu',)); ?>
						</nav>
					</div>
				</div>
				<div class="row">
					<div class="col-md-8 offset-md-2 headtext">
						<h1 data-aos="fade-up" data-aos-duration="2000">Бухгалтерское и юридическое сопровождение бизнеса в Кыргызстане</h1>
						<ul class="buttons" data-aos="fade-up" data-aos-duration="2000">
							<li><a href="<?php echo get_home_url(); ?>#service" class="btn scrollto">Наши услуги</a></li>
							<li><a href="<?php echo get_home_url(); ?>#about" class="btn scrollto">О нас</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div class="head mobhead d-xl-none d-lg-none d-md-none d-block">
			<div class="container">
				<div class="row">
					<div class="col-md-3 col-10">
						<a href="<?php echo get_home_url(); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo2.svg" alt=""></a>
					</div>
					<div class="col-md-9 col-2">
						<nav>
							<a href="#" class="toggle-mnu d-xl-none d-lg-none"><span></span></a>
							<ul class="menu">
								<a href="<?php echo get_home_url(); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logoform2.svg" alt=""></a>
								<li><a href="<?php echo get_home_url(); ?>">Главная</a></li>
                                <li><a href="https://relevance.kg/category/uslugi/autsorsing-buhgalterskogo-ucheta/">Аутсорсинг бухгалтерского учета</a></li>
<li><a href="https://relevance.kg/category/uslugi/nalogovoe-soprovozhdenie/">Налоговое сопровождение</a></li>
<li><a href="https://relevance.kg/category/uslugi/audit/">Аудит</a></li>
<li><a href="https://relevance.kg/category/uslugi/yuridicheskoe-soprovozhdenie/">Юридическое сопровождение</a></li>
<li><a href="https://relevance.kg/category/uslugi/konsalting/">Консалтинг</a></li>
<li><a href="https://relevance.kg/category/uslugi/podgotovka-finansovoj-otchetnosti-msfo/">Подготовка финансовой отчетности (МСФО)</a></li>
<li><a href="https://relevance.kg/stoimost-uslug/">Стоимость услуг</a></li>
                                
								<li><a href="<?php echo get_home_url(); ?>/kontakty">Контакты</a></li>
								<li class="phone"><a href="tel:+996 777 54 21 00"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phone.svg" alt=""> +996 777 54 21 00   Налоговый консультант</a></li>
								<li class="phone"><a href="tel:+996 701 00 04 10"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phone.svg" alt=""> +996 701 00 04 10   Специалист по регистрации компаний</a></li>
								<li><a href="mailto:<?php the_field('email', 'option'); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/email.svg" alt=""> <?php the_field('email', 'option'); ?></a></li>
							</ul>
						</nav>
					</div>
				</div>
				<div class="row">
					<div class="col-md-8 offset-md-2 headtext">
						<h1 data-aos="fade-up" data-aos-duration="2000">Бухгалтерские, юридические услуги для вашего бизнеса</h1>
						<ul class="buttons">
							<li><a href="#service" class="btn scrollto">Наши услуги</a></li>
							<li><a href="#about" class="btn scrollto">О нас</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</header>