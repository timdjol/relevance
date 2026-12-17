<footer>

    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 footer-item">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo2.svg" class="logo" alt="">
                    <p>Консалтинговая компания</p>
                    <p>&copy; 2015 - <?= date('Y') ?> «Релеванс»</p>
                    <p>Все права защищены</p>
                </div>
                <div class="col-lg-3 d-xl-block d-lg-block d-none"></div>
                <div class="col-lg-3 col-md-4 footer-item">
                    <h3>Быстрые ссылки</h3>
                    <?php wp_nav_menu(array('theme_location' => 'footer-menu', 'container' => false,)); ?>
                </div>
                <div class="col-lg-3 col-md-4 footer-item">
                    <h3>Контакты</h3>
                    <ul>
                        <li><a href="tel:<?php the_field('phone', 'option'); ?>"><?php the_field('phone', 'option'); ?></a></li>
                        <li><a href="tel:<?php the_field('phone2', 'option'); ?>"><?php the_field('phone2', 'option'); ?></a></li>
                        <li><a href="tel:<?php the_field('phone3', 'option'); ?>"><?php the_field('phone3', 'option'); ?></a></li>
                        <li><a href="maito:<?php the_field('email', 'option'); ?>"><?php the_field('email', 'option'); ?></a></li>
                        <li><a href="https://2gis.kg/bishkek/firm/70000001051597883" target="_blank"><?php the_field('address', 'option'); ?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="hidden">
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <div class="form-wrap">
        <form class="form-callback" id="callback" method="post" action="https://relevance.kg/wp-content/themes/relevance/mailer/sendhome.php">
            <div class="success">
                <p>Мы свяжемся с вами в <br> ближайшее время</p>
            </div>
            <div class="form-group">
                <input type="text" name="name" placeholder="Имя" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <input type="text" name="phone" id="phone2" required>
                <div id="output" class="output"></div>
            </div>
            <div class="form-group">
                <select name="service">
                    <option value="">Тип услуги</option>
                    <option value="Регистрация ОсОО, ИП">Регистрация ОсОО, ИП</option>
                    <option value="Бухгалтерское сопровождение">Бухгалтерское сопровождение</option>
                    <option value="Налоговая консультация">Налоговая консультация</option>
                    <option value="Консультационные услуги">Консультационные услуги</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" name="message" placeholder="Ваше сообщение">
            </div>
            <div class="form-group">
                        <div class="g-recaptcha" data-sitekey="6LfapBMsAAAAAIrtTQCTW5eHHBmPr7zmGelM1Fa4"></div>
                    	<span id="captcha_error" class="text-danger"></span>
                    </div>
            <button class="more" id="send">Заказать обратный звонок</button>
            <div class="wrap">
                <div class="img-wrap">
                    <img src="<?php the_field('photo', 42) ?>" alt="">
                </div>
                <div class="text-wrap">
                    <h5><?php the_field('name', 42) ?></h5>
                    <div class="position"><?php the_field('position', 42) ?></div>
                    <a href="tel:<?php the_field('phone', 42) ?>"><?php the_field('phone', 42) ?></a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="call-button">
    <div class="pulse">
        <div class="bloc"></div>
        <div class="anim-phone"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/mes.svg"></div>
        <div class="text">Связаться</div>
        <div class="soc-list">
            <ul>
                <li><a rel="nofollow" href="tel:<?php the_field('phone', 'option'); ?>" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/phonew.svg" alt=""></a></li>
                <li><a rel="nofollow" href="https://wa.me/<?php the_field('whatsapp', 'option'); ?>" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/whatsapp.svg" alt=""></a></li>
                <li class="d-xl-inline-block d-lg-inline-block d-none"><a rel="nofollow" href="https://t.me/<?php the_field('telegram', 'option'); ?>" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/telegram.svg" alt=""></a></li>
                <li class="d-xl-none d-lg-none d-inline-block"><a rel="nofollow" href="https://t.me/<?php the_field('telegram', 'option'); ?>" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/telegram.svg" alt=""></a></li>
                <li><a rel="nofollow" href="<?php the_field('max', 'option'); ?>" target="_blank"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/max.svg" alt=""></a></li>
                <li><a rel="nofollow" href="#" class="btn-close"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/close.svg" class="close" alt=""></a></li>
            </ul>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>

</html>