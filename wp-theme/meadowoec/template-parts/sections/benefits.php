<?php
/**
 * Section: Benefits
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="benefits" class="benefits">
	<div class="uk-container-alt">
		<div class="benefits-row">
			<div class="benefits-block2">
				<div class="uk-text-center">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="benefits-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="benefits-sub"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<div class="line-2"></div>
				</div>

				<div class="uk-child-width-1-2 uk-child-width-1-3@s uk-grid-small uk-grid-match uk-text-center benefit-grid" uk-grid>
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
						<div class="benefit">
							<?php if ( get_sub_field( 'text' ) ) : ?><p class="benefit-figure"><?php dd_text( 'text' ); ?></p><?php endif; ?>
							<?php the_sub_field( 'text_2' ); ?>
						</div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="benefit">
							<p class="benefit-figure">$___</p>
							<?php the_sub_field( 'text_2' ); ?>
						</div>
					</div>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
						<div class="benefit">
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="benefit-icon"><?php endif; ?>
							<?php the_sub_field( 'text' ); ?>
						</div>
					</div>
					<?php endwhile; ?>
				</div>

				<div class="uk-text-center benefits-cta">
					<?php the_sub_field( 'text_3' ); ?>
					<p class="uk-margin-remove-bottom"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
				</div>
			</div>
		</div>
	</div>
	<svg class="wave wave-bottom" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0,70 C360,10 720,10 1080,60 C1260,85 1360,90 1440,80 L1440,120 L0,120 Z" fill="#004F6D"/></svg>
</section>
