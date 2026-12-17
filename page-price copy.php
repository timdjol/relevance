<?php

/***
 *Template name: Стоимость услуг
 */
get_header(); ?>

<div class="page pagetitle">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="breadcrumbs">
                    <ul>
                        <li><a href="<?php echo get_home_url(); ?>">Главная</a></li>
                        <li><?php the_title(); ?></li>
                    </ul>
                </div>
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="page calc">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h3>Выберите тариф</h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="calc-item">
                    <h4>Тариф «Базовый»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select id="system">
                            <option value="usn_services">УСН (услуги, работы)</option>
                            <option value="usn_goods">УСН (товары, производство)</option>
                            <option value="osn_services">ОСН (услуги, работы)</option>
                            <option value="osn_goods">ОСН (товары, производство)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select id="employees">
                            <?php
                            if (have_rows('employees')) :
                                while (have_rows('employees')) : the_row(); ?>
                                    <option value="<?php the_sub_field('value'); ?>"><?php the_sub_field('value'); ?></option>
                            <?php endwhile;
                            endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select id="operations">
                            <?php
                            if (have_rows('operations')) :
                                while (have_rows('operations')) : the_row(); ?>
                                    <option value="<?php the_sub_field('value'); ?>"><?php the_sub_field('value'); ?></option>
                            <?php endwhile;
                            endif; ?>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div id="result" class="result"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="calc-item">
                    <h4>Тариф «Стандарт»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select id="system">
                            <option value="usn_services">УСН (услуги, работы)</option>
                            <option value="usn_goods">УСН (товары, производство)</option>
                            <option value="osn_services">ОСН (услуги, работы)</option>
                            <option value="osn_goods">ОСН (товары, производство)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select id="employees">
                            <?php
                            if (have_rows('employees')) :
                                while (have_rows('employees')) : the_row(); ?>
                                    <option value="<?php the_sub_field('value'); ?>"><?php the_sub_field('value'); ?></option>
                            <?php endwhile;
                            endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select id="operations">
                            <?php
                            if (have_rows('operations')) :
                                while (have_rows('operations')) : the_row(); ?>
                                    <option value="<?php the_sub_field('value'); ?>"><?php the_sub_field('value'); ?></option>
                            <?php endwhile;
                            endif; ?>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div id="result" class="result"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="calc-item premium">
                    <h4>Тариф «Премиум»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select id="system2">
                            <option value="usn_services2">УСН (услуги, работы)</option>
                            <option value="usn_goods2">УСН (товары, производство)</option>
                            <option value="osn_services2">ОСН (услуги, работы)</option>
                            <option value="osn_goods2">ОСН (товары, производство)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select id="employees2">
                            <option value="1">1</option>
                            <option value="2-4">2-4</option>
                            <option value="5-10">5-10</option>
                            <option value="11-30">11-30</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select id="operations2">
                            <option value="1-5">1-5</option>
                            <option value="6-15">6-15</option>
                            <option value="16-30">16-30</option>
                            <option value="31-45">31-45</option>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div id="result2" class="result"></div>
                    </div>
                </div>
            </div>


            <script>
                const prices = {
                    usn_services: {
                        <?php
                            if (have_rows('usn_serv')) :
                                while (have_rows('usn_serv')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    usn_goods: {
                        <?php
                            if (have_rows('usn_good')) :
                                while (have_rows('usn_good')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    osn_services: {
                        <?php
                            if (have_rows('osn_serv')) :
                                while (have_rows('osn_serv')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    osn_goods: {
                        <?php
                            if (have_rows('osn_good')) :
                                while (have_rows('osn_good')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                };

                const system = document.getElementById("system");
                const employees = document.getElementById("employees");
                const operations = document.getElementById("operations");
                const result = document.getElementById("result");
                
                function animateValueWithText(el, start, end, duration, suffix = '') {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        el.textContent = `${value}${suffix}`;
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

function calculatePrice() {
    const sys = system.value;
    const emp = employees.value;
    const ops = operations.value;

    const price = prices[sys]?.[ops]?.[emp];
    const current = parseInt(result.textContent) || 0;

    if (price != null) {
        animateValueWithText(result, current, price, 1000, ' сом');
    } else {
        result.textContent = 'Нет данных';
    }
}



                system.addEventListener("change", calculatePrice);
                employees.addEventListener("change", calculatePrice);
                operations.addEventListener("change", calculatePrice);

                calculatePrice();


                const prices2 = {
                    usn_services2: {
                        <?php
                            if (have_rows('usn_serv2')) :
                                while (have_rows('usn_serv2')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    usn_goods2: {
                        <?php
                            if (have_rows('usn_good2')) :
                                while (have_rows('usn_good2')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    osn_services2: {
                        <?php
                            if (have_rows('osn_serv2')) :
                                while (have_rows('osn_serv2')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                    osn_goods2: {
                        <?php
                            if (have_rows('osn_good2')) :
                                while (have_rows('osn_good2')) : the_row(); ?>
                                    "<?php the_sub_field('value')?>": {
                                        <?php
                                        if (have_rows('oper')) :
                                            while (have_rows('oper')) : the_row(); ?>
                                            "<?php the_sub_field('count')?>": <?php the_sub_field('price')?>,
                                        <?php endwhile;
                                        endif; ?>
                                    },
                            <?php endwhile;
                            endif; ?>
                    },
                };

                const system2 = document.getElementById("system2");
                const employees2 = document.getElementById("employees2");
                const operations2 = document.getElementById("operations2");
                const result2 = document.getElementById("result2");
                
              

function calculatePrice2() {
    const sys2 = system2.value;
    const emp2 = employees2.value;
    const ops2 = operations2.value;

    const price2 = prices2[sys2]?.[ops2]?.[emp2];
    const current = parseInt(result2.textContent) || 0;

    if (price2 != null) {
        animateValueWithText(result2, current, price2, 1000, ' сом');
    } else {
        result2.textContent = 'Нет данных';
    }
}


                system2.addEventListener("change", calculatePrice2);
                employees2.addEventListener("change", calculatePrice2);
                operations2.addEventListener("change", calculatePrice2);

                calculatePrice2();
            </script>

        </div>
    </div>
</div>

<div class="tariff">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2><?php the_field('price-title') ?></h2>
                <div class="descr"><?php the_field('price-descr') ?></div>
            </div>
        </div>
        <div class="row">
            <?php
            $i = 0;
            if (have_rows('plans')) :
                while (have_rows('plans')) : the_row();
                    $i++; ?>
                    <div class="col-md-4">
                        <?php if ($i == 2) : ?>
                            <div class="tariff-item" style="background-color: #e9e9e9">
                                <?php elseif ($i == 3) : ?>
                            <div class="tariff-item premium">
                            <?php else : ?>
                                <div class="tariff-item">
                                <?php endif ?>
                                <div class="label">тариф</div>
                                <h4><?php the_sub_field('title') ?></h4>
                                <ul>
                                    <?php
                                    if (have_rows('line')) :
                                        while (have_rows('line')) : the_row(); ?>
                                            <li><?php the_sub_field('line') ?></li>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                    <?php
                                    if (have_rows('linet')) :
                                        while (have_rows('linet')) : the_row(); ?>
                                            <li class="lineth"><?php the_sub_field('line') ?></li>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </ul>
                                <div class="btn-wrap">
                                    <a href="https://wa.me/<?php the_field('whatsapp', 'option'); ?>" target="whatsapp" class="more">Воспользоваться</a>
                                </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    </div>
        </div>
    </div>

    <div class="callback">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2>У вас остались вопросы?</h2>
                    <div class="descr">Свяжитесь с нами и наши специалисты вам помогут определиться с тарифом и сделать правильный выбор, оптимальный для вашего бизнеса и бюджета</div>
                    <div class="btn-wrap">
                        <a href="https://wa.me/996777542100" target="_blank" class="more">Получить консультацию</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .fixedhead.fixed {
            display: none !important;
        }
    </style>

    <?php get_template_part('foot'); ?>