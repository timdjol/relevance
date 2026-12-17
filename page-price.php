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
                <div class="calc-item" data-tariff="basic">
                    <h4>Тариф «Базовый»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select class="tax">
                            <option value="usn">Упрощенная система налогообложения</option>
                            <option value="osn">Общий налоговый режим</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select name="" disabled id="">
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select name="" disabled id="">
                            <option value="до 5">до 5</option>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div class="result price">от <span>6000</span> сом</div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="calc-item" data-tariff="standard">
                    <h4>Тариф «Стандарт»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select class="tax">
                            <option value="usn">Упрощенная система налогообложения</option>
                            <option value="osn">Общий налоговый режим</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select name="" disabled id="">
                            <option value="до 5">до 5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select name="" disabled id="">
                            <option value="до 20">до 20</option>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div id="result" class="price result">от <span>15000</span> сом</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="calc-item premium" data-tariff="premium">
                    <h4>Тариф «Премиум»</h4>
                    <div class="form-group">
                        <label>Система налогообложения:</label>
                        <select class="tax">
                            <option value="usn">Упрощенная система налогообложения</option>
                            <option value="osn">Общий налоговый режим</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество сотрудников:</label>
                        <select name="" disabled id="">
                            <option value="до 20">до 20</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Количество операций:</label>
                        <select name="" disabled id="">
                            <option value="до 50">до 50</option>
                        </select>
                    </div>
                    <div class="form-group price-wrap">
                        <label for="">Стоимость обслуживания</label>
                        <div id="result2" class="price result">от <span>30000</span> сом</div>
                    </div>
                </div>
            </div>


            <script>
	const prices = {
    basic:   { usn: 6000,  osn: 10000, operations: 5,  employees: 1 },
    standard:{ usn: 15000, osn: 20000, operations: 20, employees: 5 },
    premium: { usn: 30000, osn: 40000, operations: 50, employees: 20 }
};

function updateTariff(tariffCard) {
    const tariffKey = tariffCard.dataset.tariff;
    const tar = prices[tariffKey];

    const tax = tariffCard.querySelector(".tax").value;

    let price = tar[tax];
    let extra = 0;

   
    tariffCard.querySelector(".price span").textContent = price + extra;
}

// Обновление всех карточек
document.querySelectorAll(".calc-item").forEach(card => {
    card.querySelectorAll("input, select").forEach(el =>
        el.addEventListener("input", () => updateTariff(card))
    );
    updateTariff(card);
});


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
                        <a href="https://wa.me/996555542100" target="_blank" class="more">Получить консультацию</a>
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