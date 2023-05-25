<?php

if ( ! function_exists( 'sue_get_roles' ) ) {
	function sue_get_roles( $remove_roles = [] ) {
		global $wp_roles;

		$all_roles = $wp_roles->roles;
		$rolesArr  = [];
		foreach ( $all_roles as $role_Slug => $role_detail ) {
			$rolesArr[ $role_Slug ] = $role_detail['name'];
		}

		// Remove un-necessary roles
		foreach ( $remove_roles as $remove_role ) {
			unset( $rolesArr[ $remove_role ] );
		}

		ksort( $rolesArr );

		return $rolesArr;
	}
}

if ( ! function_exists( 'sue_get_selected_roles' ) ) {
	function sue_get_selected_roles() {
		$options        = get_option( 'sue_send_users_email' );
		$selected_roles = $options['email_send_roles'] ?? '';

		$selected_roles   = explode( ',', $selected_roles );
		$selected_roles[] = 'administrator';

		return $selected_roles;
	}
}

if ( ! function_exists( 'sue_add_email_capability_to_roles' ) ) {
	function sue_add_email_capability_to_roles( $new_roles ) {
		$all_roles = sue_get_roles( [ 'administrator' ] );
		$new_roles = explode( ',', $new_roles );

		// First remove capability from all roles except administrator
		foreach ( $all_roles as $role_slug => $name ) {
			$role = get_role( $role_slug );
			if ( $role ) {
				$role->remove_cap( SEND_USERS_EMAIL_SEND_MAIL_CAPABILITY );
			}
		}

		// Now add capability to new roles
		foreach ( $new_roles as $new_role ) {
			$role = get_role( $new_role );
			if ( $role ) {
				$role->add_cap( SEND_USERS_EMAIL_SEND_MAIL_CAPABILITY );
			}
		}
	}
}

if ( ! function_exists( 'sue_get_plugin_url' ) ) {
	function sue_get_plugin_url( $file = '' ) {
		return SEND_USERS_EMAIL_PLUGIN_BASE_URL . $file;
	}
}

if ( ! function_exists( 'sue_get_asset_url' ) ) {
	function sue_get_asset_url( $file = '' ) {
		return SEND_USERS_EMAIL_PLUGIN_BASE_URL . '/assets/' . $file;
	}
}

if ( ! function_exists( 'sue_get_date_range_interval' ) ) {
	function sue_get_past_dates_range_interval( $interval_days = 1 ) {

		$dates = [];

		for ( $i = 0; $i < $interval_days; $i ++ ) {
			$endDate = new \DateTime( "-$i days" );
			$dates[] = $endDate->format( 'Y-m-d' );
		}

		return array_reverse( $dates );
	}
}

if ( ! function_exists( 'sue_get_email_theme_scheme' ) ) {
	function sue_get_email_theme_scheme() {

		return [
			'default',
			'blue',
			'green',
			'pink',
			'purple',
			'red',
			'yellow',
		];
	}
}

if ( ! function_exists( 'sue_remove_caption_shortcode' ) ) {
	function sue_remove_caption_shortcode( $content ) {

		return preg_replace( '%(\[caption\b[^\]]*\](.*?)(\[\/caption]))%', '$2', $content );
	}
}