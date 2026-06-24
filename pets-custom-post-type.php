<?php

/*
  Plugin Name: Pet Adoption (Custom Post Type)
  Version: 1.0
  Author: Brad
  Author URI: https://www.udemy.com/user/bradschiff/
*/

if (! defined('ABSPATH')) exit; // Exit if accessed directly

define('PETADOPTION_PATH', plugin_dir_path(__FILE__));

add_action('init', 'ourInit');

function ourInit()
{
  register_post_type('pet', array(
    'label' => 'Pets',
    'public' => true,
    'menu_icon' => 'dashicons-buddicons-activity',
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'custom-fields')
  ));
}

register_activation_hook(__FILE__, 'pets_plugin_activate');
register_deactivation_hook(__FILE__, 'pets_plugin_deactivate');
function pets_plugin_activate()
{
  // First, we "add" the custom post type via the above written function.
  // Note: "add" is written with quotes, as CPTs don't get added to the DB,
  // They are only referenced in the post_type column with a post entry,
  // when you add a post of this CPT.
  ourInit();

  // ATTENTION: This is *only* done during plugin activation hook in this example!
  // You should *NEVER EVER* do this on every page load!!
  flush_rewrite_rules();
}

function pets_plugin_deactivate()
{
  // This is *only* done during plugin deactivation hook in this example!
  // You should *NEVER EVER* do this on every page load!!
  flush_rewrite_rules();
}

add_filter('template_include', function ($template) {
  if (is_page('pet-adoption')) {
    return PETADOPTION_PATH . 'inc/template-pets.php';
  }
  return $template;
}, 99);

add_action('wp_enqueue_scripts', function () {
  if (is_page('pet-adoption')) {
    wp_enqueue_style('petadoptioncss', PETADOPTION_PATH . 'pet-adoption.css');
  }
});

require_once PETADOPTION_PATH . 'inc/CreatePets.php';

/*
    Uncomment the following "add_action" line of code, and then
    load / refresh the admin dashboard to automatically insert 10
    pet posts. Feel free to increase the number from 10 to a larger
    number on line #52. Once you are happy with the number of pet
    posts you have you can re-comment the line below to stop adding
    new pets on each reload.
*/

// add_action('admin_head', 'insertPetPosts');

function insertPetPosts()
{
  for ($i = 0; $i < 10; $i++) {
    $pet = generatePet();

    wp_insert_post(array(
      'post_type' => 'pet',
      'post_title' => $pet['name'],
      'post_status' => 'publish',
      'meta_input' => array(
        'species' => $pet['species'],
        'favFood' => $pet['favFood'],
        'birthYear' => $pet['birthyear'],
        'weight' => $pet['weight'],
        'favColor' => $pet['favColor'],
        'favHobby' => $pet['favHobby']
      )
    ));
  }
}
