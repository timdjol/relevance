<?php

/***
 *Template name: Главная
 */
get_template_part('head'); ?>

<div class="advantages">
    <div class="container">
        <div class="row">
            <?php
            if (have_rows('adv')) :
                while (have_rows('adv')) : the_row(); ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="advantages-item" data-aos="zoom-in" data-aos-duration="2000">
                            <img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
                            <h4><?php the_sub_field('title'); ?></h4>
                            <p><?php the_sub_field('descr'); ?></p>
                        </div>
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<div class="homeservice" id="service">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 data-aos="fade-up" data-aos-duration="2000">Наши услуги</h2>
            </div>
        </div>
        <div class="row">
            <?php
            if (have_rows('services')) :
                while (have_rows('services')) : the_row(); ?>
                    <div class="col-lg-4 col-md-6">
                        <!-- <a href="<?php the_sub_field('link'); ?>"> -->
                            <div class="homeservice-item" data-aos="zoom-in" data-aos-duration="2000">
                                <img src="<?php the_sub_field('image'); ?>" alt="<?php the_sub_field('title'); ?>">
                                <h4><?php the_sub_field('title'); ?></h4>
                                <?php the_sub_field('descr'); ?>
                                <!-- <div class="btn-wrap">
                                    <a href="<?php the_sub_field('link'); ?>" class="more">Подробнее</a>
                                </div> -->
                            </div>
                        <!-- </a> -->
                    </div>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>

<div class="homeabout" id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 data-aos="fade-up" data-aos-duration="2000">О нас</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-7 col-md-12">
                <div class="leftside" data-aos="fade-left" data-aos-duration="2000">
                    <?php the_field('about-descr1'); ?>
                </div>
            </div>
            <div class="col-lg-5 col-md-12">
                <div class="rightside" data-aos="fade-right" data-aos-duration="2000">
                    <?php the_field('about-descr2'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="team">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Наша команда</h2>
            </div>
        </div>
        <div class="row">
            <?php
            if (have_rows('team')) :
                while (have_rows('team')) : the_row(); ?>
                    <?php if (get_sub_field('name')) : ?>
                        <div class="col-lg-3 col-md-4" style="margin-bottom: 40px">
                            <div class="team-item">
                                <img src="<?php the_sub_field('image'); ?>" alt="">
                                <div class="text-wrap">
                                    <h5><?php the_sub_field('name'); ?></h5>
                                    <div class="position"><?php the_sub_field('position'); ?></div>
                                    <div class="descr"><?php the_sub_field('descr'); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class="col-lg-3 col-md-4">
                            <div class="team-item">
                                <img src="<?php the_sub_field('image'); ?>" class="center" alt="">

                            </div>
                        </div>
                    <?php endif ?>
            <?php endwhile;
            endif; ?>
        </div>
    </div>
</div>
</div>




<div class="partners" id="partners">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-md-12">
                <h2 data-aos="fade-up" data-aos-duration="2000">Наши партнеры</h2>
                <?php the_field('partners-descr'); ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-10 offset-lg-1 col-md-12">
                <div class="owl-carousel owl-partners">
                    <?php
                    if (have_rows('partners')) :
                        while (have_rows('partners')) : the_row(); ?>
                            <div class="partners-item">
                                <?php if(get_sub_field('link')) :?>
                                   
                                        <a href="<?php the_sub_field('link'); ?>" target="_blank">
                                            <div class="img" style="background-image: url(<?php the_sub_field('image'); ?>)"></div>
                                        </a>
                                    
                                <?php else : ?>
                                    <div  class="img" style="background-image: url(<?php the_sub_field('image'); ?>)"></div>
                                <?php endif; ?>
                                <?php if(get_sub_field('link2')) :?>
                                    
                                        <a href="<?php the_sub_field('link2'); ?>" target="_blank">
                                            <div class="img" style="background-image: url(<?php the_sub_field('image2'); ?>)"></div>
                                        </a>
                                    
                                <?php else : ?>
                                    <div class="img" style="background-image: url(<?php the_sub_field('image2'); ?>)"></div>
                                <?php endif; ?>
                               
                            </div>
                    <?php endwhile;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .team {
        padding: 60px 0;
    }

    .team-item {
        position: relative;
        margin-top: 40px;
    }

    .team-item img {
        position: absolute;
        width: 100px;
        height: 100px;
        border-radius: 100%;
        object-fit: cover;
        object-position: top;
    }

    .team-item img.center {
        position: relative;
        display: block;
        margin: 0 auto;
        width: 150px;
        height: 150px;
    }

    .team-item .text-wrap {
        padding-left: 110px;
    }

    .team-item .position {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .team-item .descr {
        font-size: 12px;
    }

.partners-item .img {
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    width: 100%;
    height: 150px;
    margin-bottom: 40px;
}
</style>

<!-- <div class="docs">
    <div class="container">
        <div class="row gallery">
            <div class="col-md-12">
                <h2><?php the_field('cert-title') ?></h2>
                <div class="owl-carousel owl-partners">
                    <?php
                    if (have_rows('cert')) :
                        while (have_rows('cert')) : the_row(); ?>
                            <div class="docs-item">
                                <a href="<?php the_sub_field('image'); ?>"><img src="<?php the_sub_field('image'); ?>" alt=""></a>
                            </div>
                    <?php endwhile;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div> -->

<div class="reviews">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Отзывы клиентов</h2>
                <div class="owl-carousel owl-reviews">
                    <?php
                    if (have_rows('reviews')) :
                        while (have_rows('reviews')) : the_row(); ?>
                            <div class="reviews-item">
                        <div class="text-wrap">
                            <div class="name"><?php the_sub_field('title'); ?></div>
                            <div class="date"><?php the_sub_field('date'); ?></div>
                            <div class="rate">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/rate.svg" alt="">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/rate.svg" alt="">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/rate.svg" alt="">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/rate.svg" alt="">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/rate.svg" alt="">
                            </div>
                            <div class="descr">
                                <?php the_sub_field('descr'); ?>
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

<div class="contacts">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 data-aos="fade-up" data-aos-duration="2000">Контакты</h2>
                <p>Вы можете написать или позвонить нам.</p>
                <p>Мы с радостью ответим на любые ваши вопросы.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-5 col-md-12">
                <div class="contacts-item email" data-aos="fade-left" data-aos-duration="2000">
                    <h3>Почта</h3>
                    <a href="mailto:<?php the_field('email', 'option'); ?>"><?php the_field('email', 'option'); ?></a>
                </div>
                <div class="contacts-item phone" data-aos="fade-left" data-aos-duration="2000">
                    <h3>Телефон</h3>
                    <ul>
                        <?php
                        $phone1 = get_field('phone', 'option');
                        $phone2 = get_field('phone2', 'option');
                        $phone3 = get_field('phone3', 'option');
                        $whatsapp = get_field('whatsapp', 'option');
                        if ($phone1) {
                            echo '<li><a href="tel:' . $phone1 . '">' . $phone1 . ' <a href="https://wa.me/' . $whatsapp . '"><img src="' . get_stylesheet_directory_uri() . '/img/whatsappb.svg" alt=""></a></a></li>';
                        }
                        if ($phone2) {
                            echo '<li><a href="tel:' . $phone2 . '">' . $phone2 . ' <img src="' . get_stylesheet_directory_uri() . '/img/phone.svg" alt=""></a></a></li>';
                        }
                        if ($phone3) {
                            echo '<li><a href="tel:' . $phone3 . '">' . $phone3 . ' <img src="' . get_stylesheet_directory_uri() . '/img/phone.svg" alt=""></a></a></li>';
                        }
                        ?>
                    </ul>
                </div>
                <div class="contacts-item graph" data-aos="fade-left" data-aos-duration="2000">
                    <h3>Режим работы</h3>
                    <div class="descr"><?php the_field('graph', 'option'); ?></div>
                </div>
                <div class="contacts-item address" data-aos="fade-left" data-aos-duration="2000">
                    <h3>Наш адрес</h3>
                    <div class="descr"><a target="_blank" href="https://2gis.kg/bishkek/firm/70000001051597883/center/74.5782%2C42.8787/zoom/17.9897"><?php the_field('address', 'option'); ?></a></div>
                    <!-- <div class="btn-wrap">
						<a href="" class="more">Показать на карте</a>
					</div> -->
                </div>
            </div>
            <div class="col-lg-7 col-md-12">
                <div class="map" data-aos="fade-right" data-aos-duration="2000">
                    <!-- <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3Afd06debd86542c9ae9bbcfb73d461b9ce230f9a0389486a70f33d8d3f57b98c2&amp;source=constructor" width="100%" height="450" frameborder="0"></iframe> -->
                    <a class="dg-widget-link" href="http://2gis.kg/bishkek/firm/70000001051597883/center/74.60538625717165,42.85976544162304/zoom/16?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=bigMap">Посмотреть на карте Бишкека</a><div class="dg-widget-link"><a href="http://2gis.kg/bishkek/firm/70000001051597883/photos/70000001051597883/center/74.60538625717165,42.85976544162304/zoom/17?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=photos">Фотографии компании</a></div><div class="dg-widget-link"><a href="http://2gis.kg/bishkek/center/74.605386,42.858893/zoom/16/routeTab/rsType/bus/to/74.605386,42.858893╎Relevance consulting company, консалтинговая компания?utm_medium=widget-source&utm_campaign=firmsonmap&utm_source=route">Найти проезд до Relevance consulting company, консалтинговая компания</a></div><script charset="utf-8" src="https://widgets.2gis.com/js/DGWidgetLoader.js"></script><script charset="utf-8">new DGWidgetLoader({"width":640,"height":450,"borderColor":"#a3a3a3","pos":{"lat":42.85976544162304,"lon":74.60538625717165,"zoom":16},"opt":{"city":"bishkek"},"org":[{"id":"70000001051597883"}]});</script><noscript style="color:#c00;font-size:16px;font-weight:bold;">Виджет карты использует JavaScript. Включите его в настройках вашего браузера.</noscript>
                </div>
            </div>
        </div>
    </div>
</div>


<?php get_footer(); ?>