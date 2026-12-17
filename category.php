<?php get_header(); ?>

<div class="page pagetitle blogtitle">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="breadcrumbs">
					<ul>
						<li><a href="<?php echo get_home_url(); ?>">Главная</a></li>
						<li>
							<?php single_cat_title(); ?>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="homeservice service">
	<div class="container">
    	<div class="row">
        	<div class="col-md-12">
            	<h1><?php single_cat_title(); ?></h1>
            </div>
        </div>
		<div class="row">
			<?php
			if (have_posts()) : while (have_posts()) : the_post(); ?>
			<div class="col-lg-6 col-md-12">
				<div class="homeservice-item" data-aos="zoom-in" data-aos-duration="2000">
                <img src="<?php the_field('icon')?>">
					<h4>
						<?php the_title(); ?>
					</h4>
					<div class="btn-wrap">
						<a href="<?php the_permalink(); ?>" class="more">Подробнее</a>
					</div>
				</div>
			</div>
			<?php
			endwhile; ?>
			<!-- post navigation -->
		<?php else : ?>
			<h4 style="margin-top: 90px; text-align: center;">Услуги не найдены</h4>
		<?php endif; ?>
		</div>
	</div>
</div>


<?php get_footer(); ?>