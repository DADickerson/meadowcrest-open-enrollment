<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="home" class="uk-section-large uk-section-default uk-position-relative" style="background:url(<?php dd_image( 'background_image' ); ?>) ; background-size:cover;">
	
	<div class="uk-container-alt uk-position-relative uk-position-z-index smig">
		<div class="uk-flex-middle uk-grid-large" uk-grid>
			
			<div class="uk-width-2-3@m">
			<div class="uk-position-relative" style="top:-70px">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 style="color: #ffffff"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-text-uppercase" style="color: #ffffff"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
				
				<div class="line"></div>
				<div class="uk-text-large uk-margin-small-top">
					<ul class="blue-list">
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
						<?php endwhile; ?>
					</ul>
				</div>
					
				<?php if ( get_sub_field( 'text' ) ) : ?><p  style="color: #ffffff"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<p><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
			</div>
				</div>
			</div>
		</div>	
</div>
