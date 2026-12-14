<?php
/**
 * Lista de artigos do blog (página definida como "Página de posts").
 */
get_header();
$acm_paged = max( 1, (int) get_query_var( 'paged' ) );
?>
<section class="page-hero">
	<div class="wrap">
		<?php acm_breadcrumb( array( array( 'label' => 'Blog' ) ) ); ?>
		<span class="eyebrow">Blog</span>
		<h1 style="margin: 14px 0 14px; font-size: clamp(32px, 4.5vw, 44px);">Conteúdo para entender o seu corpo</h1>
		<p class="lead" style="max-width: 700px;">Artigos sobre hormônios e metabolismo escritos e revisados pela Dra. Ana Carolina Mamede, médica endocrinologista.</p>
		<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span>⌕</span>
			<input type="search" name="s" id="blogSearchInput" placeholder="Buscar por tema: tireoide, menopausa, colesterol..." aria-label="Buscar artigos" value="<?php echo esc_attr( get_search_query() ); ?>" />
		</form>
		<?php acm_blog_filters( '' ); ?>
	</div>
</section>

<section class="section" style="padding-top: 64px;">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<?php
			if ( 1 === $acm_paged ) :
				the_post();
				$acm_cat = acm_post_category();
				?>
				<div class="featured">
					<a class="img-ph" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'acm-destaque', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
						<?php else : ?>
							<span>Em destaque</span>
						<?php endif; ?>
					</a>
					<div class="b">
						<span class="cat" style="font-size: 11px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--terra);">Em destaque<?php echo $acm_cat ? ' · ' . esc_html( $acm_cat->slug ) : ''; ?></span>
						<h2 style="font-size: clamp(24px, 3vw, 30px);"><?php the_title(); ?></h2>
						<p class="muted"><?php echo esc_html( acm_post_description() ); ?></p>
						<a class="btn" style="align-self: flex-start;" href="<?php the_permalink(); ?>">Ler artigo</a>
					</div>
				</div>
			<?php endif; ?>

			<div class="posts" id="postsGrid" style="margin-top: 40px;">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-post' );
				endwhile;
				?>
			</div>
			<?php acm_pagination(); ?>
		<?php else : ?>
			<div class="center" style="padding: 48px 0;"><p class="lead">Em breve, novos artigos por aqui.</p></div>
		<?php endif; ?>

		<div style="margin-top: 64px;"><?php get_template_part( 'template-parts/banner-material' ); ?></div>
	</div>
</section>
<?php
get_footer();
