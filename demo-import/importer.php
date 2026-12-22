<?php
/**
 * One-time demo setup. Everything it needs lives in this folder, so the whole
 * demo-import/ folder can be deleted after a successful run.
 *
 * Safe to run again: existing items and saved values are never overwritten.
 */
defined( 'ABSPATH' ) || exit;

class Avenix_Demo_Import {

	const STATE = 'avenix_demo';
	const PENDING = 'avenix_demo_pending';

	private $state;
	private $errors = array();
	private $keys = array();      // group slug => field name => field key.
	private $expected = array();  // values that must exist after the run.

	public static function init() {
		add_action( 'after_switch_theme', array( __CLASS__, 'queue' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_run' ), 20 );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
		add_action( 'admin_post_avenix_demo_run', array( __CLASS__, 'manual' ) );
	}

	public static function queue() {
		update_option( self::PENDING, 1, false );
	}

	public static function maybe_run() {
		if ( ! get_option( self::PENDING ) || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// Wait until ACF PRO is active; the notice explains this.
		if ( ! function_exists( 'acf_import_internal_post_type' ) || ! function_exists( 'update_field' ) ) {
			return;
		}
		if ( 'GET' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
			return;
		}
		$importer = new self();
		if ( 'reload' === $importer->run() ) {
			wp_safe_redirect( admin_url( 'themes.php?avenix-setup=continue' ) );
			exit;
		}
	}

	public static function manual() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'avenix_demo_run' );
		self::queue();
		wp_safe_redirect( admin_url( 'themes.php?page=avenix-demo' ) );
		exit;
	}

	public static function menu() {
		add_theme_page( 'Demo Setup', 'Demo Setup', 'manage_options', 'avenix-demo', array( __CLASS__, 'page' ) );
	}

	public static function page() {
		$state = get_option( self::STATE, array() );
		echo '<div class="wrap"><h1>Avenix Demo Setup</h1>';
		echo '<p>' . ( ! empty( $state['done'] ) ? 'Last run: complete and verified.' : 'Setup has not completed yet.' ) . '</p>';
		echo '<p>Running it again only adds what was never created. It does not overwrite your edits.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="avenix_demo_run">';
		wp_nonce_field( 'avenix_demo_run' );
		submit_button( 'Run setup' );
		echo '</form></div>';
	}

	public static function notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$state = get_option( self::STATE, array() );
		if ( ! function_exists( 'acf_import_internal_post_type' ) ) {
			echo '<div class="notice notice-error"><p><strong>Avenix:</strong> activate ACF PRO to run the demo setup. Do not delete <code>demo-import/</code> yet.</p></div>';
		} elseif ( ! empty( $state['errors'] ) ) {
			echo '<div class="notice notice-error"><p><strong>Avenix setup failed. Do not delete <code>demo-import/</code>.</strong> Fix the problem and run it again from Appearance &gt; Demo Setup.</p><ul>';
			foreach ( array_slice( $state['errors'], 0, 20 ) as $error ) {
				echo '<li>' . esc_html( $error ) . '</li>';
			}
			echo '</ul></div>';
		} elseif ( ! empty( $state['announce'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p><strong>Avenix setup complete and verified.</strong> You can now delete the theme\'s <code>demo-import/</code> folder.</p></div>';
			$state['announce'] = false;
			update_option( self::STATE, $state, false );
		}
	}

	/** Returns 'done', 'reload' or 'failed'. */
	public function run() {
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 600 ); // phpcs:ignore
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$this->state = wp_parse_args( get_option( self::STATE, array() ), array(
			'created' => array(),
			'done'    => false,
			'errors'  => array(),
			'reloads' => 0,
		) );

		try {
			$definitions = $this->definitions();
			$imported    = $this->import_acf( $definitions );
			$this->verify_acf( $definitions );
			if ( $this->errors ) {
				return $this->finish( false );
			}

			// New post types and permalinks take effect on the next request.
			$needs_reload = $imported > 0;
			if ( empty( $this->state['permalinks'] ) ) {
				global $wp_rewrite;
				$wp_rewrite->set_permalink_structure( '/%postname%/' );
				$this->state['permalinks'] = true;
				$needs_reload              = true;
			}
			foreach ( $definitions as $definition ) {
				if ( 'acf-post-type' === $definition['type'] && ! post_type_exists( $definition['data']['post_type'] ) ) {
					$needs_reload = true;
				}
			}
			if ( $needs_reload ) {
				if ( ++$this->state['reloads'] > 3 ) {
					$this->errors[] = 'ACF post types were imported but did not register.';
					return $this->finish( false );
				}
				delete_option( 'rewrite_rules' );
				$this->save();
				return 'reload';
			}

			$this->import_content();
			$this->verify_content();
		} catch ( Throwable $e ) {
			$this->errors[] = $e->getMessage() . ' (' . basename( $e->getFile() ) . ':' . $e->getLine() . ')';
		}
		return $this->finish( ! $this->errors );
	}

	private function save() {
		update_option( self::STATE, $this->state, false );
	}

	private function finish( $ok ) {
		$this->state['done']     = $ok;
		$this->state['announce'] = $ok;
		$this->state['errors']   = $this->errors;
		$this->state['reloads']  = 0;
		$this->save();
		delete_option( self::PENDING );
		delete_option( 'rewrite_rules' );
		return $ok ? 'done' : 'failed';
	}

	/* ---------- ACF definitions ---------- */

	private function definitions() {
		$types = array(
			'group_'           => 'acf-field-group',
			'post_type_'       => 'acf-post-type',
			'taxonomy_'        => 'acf-taxonomy',
			'ui_options_page_' => 'acf-ui-options-page',
		);
		// Options pages and post types first, so field group locations resolve.
		$order       = array( 'ui_options_page_', 'taxonomy_', 'post_type_', 'group_' );
		$definitions = array();
		foreach ( $order as $prefix ) {
			foreach ( (array) glob( __DIR__ . '/acf-json/' . $prefix . '*.json' ) as $file ) {
				$data = json_decode( (string) file_get_contents( $file ), true );
				if ( ! is_array( $data ) || empty( $data['key'] ) ) {
					$this->errors[] = 'Invalid ACF JSON: ' . basename( $file );
					continue;
				}
				$definitions[] = array( 'type' => $types[ $prefix ], 'data' => $data );
				if ( 'group_' === $prefix ) {
					$slug = str_replace( 'group_av_', '', $data['key'] );
					foreach ( $data['fields'] as $field ) {
						if ( '' !== $field['name'] ) {
							$this->keys[ $slug ][ $field['name'] ] = $field['key'];
						}
					}
				}
			}
		}
		if ( count( $definitions ) < 1 ) {
			$this->errors[] = 'No ACF JSON files found.';
		}
		return $definitions;
	}

	private function db_id( $key, $post_type ) {
		global $wpdb;
		return (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_name IN (%s, %s) LIMIT 1",
			$post_type,
			$key,
			$key . '__trashed'
		) );
	}

	private function import_acf( $definitions ) {
		$imported = 0;
		foreach ( $definitions as $definition ) {
			// Already in the database (possibly edited by the user): leave it alone.
			if ( $this->db_id( $definition['data']['key'], $definition['type'] ) ) {
				continue;
			}
			$result = acf_import_internal_post_type( $definition['data'], $definition['type'] );
			if ( empty( $result['ID'] ) ) {
				$this->errors[] = 'Could not import ' . $definition['data']['title'];
				continue;
			}
			$imported++;
		}
		return $imported;
	}

	private function verify_acf( $definitions ) {
		foreach ( $definitions as $definition ) {
			$data = $definition['data'];
			if ( ! $this->db_id( $data['key'], $definition['type'] ) ) {
				$this->errors[] = 'Missing from database: ' . $data['title'] . ' (' . $definition['type'] . ')';
				continue;
			}
			// On the first run also check that every field was stored.
			if ( 'acf-field-group' === $definition['type'] && empty( $this->state['done'] ) ) {
				$this->verify_fields( $data['fields'] );
			}
		}
	}

	private function verify_fields( $fields ) {
		foreach ( $fields as $field ) {
			if ( ! $this->db_id( $field['key'], 'acf-field' ) ) {
				$this->errors[] = 'Field missing from database: ' . $field['key'];
			}
			if ( ! empty( $field['sub_fields'] ) ) {
				$this->verify_fields( $field['sub_fields'] );
			}
		}
	}

	/* ---------- Content ---------- */

	private function import_content() {
		$data = require __DIR__ . '/data.php';

		add_filter( 'upload_mimes', array( $this, 'allow_svg' ) );

		// 1. Create every post first, so relations and links can be resolved.
		$order = 0;
		foreach ( $data['entries'] as $key => $entry ) {
			$this->ensure_post( $key, $entry, ++$order );
		}
		foreach ( $data['pages'] as $key => $page ) {
			$page['type'] = 'page';
			$this->ensure_post( $key, $page, 0 );
		}

		// 2. Site settings, only once.
		if ( empty( $this->state['settings'] ) && $this->id( 'home' ) && $this->id( 'blog' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $this->id( 'home' ) );
			update_option( 'page_for_posts', $this->id( 'blog' ) );
			update_option( 'posts_per_page', 6 );
			$this->state['settings'] = true;
		}

		// 3. Fields.
		foreach ( $data['pages'] as $key => $page ) {
			$id = $this->id( $key );
			if ( ! $id ) {
				continue;
			}
			if ( isset( $page['header'] ) ) {
				$this->set_fields( $id, 'page_header', array( 'header_title' => $page['header'] ) );
			}
			if ( isset( $page['group'] ) ) {
				$this->set_fields( $id, $page['group'], $page['fields'] );
			}
		}
		foreach ( $data['entries'] as $key => $entry ) {
			if ( isset( $entry['group'] ) && $this->id( $key ) ) {
				$this->set_fields( $this->id( $key ), $entry['group'], $entry['fields'] );
			}
		}
		foreach ( $data['options'] as $group => $fields ) {
			$this->set_fields( 'option', $group, $fields );
		}

		// 4. Menus.
		$this->menus( $data['menus'] );
		remove_filter( 'upload_mimes', array( $this, 'allow_svg' ) );
		$this->save();
	}

	public function allow_svg( $mimes ) {
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}

	/** ID of an item created by this importer, 0 if absent. */
	private function id( $key ) {
		$id = isset( $this->state['created'][ $key ] ) ? (int) $this->state['created'][ $key ] : 0;
		return $id && get_post( $id ) ? $id : 0;
	}

	private function find_by_meta( $key, $value, $post_type ) {
		$found = get_posts( array(
			'post_type'   => $post_type,
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash', 'inherit' ),
			'meta_key'    => $key,
			'meta_value'  => $value,
			'fields'      => 'ids',
			'numberposts' => 1,
		) );
		return $found ? (int) $found[0] : 0;
	}

	private function ensure_post( $key, $item, $order ) {
		// Created before: keep it, and do not bring back something the user deleted.
		if ( isset( $this->state['created'][ $key ] ) ) {
			return;
		}
		$id = $this->find_by_meta( '_avenix_key', $key, $item['type'] );
		if ( ! $id ) {
			$post = array(
				'post_type'    => $item['type'],
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_name'    => isset( $item['slug'] ) ? $item['slug'] : sanitize_title( $item['title'] ),
				'post_content' => isset( $item['content'] ) ? $item['content'] : '',
				'menu_order'   => $order,
				'meta_input'   => array( '_avenix_key' => $key ),
			);
			if ( isset( $item['date'] ) ) {
				$post['post_date'] = $item['date'];
			}
			if ( ! empty( $item['template'] ) ) {
				$post['meta_input']['_wp_page_template'] = 'page-templates/' . $item['template'] . '.php';
			}
			$id = wp_insert_post( wp_slash( $post ), true );
			if ( is_wp_error( $id ) ) {
				$this->errors[] = "Could not create $key: " . $id->get_error_message();
				return;
			}
			if ( ! empty( $item['tags'] ) ) {
				wp_set_post_tags( $id, $item['tags'] );
			}
			if ( ! empty( $item['thumb'] ) ) {
				$image = $this->image( $item['thumb'] );
				if ( $image ) {
					set_post_thumbnail( $id, $image );
				}
			}
			foreach ( isset( $item['terms'] ) ? $item['terms'] : array() as $taxonomy => $names ) {
				$set = wp_set_object_terms( $id, $names, $taxonomy );
				if ( is_wp_error( $set ) ) {
					$this->errors[] = "Could not set $taxonomy on $key: " . $set->get_error_message();
				}
			}
		}
		$this->state['created'][ $key ] = $id;
		$this->save();
	}

	private function image( $file ) {
		$key = 'img:' . $file;
		if ( isset( $this->state['created'][ $key ] ) && get_post( $this->state['created'][ $key ] ) ) {
			return (int) $this->state['created'][ $key ];
		}
		$id = $this->find_by_meta( '_avenix_src', $file, 'attachment' );
		if ( ! $id ) {
			$path = __DIR__ . '/images/' . $file;
			if ( ! is_file( $path ) ) {
				$this->errors[] = "Image not found: $file";
				return 0;
			}
			$upload = wp_upload_bits( $file, null, file_get_contents( $path ) );
			if ( ! empty( $upload['error'] ) ) {
				$this->errors[] = "Upload failed for $file: " . $upload['error'];
				return 0;
			}
			$type = wp_check_filetype( $upload['file'] );
			$id   = wp_insert_attachment( array(
				'post_mime_type' => $type['type'],
				'post_title'     => pathinfo( $file, PATHINFO_FILENAME ),
				'post_status'    => 'inherit',
				'meta_input'     => array( '_avenix_src' => $file ),
			), $upload['file'], 0, true );
			if ( is_wp_error( $id ) ) {
				$this->errors[] = "Could not add $file to the Media Library.";
				return 0;
			}
			if ( 'image/svg+xml' !== $type['type'] ) {
				wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
			}
		}
		$this->state['created'][ $key ] = $id;
		$this->save();
		return $id;
	}

	private function resolve( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'resolve' ), $value );
		}
		if ( ! is_string( $value ) || 0 !== strpos( $value, '@' ) ) {
			return $value;
		}
		list( $kind, $name ) = explode( ':', substr( $value, 1 ), 2 );
		if ( 'img' === $kind ) {
			return $this->image( $name );
		}
		if ( 'url' === $kind ) {
			return $this->id( $name ) ? get_permalink( $this->id( $name ) ) : '#';
		}
		return $this->id( $name );
	}

	private function has_value( $target, $name ) {
		if ( 'option' === $target ) {
			return null !== get_option( 'options_' . $name, null );
		}
		return metadata_exists( 'post', $target, $name );
	}

	private function set_fields( $target, $group, $fields ) {
		foreach ( $fields as $name => $value ) {
			if ( ! isset( $this->keys[ $group ][ $name ] ) ) {
				$this->errors[] = "Unknown field $group/$name";
				continue;
			}
			$this->expected[] = array( $target, $name );
			if ( $this->has_value( $target, $name ) ) {
				continue; // Never overwrite saved values.
			}
			update_field( $this->keys[ $group ][ $name ], wp_slash( $this->resolve( $value ) ), $target );
		}
	}

	private function menus( $menus ) {
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		foreach ( $menus as $location => $menu ) {
			$menu_key = 'menu:' . $location;
			if ( isset( $this->state['created'][ $menu_key ] ) ) {
				$menu_id = (int) $this->state['created'][ $menu_key ];
				if ( ! wp_get_nav_menu_object( $menu_id ) || ! empty( $this->state['menus_done'] ) ) {
					continue; // Finished or removed by the user.
				}
			} else {
				$existing = wp_get_nav_menu_object( $menu['name'] );
				$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $menu['name'] );
				if ( is_wp_error( $menu_id ) ) {
					$this->errors[] = 'Could not create menu ' . $menu['name'];
					continue;
				}
				$this->state['created'][ $menu_key ] = $menu_id;
				if ( empty( $locations[ $location ] ) ) {
					$locations[ $location ] = $menu_id;
				}
				if ( $existing ) {
					continue;
				}
			}

			$parents = array();
			foreach ( $menu['items'] as $position => $item ) {
				list( $label, $target ) = $item;
				$item_key               = "$menu_key:$position";
				if ( isset( $this->state['created'][ $item_key ] ) ) {
					$parents[ $label ] = $this->state['created'][ $item_key ];
					continue;
				}
				$args = array(
					'menu-item-title'     => $label,
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position + 1,
					'menu-item-parent-id' => ! empty( $item[2] ) && isset( $parents[ $item[2] ] ) ? $parents[ $item[2] ] : 0,
					'menu-item-classes'   => isset( $item[3] ) ? $item[3] : '',
				);
				if ( 0 === strpos( $target, '@id:' ) ) {
					$object = (int) $this->resolve( $target );
					if ( ! $object ) {
						continue;
					}
					$args['menu-item-type']      = 'post_type';
					$args['menu-item-object']    = get_post_type( $object );
					$args['menu-item-object-id'] = $object;
				} else {
					$args['menu-item-type'] = 'custom';
					$args['menu-item-url']  = 0 === strpos( $target, '@home:' ) ? home_url( '/' . substr( $target, 6 ) ) : $target;
				}
				$item_id = wp_update_nav_menu_item( $menu_id, 0, wp_slash( $args ) );
				if ( is_wp_error( $item_id ) ) {
					$this->errors[] = "Menu item $label: " . $item_id->get_error_message();
					continue;
				}
				$parents[ $label ]                   = $item_id;
				$this->state['created'][ $item_key ] = $item_id;
			}
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		if ( ! $this->errors ) {
			$this->state['menus_done'] = true;
		}
	}

	private function verify_content() {
		$first_run = empty( $this->state['done'] ) && empty( $this->state['verified_once'] );
		foreach ( $this->expected as $item ) {
			if ( ! $this->has_value( $item[0], $item[1] ) ) {
				$this->errors[] = "Field not saved: {$item[0]} / {$item[1]}";
			}
		}
		if ( $first_run ) {
			foreach ( $this->state['created'] as $key => $id ) {
				if ( 0 !== strpos( $key, 'menu:' ) && ! get_post( $id ) ) {
					$this->errors[] = "Content missing: $key";
				}
			}
			$data = require __DIR__ . '/data.php';
			foreach ( array_merge( array_keys( $data['entries'] ), array_keys( $data['pages'] ) ) as $key ) {
				if ( ! $this->id( $key ) ) {
					$this->errors[] = "Content missing: $key";
				}
			}
			if ( (int) get_option( 'page_on_front' ) !== $this->id( 'home' ) ) {
				$this->errors[] = 'Front page was not set.';
			}
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			foreach ( array_keys( $data['menus'] ) as $location ) {
				if ( empty( $locations[ $location ] ) ) {
					$this->errors[] = "Menu not assigned: $location";
				}
			}
			if ( ! $this->errors ) {
				$this->state['verified_once'] = true;
			}
		}
	}
}

Avenix_Demo_Import::init();
