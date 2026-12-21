<?php
/**
 * Section: Testimonials
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="patients" aria-label="What our patients say">
	<div class="uk-container-alt">
		<div class="patients-box">
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="patients-intro"><?php dd_text( 'text' ); ?></p><?php endif; ?>

			<div class="uk-position-relative" tabindex="-1" uk-slideshow="autoplay: true; autoplay-interval: 6000; animation: fade; min-height: 190; max-height: 230">
				<ul class="uk-slideshow-items">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
						<div class="quote">
							<?php if ( get_sub_field( 'text' ) ) : ?><p class="quote-text"><?php dd_text( 'text' ); ?></p><?php endif; ?>
							<div class="stars" aria-label="5 out of 5 stars"><span uk-icon="star"></span><span uk-icon="star"></span><span uk-icon="star"></span><span uk-icon="star"></span><span uk-icon="star"></span></div>
							<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="quote-name"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
						</div>
					</li>
					<?php endwhile; ?>
				</ul>
				<a class="quote-nav quote-prev" href="<?php dd_url( 'link_url' ); ?>" uk-slidenav-previous uk-slideshow-item="previous" aria-label="Previous quote"></a>
				<a class="quote-nav quote-next" href="<?php dd_url( 'link_url_2' ); ?>" uk-slidenav-next uk-slideshow-item="next" aria-label="Next quote"></a>
				<ul class="uk-slideshow-nav uk-dotnav uk-flex-center quote-dots"></ul>
			</div>

			<p class="uk-text-center uk-margin-medium-top uk-margin-remove-bottom"><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></p>
		</div>
	</div>
</section>
