<?php
/**
 * Page head and site header. Edit the header under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
if ( ! dd_hide( 'header' ) ) :
	ob_start();
	while ( have_rows( 'header', 'option' ) ) :
		the_row();
		?>
<header class="header" uk-sticky="show-on-up: false">
	<div class="uk-container-alt">
		<div class="header-bar">
			<a href="<?php dd_url( 'link_url' ); ?>" uk-scroll class="header-logo" title="Back to top"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="logo" width="289" height="88" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>

			<nav class="header-nav uk-visible@l" aria-label="Main">
				<ul class="nav" uk-scrollspy-nav="closest: li; scroll: true; offset: 110">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
					<?php endwhile; ?>
				</ul>
			</nav>

			<div class="header-tools uk-hidden@l">
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="header-call" aria-label="Call 352-795-0644"><span uk-icon="icon: receiver; ratio: 1.1"></span><span class="uk-visible@s"><?php dd_text( 'text' ); ?></span></a>
				<button class="menu-toggle" type="button" uk-toggle="target: #mobile-menu" aria-label="Open menu"><span uk-icon="icon: menu; ratio: 1.3"></span></button>
			</div>
		</div>
	</div>
</header>


		<?php
	endwhile;
	echo dd_mark_current( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
endif;
?>
