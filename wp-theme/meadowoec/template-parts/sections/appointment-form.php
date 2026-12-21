<?php
/**
 * Section: Appointment Form
 */

defined( 'ABSPATH' ) || exit;
?>
<section id="appointment" class="appointment">
	<div class="uk-container uk-container-small">
		<div class="form-block">
			<div class="uk-text-center">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="form-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="form-sub"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<div class="line-4"></div>
			</div>

			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="appt-form" novalidate>
<?php dd_form_fields(); ?>
				<div class="uk-child-width-1-2@s uk-grid-medium" uk-grid>
					<div>
						<label class="appt-label" for="f-first">First Name*</label>
						<input id="f-first" name="first_name" type="text" class="input-line2" autocomplete="given-name" required />
					</div>
					<div>
						<label class="appt-label" for="f-last">Last Name*</label>
						<input id="f-last" name="last_name" type="text" class="input-line2" autocomplete="family-name" required />
					</div>
					<div>
						<label class="appt-label" for="f-email">Email Address*</label>
						<input id="f-email" name="email" type="email" class="input-line2" autocomplete="email" required />
					</div>
					<div>
						<label class="appt-label" for="f-phone">Phone*</label>
						<input id="f-phone" name="phone" type="tel" class="input-line2" autocomplete="tel" required />
					</div>
					<div class="uk-width-1-1">
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="appt-req"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
						<div class="uk-text-center">
							<button type="submit" class="btn-v3 uk-button uk-button-primary">Schedule</button>
						</div>
						<p class="appt-status" role="status" hidden></p>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>
