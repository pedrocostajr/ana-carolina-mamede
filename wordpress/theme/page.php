<?php
/**
 * Páginas. As institucionais (sobre, áreas, contato etc.) usam a versão pronta
 * quando a página está sem conteúdo. Páginas novas usam o layout abaixo.
 */
get_header();
$acm_key = acm_static_key();
if ( $acm_key ) {
	acm_render_static( $acm_key );
} else {
	while ( have_posts() ) :
		the_post();
		?>
		<section class="page-hero">
			<div class="wrap">
				<?php acm_breadcrumb( array( array( 'label' => get_the_title() ) ) ); ?>
				<h1 style="margin: 14px 0 14px; font-size: clamp(32px, 4.5vw, 44px);"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="lead" style="max-width: 700px;"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
		</section>
		<section class="section" style="padding-top: 56px;">
			<div class="wrap" style="max-width: 860px;">
				<div class="prose"><?php the_content(); ?></div>
			</div>
		</section>
		<?php
	endwhile;
}
get_footer();
