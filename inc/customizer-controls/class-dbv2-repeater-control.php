<?php
/**
 * Repeater control untuk Customizer — baris bisa ditambah/dihapus/geser.
 * Tipe field yang didukung: text, textarea, url, email, tel, image, select, checkbox.
 *
 * @package Damarbirawa_V2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) ) {

	class DBV2_Repeater_Control extends WP_Customize_Control {

		public $type = 'dbv2_repeater';

		/**
		 * Definisi field tiap baris.
		 * contoh: array( 'name'=>'title','label'=>'Judul','type'=>'text' )
		 */
		public $fields = array();

		/**
		 * Label tombol tambah baris.
		 */
		public $add_label = '';

		public function enqueue() {
			wp_enqueue_media();
			wp_enqueue_style( 'dbv2-repeater', DBV2_URI . '/assets/css/customizer-repeater.css', array(), DBV2_VERSION );
			wp_enqueue_script( 'dbv2-repeater', DBV2_URI . '/assets/js/customizer-repeater.js', array( 'jquery', 'jquery-ui-sortable', 'wp-util' ), DBV2_VERSION, true );
		}

		public function json() {
			$json          = parent::json();
			$json['fields'] = $this->fields;
			$json['add_label'] = $this->add_label ? $this->add_label : __( 'Tambah Item', 'damarbirawa-v2' );
			return $json;
		}

		public function render_content() {
			$values = json_decode( $this->value(), true );
			if ( ! is_array( $values ) ) {
				$values = array();
			}
			?>
			<label>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php if ( $this->description ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
			</label>

			<ul class="dbv2-repeater" data-settings="<?php echo esc_attr( $this->id ); ?>">
				<?php
				if ( ! empty( $values ) ) {
					foreach ( $values as $i => $row ) {
						$this->render_row( $i, $row );
					}
				}
				?>
			</ul>

			<button type="button" class="button button-primary dbv2-repeater-add"><?php echo esc_html( $this->add_label ? $this->add_label : __( 'Tambah Item', 'damarbirawa-v2' ) ); ?></button>

			<script type="text/template" class="dbv2-repeater-row-template">
				<?php $this->render_row( '__INDEX__', array() ); ?>
			</script>

			<textarea class="dbv2-repeater-value hidden" <?php $this->link(); ?>><?php echo esc_textarea( $this->value() ); ?></textarea>
			<?php
		}

		protected function render_row( $index, $row ) {
			?>
			<li class="dbv2-repeater-row" data-index="<?php echo esc_attr( $index ); ?>">
				<div class="dbv2-repeater-row-head">
					<span class="dbv2-repeater-toggle dashicons dashicons-arrow-down"></span>
					<span class="dbv2-repeater-row-title">
						<?php
						$first_text = '';
						foreach ( $this->fields as $f ) {
							if ( in_array( $f['type'], array( 'text', 'url', 'select' ), true ) && ! empty( $row[ $f['name'] ] ) ) {
								$first_text = $row[ $f['name'] ];
								break;
							}
						}
						echo esc_html( $first_text ? $first_text : __( 'Item', 'damarbirawa-v2' ) );
						?>
					</span>
					<button type="button" class="dbv2-repeater-remove dashicons dashicons-no-alt" title="<?php esc_attr_e( 'Hapus', 'damarbirawa-v2' ); ?>"></button>
				</div>
				<div class="dbv2-repeater-row-body">
					<?php foreach ( $this->fields as $f ) :
						$v    = isset( $row[ $f['name'] ] ) ? $row[ $f['name'] ] : '';
						$name = $f['name'];
						?>
						<div class="dbv2-repeater-field dbv2-repeater-field-<?php echo esc_attr( $f['type'] ); ?>">
							<label>
								<span class="dbv2-repeater-field-label"><?php echo esc_html( $f['label'] ); ?></span>

								<?php if ( 'text' === $f['type'] ) : ?>
									<input type="text" data-name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $v ); ?>">

								<?php elseif ( in_array( $f['type'], array( 'url', 'email', 'tel', 'number' ), true ) ) : ?>
									<input type="<?php echo esc_attr( $f['type'] ); ?>" data-name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $v ); ?>">

								<?php elseif ( 'textarea' === $f['type'] ) : ?>
									<textarea rows="3" data-name="<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $v ); ?></textarea>

								<?php elseif ( 'checkbox' === $f['type'] ) : ?>
									<input type="checkbox" data-name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( $v, '1' ); ?>>

								<?php elseif ( 'select' === $f['type'] ) : ?>
									<select data-name="<?php echo esc_attr( $name ); ?>">
										<?php foreach ( $f['choices'] as $key => $label ) : ?>
											<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $v, $key ); ?>><?php echo esc_html( $label ); ?></option>
										<?php endforeach; ?>
									</select>

								<?php elseif ( 'image' === $f['type'] ) : ?>
									<div class="dbv2-repeater-image">
										<input type="hidden" data-name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $v ); ?>">
										<div class="dbv2-repeater-image-preview" <?php if ( $v ) : ?>style="display:block"<?php endif; ?>>
											<img src="<?php echo esc_url( $v ); ?>" alt="">
										</div>
										<button type="button" class="button dbv2-image-choose"><?php esc_html_e( 'Pilih Gambar', 'damarbirawa-v2' ); ?></button>
										<button type="button" class="button-link dbv2-image-remove" <?php if ( ! $v ) : ?>style="display:none"<?php endif; ?>><?php esc_html_e( 'Hapus Gambar', 'damarbirawa-v2' ); ?></button>
									</div>
								<?php endif; ?>
							</label>
						</div>
					<?php endforeach; ?>
				</div>
			</li>
			<?php
		}
	}
}
