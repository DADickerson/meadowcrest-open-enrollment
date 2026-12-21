<?php
/**
 * Section: Video
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="video" class="video-block">
	<div class="uk-container">
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="video-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="video-sub"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<div class="line-3"></div>

			<div class="video-frame">
				<video controls preload="metadata" playsinline>
					<source src="<?php dd_url( 'video_url' ); ?>" type="video/mp4">
					<?php dd_text( 'text_2' ); ?> <?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>.
				</video>
			</div>

			<p class="uk-margin-large-top uk-margin-remove-bottom"><?php if ( get_sub_field( 'link_2' ) ) : ?><a href="<?php dd_link_url( 'link_2' ); ?>" uk-scroll class="btn-v3 uk-button uk-button-primary"><?php dd_link_title( 'link_2' ); ?></a><?php endif; ?></p>
		</div>
	</div>
</section>
