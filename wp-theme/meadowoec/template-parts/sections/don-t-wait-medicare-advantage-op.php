<?php
/**
 * Section: Don T Wait Medicare Advantage Op
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section-xsmall uk-padding uk-flex-middle uk-grid-large uk-padding" style="background-color:#ffffff" uk-grid>
	<div class="uk-width-3-5@m">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="uk-margin-remove" style="color: #014f6e; font-size:1.5em;" data-deadline-text><?php dd_text( 'heading' ); ?></h4><?php endif; ?>
		</div>
		<?php endwhile; ?>
	</div>
	<div class="uk-width-expand@m countdown-col">
		<div class="countdown-box" style="background:#046; border-radius:15px; padding:15px 40px; display:inline-block;">
			<div class="uk-flex-middle uk-flex-center uk-grid-small uk-child-width-auto uk-margin-remove" uk-grid>
				<div>
					<span style="font-size:3em; color:#fff; text-transform: uppercase; font-weight: 800; line-height:1em;"><span class="uk-countdown-days" data-deadline-days>--</span> <span data-deadline-unit><?php dd_text( 'text' ); ?></span></span>
				</div>
				<div>
					<span style="font-size:1.5em; color:#35b9f1; text-transform:uppercase; font-weight:800; line-height: .900em;" data-deadline-label><?php dd_text( 'text_2' ); ?></span>
				</div>
			</div>
		</div>
	</div>
</div>
