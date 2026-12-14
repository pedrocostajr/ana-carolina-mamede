<?php
/**
 * Resultado da busca do blog.
 */
get_header();
?>
<section class="page-hero">
	<div class="wrap">
		<?php acm_breadcrumb( array( array( 'label' => 'Blog', 'href' => acm_blog_url() ), array( 'label' => 'Busca' ) ) ); ?>
		<span class="eyebrow">Busca</span>
		<h1 style="margin: 14px 0 14px; font-size: clamp(32px, 4.5vw, 44px);">Resultados para “<?php echo esc_html( get_search_query() ); ?>”</h1>
		<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span>⌕</span>
			<input type="search" name="s" placeholder="Buscar por tema: tireoide, menopausa, colesterol..." aria-label="Buscar artigos" value="<?php echo esc_attr( get_search_query() ); ?>" />
		</form>
		<?php acm_blog_filters( '-' ); ?>
	</div>
</section>
<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="posts">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'post' === get_post_type() ) {
						get_template_part( 'template-parts/card-post' );
					}
				endwhile;
				?>
			</div>
			<?php acm_pagination(); ?>
		<?php else : ?>
			<div class="center" style="padding: 48px 0;">
				<p class="lead">Nenhum artigo encontrado. Tente outro termo.</p>
				<a class="btn" href="<?php echo esc_url( acm_blog_url() ); ?>" style="margin-top: 20px;">Ver todos os artigos</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
