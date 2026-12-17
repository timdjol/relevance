<?php get_template_part('headsingle'); ?>

<style>
    .form-call .success{
            background-color: #073f5a;
    color: #fff;
    text-align: center;
    padding: 40px 0 20px;
    position: absolute;
    z-index: 2;
    left: 0;
    width: 100%;
    height: 100%;
    -webkit-border-radius: 10px;
    -moz-border-radius: 10px;
    border-radius: 10px;
    opacity: 0;
    -webkit-transition: all .3s ease;
    -o-transition: all .3s ease;
    transition: all .3s ease;
    visibility: hidden;
    top: 0;
    font-size: 20px;
    }
    form.form-call .success.active {
    opacity: 1;
    visibility: visible;
    -webkit-transform: translateY(0);
    -ms-transform: translateY(0);
    transform: translateY(0);
    z-index: 10
}

form.form-call .success p {
    text-transform: uppercase;
    text-align: center;
    font-size: 24px;
    padding-top: 20px;
    color: #fff;
    position: absolute;
    top: 50%;
    margin-top: -50px;
    width: 100%
}
form.form-call .success p::after{
    display: none;
}

</style>

<div class="main">
	<div class="container">
		<div class="row">
			<div class="col-md-7">
				<h1 data-aos="fade-up" data-aos-duration="2000">
					<?php the_title() ?>
				</h1>
				<ul class="buttons" data-aos="fade-up" data-aos-duration="2000">
					<li><a href="#callback" class="btn scrollto">Оставить заявку</a></li>
					<li><a href="<?php the_field('btn_link', 'option') ?>" class="btn"><?php the_field('btn_name', 'option') ?></a></li>
				</ul>
			</div>
			<div class="col-md-5">
				<?php the_post_thumbnail() ?>
			</div>
		</div>
	</div>
</div>


<div class="page newspage single" style="padding-bottom: 90px;">
	<div class="container">
		<div class="row">
			<div class="col-md-1">
				<img src="<?php the_field('icon') ?>">
			</div>
			<div class="col-md-10">
				<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
						<?php the_content(); ?>
					<?php endwhile; ?>
				<?php else : ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<div class="step hiden">
	<div class="container">
		<div class="row">
			<div class="col-lg-10 offset-lg-1 col-md-12">
				<?php
				$i=0;
				if (have_rows('vantage')) :
                	echo '<h2>Преимущества</h2>';
					while (have_rows('vantage')) : the_row(); $i++; ?>
						<div class="step-item">
							<div class="num" data-aos="fade-up" data-aos-duration="2000"><?= $i ?></div>
							<button class="accordion"><?php the_sub_field('title'); ?></button>
							<div class="accordion-content">
								<div>
									<div><?php the_sub_field('descr'); ?></div>
								</div>
							</div>
						</div>
				<?php endwhile;
				endif; ?>
			</div>
		</div>
	</div>
</div>
</div>

<script>
	const accordionBtns = document.querySelectorAll(".accordion");

	accordionBtns.forEach((accordion) => {
		accordion.onclick = function() {
			this.classList.toggle("is-open");

			let content = this.nextElementSibling;
			//console.log(content);

			if (content.style.maxHeight) {
				//this is if the accordion is open
				content.style.maxHeight = null;
			} else {
				//if the accordion is currently closed
				content.style.maxHeight = content.scrollHeight + "px";
				//console.log(content.style.maxHeight);
			}
		};
	});
</script>

<div class="contacts scontacts" id="contacts">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-md-12 order-lg-1 order-md-2 order-2">
				<h3>Остались вопросы?</h3>
				<p>Напишите нам!</p>
				<form class="form-call" method="post" action="https://relevance.kg/wp-content/themes/relevance/mailer/sendcall.php">
					<div class="success">
					    <p>Мы свяжемся с вами в <br> ближайшее время</p>
					    <!-- <div class="btn-wrap">
					        <a href="https://relevance.kg" class="more">Вернуться на главную</a>
					    </div> -->
					</div>
					<div class="form-group">
						<input type="text" name="name" placeholder="Ваше имя*" required="">
					</div>
					<div class="form-group">
						<input type="text" name="phone" id="phone" placeholder="Ваш номер телефона*" required="">
						<div id="output" class="output"></div>
					</div>
					<div class="form-group">
                        <div class="g-recaptcha" data-sitekey="6LfapBMsAAAAAIrtTQCTW5eHHBmPr7zmGelM1Fa4"></div>
                    	<span id="captcha_error" class="text-danger"></span>
                    </div>
					<div class="btn-wrap">
						<button class="btn" id="send">Оставить заявку</button>
						<!-- <div class="descr">Мы свяжемся с вами в ближайшее время</div> -->
					</div>
				</form>
			</div>

			<div class="col-lg-6 col-md-12 order-lg-2 order-md-1 order-1">
				<div class="map" data-aos="fade-right" data-aos-duration="2000">
					<a class="dg-widget-link" href="http://2gis.kg/bishkek/firm/70000001051597883/center/74.60538625717165,42.85976544162304/zoom/16?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=bigMap">Посмотреть на карте Бишкека</a><div class="dg-widget-link"><a href="http://2gis.kg/bishkek/firm/70000001051597883/photos/70000001051597883/center/74.60538625717165,42.85976544162304/zoom/17?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=photos">Фотографии компании</a></div><div class="dg-widget-link"><a href="http://2gis.kg/bishkek/center/74.605386,42.858893/zoom/16/routeTab/rsType/bus/to/74.605386,42.858893╎Relevance consulting company, консалтинговая компания?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=route">Найти проезд до Relevance consulting company, консалтинговая компания</a></div><script charset="utf-8" src="https://widgets.2gis.com/js/DGWidgetLoader.js"></script><script charset="utf-8">new DGWidgetLoader({"width":640,"height":450,"borderColor":"#a3a3a3","pos":{"lat":42.85976544162304,"lon":74.60538625717165,"zoom":16},"opt":{"city":"bishkek"},"org":[{"id":"70000001051597883"}]});</script><noscript style="color:#c00;font-size:16px;font-weight:bold;">Виджет карты использует JavaScript. Включите его в настройках вашего браузера.</noscript>
				</div>

			</div>

		</div>
	</div>
</div>


<?php get_footer(); ?>