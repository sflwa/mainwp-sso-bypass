
/*
Plugin Name: MainWP SSO Auto-Login Bypass
Description: Allows MainWP auto-login to bypass the standard SSO redirection.
*/

// Check if MainWP Child Plugin is active before proceeding
if ( ! defined( 'MAINWP_CHILD_PLUGIN_DIR' ) ) {
    return;
}

// Higher priority to run before most SSO plugins
add_action( 'init', 'mwp_sso_bypass_check', 1 );

function mwp_sso_bypass_check() {
    // 1. Check for a MainWP Auto-Login Request
    // This part is crucial and requires knowing the specific MainWP Child
    // request parameters for auto-login.
    // For demonstration, we'll check for a general 'mainwp_autologin' action 
    // or a known MainWP query param.

    $is_mainwp_autologin = false;

    // Check if the current request path matches the typical login handler
    if ( strpos( $_SERVER['REQUEST_URI'], 'wp-login.php' ) !== false || strpos( $_SERVER['REQUEST_URI'], 'wp-admin' ) !== false ) {
        // You would need to use a more precise check, like verifying a nonce
        // or a signature that only MainWP would know.
        // E.g., check for a specific, temporary MainWP auto-login query parameter
        // sent by the Dashboard. For security, you should NOT rely on just a generic 'mainwp' flag.
        
        // **Consult the MainWP Child documentation or API for the exact auto-login check.**
        // For example, if you know the auto-login process hits an admin-ajax action:
        if ( defined( 'DOING_AJAX' ) && DOING_AJAX && isset( $_REQUEST['action'] ) && $_REQUEST['action'] === 'mainwp_autologin' ) {
            $is_mainwp_autologin = true;
        }

        // You may need to inspect $_GET and $_POST for MainWP-specific variables
        // if the auto-login is not a simple AJAX call.
    }

    if ( $is_mainwp_autologin ) {
        // 2. Implement the Bypass
        
        // **If the SSO plugin uses the `login_redirect` filter:**
        // This filter is often used to redirect *after* a successful login.
        add_filter( 'login_redirect', 'mwp_allow_login_redirect', 10, 3 );
        
        // **If the SSO plugin uses an earlier hook to redirect (most common for "force login"):**
        // You need to remove the SSO plugin's action/filter that causes the redirection.
        // This is complex because you need to know the SSO plugin's exact hook, function name, and priority.
        
        // Example (hypothetical, replace with your SSO plugin's details):
        // global $sso_plugin_object;
        // remove_action( 'login_init', array( $sso_plugin_object, 'force_sso_redirect' ), 0 );

        // A less intrusive method is to temporarily disable the SSO's redirect.
        // Some SSO plugins offer a specific filter or constant to disable the enforcement, 
        // especially for known admin requests. Check your SSO plugin's documentation!
    }
}

/**
 * Ensures the auto-login redirects to the expected MainWP destination,
 * not an SSO-forced destination.
 */
function mwp_allow_login_redirect( $redirect_to, $request, $user ) {
    // Check if the user is a WP_User object and has the necessary capabilities
    if ( is_a( $user, 'WP_User' ) && user_can( $user, 'manage_options' ) ) {
        // MainWP's auto-login typically sets a specific $redirect_to value.
        // You can simply return the original $redirect_to to let MainWP handle it.
        return $redirect_to;
    }
    return $redirect_to;
}

