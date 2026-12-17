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
			$categories = get_categories(array(
				'orderby' => 'post_date',
                'order' => 'ASC',
				'parent'  => 23,
				'hide_empty'   => 0,
			));
			foreach ($categories as $category) : ?>
				<div class="col-lg-6 col-md-12">
					<div class="homeservice-item" data-aos="zoom-in" data-aos-duration="2000">
                    
        <img src="<?php the_field('image', 'category_'.$category->term_id)?>" alt="">
						<h4><?php echo $category->name ?></h4>
						<div class="btn-wrap">
							<a href="<?= esc_url(get_category_link($category->term_id)) ?>" class="more">Подробнее</a>
						</div>
					</div>
				</div>
			<?php endforeach ?>
		</div>
	</div>
</div>


<?php get_footer(); ?>