<?php
/**
 * Customizer control: a list of homepage sections that can be ticked on or off and
 * reordered by dragging or with up/down buttons. Stored as "hero,intro,!lead,…"
 * ("!" marks a hidden section); see sp_home_parse_layout().
 *
 * @package sundiatapost
 */

defined( 'ABSPATH' ) || exit;

class SP_Layout_Control extends WP_Customize_Control {

	public $type = 'sp_layout';

	/** Section key => label. */
	public $sections = array();

	public function render_content() {
		$layout = sp_home_parse_layout( $this->value() );
		$count  = count( $layout );
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<ul class="sp-layout-list">
			<?php
			$i = 0;
			foreach ( $layout as $key => $visible ) :
				$label = isset( $this->sections[ $key ] ) ? $this->sections[ $key ] : $key;
				$i++;
				?>
				<li class="sp-layout-item<?php echo $visible ? '' : ' is-hidden'; ?>" data-key="<?php echo esc_attr( $key ); ?>">
					<span class="sp-layout-handle dashicons dashicons-menu" aria-hidden="true"></span>
					<label class="sp-layout-label">
						<input type="checkbox" class="sp-layout-visible" <?php checked( $visible ); ?>>
						<span><?php echo esc_html( $label ); ?></span>
					</label>
					<span class="sp-layout-buttons">
						<button type="button" class="button-link sp-layout-up" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section name */ __( 'Move %s up', 'sundiatapost' ), $label ) ); ?>"<?php disabled( 1, $i ); ?>><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span></button>
						<button type="button" class="button-link sp-layout-down" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section name */ __( 'Move %s down', 'sundiatapost' ), $label ) ); ?>"<?php disabled( $count, $i ); ?>><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span></button>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
		<input type="hidden" class="sp-layout-value" <?php $this->link(); ?> value="<?php echo esc_attr( sp_home_layout_string( $layout ) ); ?>">
		<?php
	}
}
