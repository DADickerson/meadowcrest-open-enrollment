<?php
/**
 * Section: Meadowcrest Makes It Easy Steps
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="process" class="uk-section uk-section-default process">
	<div class="uk-container">
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="section-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="section-sub"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<div class="line-4"></div>

			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="process-intro"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>

			<?php if ( get_sub_field( 'heading_2' ) ) : ?><h3 class="process-steps-title"><?php dd_text( 'heading_2' ); ?></h3><?php endif; ?>
		</div>

		<div class="uk-child-width-1-3@m uk-grid-medium uk-grid-match steps-grid" uk-grid>
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="uk-card uk-card-border step-card">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="step-head"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
					<?php the_sub_field( 'text' ); ?>
				</div>
			</div>
			<?php endwhile; ?>
		</div>

		<p class="uk-text-center uk-margin-large-top uk-margin-remove-bottom"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
	</div>
</section>
