<?php
/**
 * Rodapé, botão flutuante do WhatsApp e aviso de cookies.
 */
$acm_origin = acm_wa_origin();
?>
</main>

<footer class="site">
	<div class="wrap">
		<div class="cols">
			<div>
				<div class="logo">
					<span class="n">Ana Carolina Mamede</span>
					<span class="s">Endocrinologia &amp; Metabologia</span>
				</div>
				<p style="margin-top:18px; max-width:300px; line-height:1.6;">Endocrinologista em Guarapari/ES, com consultas presenciais e atendimento online para todo o Brasil.</p>
			</div>
			<div>
				<h4>Atendimento</h4>
				<ul>
					<li><strong>Consultório em Guarapari/ES</strong></li>
					<li><?php echo nl2br( esc_html( acm_opt( 'address' ) ) ); ?></li>
					<li><a href="<?php echo esc_url( home_url( '/consulta-online/' ) ); ?>">Consulta online · Todo o Brasil</a></li>
					<li><a class="js-wa-trigger" href="<?php echo esc_url( acm_wa_url( $acm_origin ) ); ?>" target="_blank" rel="noopener noreferrer" data-origin="footer-phone">WhatsApp: <?php echo esc_html( acm_opt( 'phone_display' ) ); ?></a></li>
					<li><?php echo esc_html( acm_opt( 'hours' ) ); ?></li>
				</ul>
			</div>
			<div>
				<h4>Áreas de atuação</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/obesidade/' ) ); ?>">Obesidade</a></li>
					<li><a href="<?php echo esc_url( home_url( '/diabetes/' ) ); ?>">Diabetes</a></li>
					<li><a href="<?php echo esc_url( home_url( '/tireoide/' ) ); ?>">Distúrbios da tireoide</a></li>
					<li><a href="<?php echo esc_url( home_url( '/menopausa/' ) ); ?>">Menopausa e metabolismo</a></li>
					<li><a href="<?php echo esc_url( home_url( '/colesterol/' ) ); ?>">Colesterol e dislipidemia</a></li>
					<li><a href="<?php echo esc_url( home_url( '/areas/' ) ); ?>">Ver todas as áreas →</a></li>
				</ul>
			</div>
			<div>
				<h4>Conteúdo e Links</h4>
				<ul>
					<li><a href="<?php echo esc_url( acm_blog_url() ); ?>">Blog &amp; Artigos</a></li>
					<li><a href="<?php echo esc_url( home_url( '/material-gratuito/' ) ); ?>">Material gratuito (Guia)</a></li>
					<li><a href="<?php echo esc_url( home_url( '/sobre/' ) ); ?>">Sobre a Especialista</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contato/' ) ); ?>">Contato &amp; Localização</a></li>
					<li><a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Política de Privacidade (LGPD)</a></li>
				</ul>
			</div>
		</div>
		<div class="legal">
			<span>Dra. Ana Carolina Mamede · CRM-ES 22.237 · RQE 15.266 · Endocrinologia e Metabologia</span>
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> · Todos os direitos reservados · Atendimento particular exclusivo para adultos</span>
		</div>
	</div>
</footer>

<a href="<?php echo esc_url( acm_wa_url( $acm_origin ) ); ?>" class="wa js-wa-trigger" target="_blank" rel="noopener noreferrer" data-origin="float-<?php echo esc_attr( $acm_origin ); ?>" aria-label="Falar no WhatsApp com a equipe da Dra. Ana Carolina Mamede"><?php echo str_replace( 'fill="currentColor"', '', acm_wa_icon( 32 ) ); // phpcs:ignore ?></a>

<div class="cookie-banner" id="cookieBanner" role="dialog" aria-live="polite" aria-label="Consentimento de cookies">
	<p>Utilizamos cookies para melhorar a experiência do usuário e analisar o tráfego do site, em conformidade com a nossa <a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>" style="text-decoration: underline; color: var(--brown-2);">Política de Privacidade</a>.</p>
	<div class="actions">
		<button class="btn" id="btnAcceptCookies" style="padding: 10px 20px; font-size: 12px;">Aceitar</button>
		<button class="btn ghost" id="btnRejectCookies" style="padding: 10px 20px; font-size: 12px;">Recusar</button>
	</div>
</div>
<?php wp_footer(); ?>
</body>
</html>
