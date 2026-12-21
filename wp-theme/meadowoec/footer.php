<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<footer class="footer">
	<div class="uk-container-alt">
		<div class="footer-row">
			<a href="<?php dd_url( 'link_url' ); ?>" uk-scroll title="Back to top"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="footer-logo" width="517" height="163" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>

			<div class="footer-contact">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="footer-contact-title"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<p class="footer-contact-links">
					<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<span class="sep" aria-hidden="true">|</span>
					<?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?>
				</p>
			</div>
		</div>
	</div>
</footer>

<div class="site-bottom">
	<div class="uk-container-alt">
		<?php the_sub_field( 'text_2' ); ?>
		<p><?php dd_text( 'text_3' ); ?> <span data-current-year><?php dd_text( 'text_4' ); ?></span> &nbsp;<?php dd_text( 'text_5' ); ?> <?php if ( get_sub_field( 'link_3' ) ) : ?><a href="<?php dd_link_url( 'link_3' ); ?>" target="_blank" rel="noopener" class="site-credit"><?php dd_link_title( 'link_3' ); ?></a><?php endif; ?></p>
	</div>
</div>

<div id="mobile-menu" class="mobile-menu" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="Close menu"></button>
		<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" class="mm-logo" width="200"><?php endif; ?>
		<ul class="uk-nav uk-nav-default">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
		</ul>
		<?php if ( get_sub_field( 'link_4' ) ) : ?><a href="<?php dd_link_url( 'link_4' ); ?>" class="btn-v3 uk-button uk-button-primary mm-cta"><?php dd_link_title( 'link_4' ); ?></a><?php endif; ?>
		<p class="mm-call"><a href="<?php dd_url( 'link_url_2' ); ?>"><span uk-icon="receiver"></span> <?php dd_text( 'text_6' ); ?></a><br><small><?php dd_text( 'text_7' ); ?></small></p>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
