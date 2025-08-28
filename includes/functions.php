<?php
/**
 * HeartLand Core Functions.
 *
 * @package Heartland
 */

if ( ! function_exists( 'heartland_core_header_footer_experiment_active' ) ) {
	/**
	 * Helper function to check if Header & Footer Experiment is Active/Inactive
	 */
	function heartland_core_header_footer_experiment_active() {
		/**
		 * If Elementor is not active, return false
		 */
		if ( ! did_action( 'elementor/loaded' ) ) {
			return false;
		}

		/**
		 * Backwards compat.
		 */
		if ( ! method_exists( \Elementor\Plugin::$instance->experiments, 'is_feature_active' ) ) {
			return false;
		}

		return (bool) ( \Elementor\Plugin::$instance->experiments->is_feature_active( 'heartland-theme-header-footer' ) );
	}
}

if ( ! function_exists( 'heartland_core_get_active_kit' ) ) {
	/**
	 * Get the active kit post.
	 *
	 * @return WP_Post|false
	 */
	function heartland_core_get_active_kit() {
		$option = get_option( 'elementor_active_kit' );

		if ( $option ) {
			return get_post( $option );
		}

		return false;
	}
}

if ( ! function_exists( 'heartland_core_get_site_settings' ) ) {
	/**
	 * Get the Elementor site settings.
	 *
	 * @return array|false
	 */
	function heartland_core_get_site_settings() {
		$kit = heartland_core_get_active_kit();

		if ( $kit ) {
			$settings = get_post_meta( $kit->ID, '_elementor_page_settings', true );
			if ( $settings ) {
				return $settings;
			}

			return array();
		}

		return false;
	}
}

if ( ! function_exists( 'heartland_core_set_site_settings' ) ) {
	/**
	 * Update the Elementor site settings.
	 *
	 * @param array $settings Settings returned from kit's _elementor_page_settings.
	 * @return int|bool
	 */
	function heartland_core_set_site_settings( $settings ) {
		$kit = heartland_core_get_active_kit();

		if ( $kit ) {
			$results = update_post_meta( $kit->ID, '_elementor_page_settings', $settings );
			add_filter( 'heartland_core_elementor_maybe_clear_cache', '__return_true' );

			return $results;
		}

		return false;
	}
}

if ( ! function_exists( 'heartland_core_elementor_maybe_clear_cache' ) ) {
	/**
	 * Clears the cache after set_site_settings runs.
	 */
	function heartland_core_elementor_maybe_clear_cache() {
		if ( apply_filters( 'heartland_core_elementor_maybe_clear_cache', false ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
}

add_action( 'wp_loaded', 'heartland_core_elementor_maybe_clear_cache', PHP_INT_MAX );

if ( ! function_exists( 'heartland_core_update_site_setting' ) ) {
	/**
	 * Updates a particular site setting with the value.
	 *
	 * @param string $category Category of setting, e.g. "system_typography".
	 * @param array  $data New value to assign.
	 */
	function heartland_core_update_site_setting( $category, $data ) {
		if ( isset( $data[0]['_id'] ) ) {
			return heartland_core_update_site_settings( $category, $data );
		}

		$settings = heartland_core_get_site_settings();

		if ( false !== $settings ) {
			$system = array();
			if ( isset( $settings[ $category ] ) ) {
				$system = $settings[ $category ];
			}

			if ( empty( $system ) ) {
				$system[] = $data;
			} else {
				$id = isset( $data['_id'] ) ? $data['_id'] : '';
				if ( ! $id ) {
					return;
				}

				$completed = false;
				foreach ( $system as &$setting ) {
					if ( $id === $setting['_id'] ) {
						$setting   = $data;
						$completed = true;
					}

					if ( ! $completed ) {
						$setting[] = $data;
					}
				}
			}

			$settings[ $category ] = $system;
			heartland_core_set_site_settings( $settings );
		}
	}
}

if ( ! function_exists( 'heartland_core_update_site_settings' ) ) {
	/**
	 * Updates a particular site setting with the array of data given.
	 *
	 * @param string $category Category of setting, e.g. "system_typography".
	 * @param array  $data New values to assign.
	 */
	function heartland_core_update_site_settings( $category, $data ) {
		if ( isset( $data['_id'] ) ) {
			return heartland_core_update_site_setting( $category, $data );
		}

		$settings = heartland_core_get_site_settings();

		if ( false !== $settings ) {
			$system = array();
			if ( isset( $settings[ $category ] ) ) {
				$system = $settings[ $category ];
			}

			if ( empty( $system ) ) {
				$system = array_values( $data );
			} else {
				foreach ( $data as $values ) {
					$id = isset( $values['_id'] ) ? $values['_id'] : '';
					if ( ! $id ) {
						continue;
					}

					$completed = false;
					foreach ( $system as &$setting ) {
						if ( $id === $setting['_id'] ) {
							$setting   = $values;
							$completed = true;
						}
					}

					if ( ! $completed ) {
						$setting[] = $values;
					}
				}
			}

			$settings[ $category ] = array_values( $system );
			heartland_core_set_site_settings( $settings );
		}
	}
}
