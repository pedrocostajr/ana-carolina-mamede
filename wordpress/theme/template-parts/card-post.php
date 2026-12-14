<?php
/**
 * Cartão de artigo (equivalente ao componente CardPost).
 */
$acm_cat  = acm_post_category();
$acm_link = get_permalink();
$acm_name = $acm_cat ? $acm_cat->slug : '';
?>
<article class="post">
	<a href="<?php echo esc_url( $acm_link ); ?>" class="img-ph" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'acm-card', array( 'loading' => 'lazy', 'style' => 'width:100%;height:100%;object-fit:cover;', 'alt' => esc_attr( get_the_title() ) ) ); ?>
		<?php else : ?>
			<span><?php echo esc_html( $acm_name ? $acm_name : 'Artigo' ); ?> · Artigo</span>
		<?php endif; ?>
	</a>
	<div class="b">
		<?php if ( $acm_cat ) : ?><span class="cat"><?php echo esc_html( $acm_name ); ?></span><?php endif; ?>
		<a href="<?php echo esc_url( $acm_link ); ?>"><h3><?php the_title(); ?></h3></a>
		<p><?php echo esc_html( acm_post_description() ); ?></p>
		<span class="meta"><?php echo (int) acm_reading_time(); ?> min de leitura · Revisado pela Dra. Ana Carolina Mamede</span>
	</div>
</article>
