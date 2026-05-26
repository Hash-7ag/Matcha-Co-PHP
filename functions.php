<?php
function matcha_enqueue_assets() {
    // Подключаем собранный CSS от Vite
    wp_enqueue_style(
        'matcha-style',
        get_template_directory_uri() . '/public/assets/main.css',
        [],
        '1.0'
    );

    // Подключаем собранный JS от Vite
    wp_enqueue_script(
        'matcha-script',
        get_template_directory_uri() . '/public/assets/main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'matcha_enqueue_assets');

// Скрываем лишние пункты меню для Editor
function matcha_hide_menu_for_editor() {
    if ( current_user_can('editor') && !current_user_can('administrator') ) {
        remove_menu_page('tools.php');
        remove_menu_page('options-general.php');
        remove_menu_page('themes.php');
        remove_menu_page('plugins.php');
        remove_menu_page('users.php');
        remove_menu_page('edit-comments.php');
    }
}
add_action('admin_menu', 'matcha_hide_menu_for_editor', 999);

// Переадресуем Editor на Posts после входа
function matcha_editor_redirect($redirect_to, $request, $user) {
    if ( isset($user->roles) && in_array('editor', $user->roles) ) {
         return admin_url('edit.php?post_type=tea');
    }
    return $redirect_to;
}
add_filter('login_redirect', 'matcha_editor_redirect', 10, 3);

// Кастомный тип записей — Teas
function matcha_register_tea_post_type() {
    register_post_type('tea', array(
        'labels' => array(
            'name'          => 'Teas',
            'singular_name' => 'Tea',
            'add_new'       => 'Add New Tea',
            'add_new_item'  => 'Add New Tea',
            'edit_item'     => 'Edit Tea',
            'all_items'     => 'All Teas',
        ),
        'public'       => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-coffee',
        'supports'     => array('title', 'thumbnail'),
        'menu_position' => 5,
    ));
}
add_action('init', 'matcha_register_tea_post_type');

function matcha_hide_adminbar() {
    if ( !current_user_can('administrator') ) {
        show_admin_bar(false);
    }
}
add_action('after_setup_theme', 'matcha_hide_adminbar');