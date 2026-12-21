<?php
/**
 * Section: Call Our Team
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="contact" class="call">
	<div class="uk-container uk-container-small">
		<div class="call-card">
			<div class="call-photo" role="img" aria-label="Smiling man talking on the phone"></div>
			<div class="call-copy">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="call-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<p class="call-phone"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				<div class="line-5"></div>
				<?php the_sub_field( 'text' ); ?>
				<p class="uk-margin-remove-bottom"><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
			</div>
		</div>
	</div>
	<svg class="wave wave-bottom" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0,70 C360,10 720,10 1080,60 C1260,85 1360,90 1440,80 L1440,120 L0,120 Z" fill="#0D506E"/></svg>
</section>
