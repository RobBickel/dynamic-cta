<?php
/*
Plugin Name: Dynamic CTA
Plugin URI: http://BickelSandhuConsulting.com
Description: Add some content to the bottom of each post.
Version: 1.1
Author: Rob Bickel
Author URI: http://BickelSandhuConsulting.com/portfolio/
License: Commercial
*/

include("spintax.class.php");
include("contactwidget.php");
include("featurewidget.php");
include("ctawidget.php");

if( !function_exists("DynamicCTA_bottom_of_every_post")){
	function DynamicCTA_bottom_of_every_post($content)
	{
		$options = get_option('wp_dynamiccta_option_group');
		$links = $options["links"];
		$spintax = new Spintax();
		if( !is_page( ) )
		{
			$categories = get_the_category();

			$separator = ' ';
			if($categories)
			{
				$category = $categories[0];
//				if($category->name != 'Homepage Slider' && $category->name != 'Uncategorized')
				if(isset($links[$category->slug]))
				{
					$id = $links[$category->slug];
					$spun = $spintax->spin("{Learn more about |Read more about | Inquire about } \"". $category->name."\"");

					$button = '<br/><a style="border: 0;margin: 0;padding: 8px 12px;background: url(\'http://bickelsandhuconsulting.com/wp-content/themes/Karma/images/_global/global-sprite-gradients.png\') 0 -46px repeat-x;cursor: pointer;letter-spacing: 1px;text-transform: uppercase;color: #DDD;outline: none;border: 1px solid #000;display: block;width:100%;font-size: 1em;font-family: Lucida Sans Unicode,Lucida Grande,sans-serif;text-align:center;" href="'.get_permalink( $id ).'" rel="nofollow"><span>'.$spun.'</span></a>';

					$content .= $button; 
				}
			}
		}
		return $content;
	}

	add_filter('the_content', 'DynamicCTA_bottom_of_every_post');
}

if( !function_exists("DynamicCTA_CronSocial"))
{
	function DynamicCTA_ShareToSocial($post_id, $name)
	{
		$post = get_post($post_id);
		include("../social/social.php");
		include("../social/lib/social/aggregation/queue.php");
		$Social = new Social();
		if ($Social->broadcasting_enabled_for_post_type($post->post_type)) 
		{
			Social_Aggregation_Queue::factory()->add($post->ID)->save();
		}
	}
	
	function DynamicCTA_CronSocial()
        {
                global $post;
                $now = date("Y-m-d H:i:s");
                $h = date("H:i:s");
                $PostID = $post->ID;
               
                for($i = 1; $i < 5; $i++)
                {
                        $timestamp = strtotime(date("Y-m-d H:i:s", strtotime($now)) . " +$i weekdays +$i hours $h");
                        wp_schedule_single_event($timestamp, 'DynamicCTA_ShareToSocial', array($PostID, $i));
                }
        }
	
	add_action('wp_insert_post', 'DynamicCTA_CronSocial');
}

if( !function_exists("DynamicCTA_DeleteCron"))
{
	function DynamicCTA_DeleteCron()
	{
		global $post;
		$PostID = $post->ID;
		for($i = 1; $i < 5; $i++)
		{
			$timestamp = strtotime(date("Y-m-d H:i:s", strtotime($now)) . " +$i weekdays +$i hours $h");
			wp_clear_scheduled_hook('DynamicCTA_ShareToSocial', array($PostID, $i));
		}
	}
	add_action('deleted_post', 'DynamicCTA_DeleteCron');
}


function wp_dynamiccta_register_settings() 
{
	register_setting( 'wp_dynamiccta_option_group', 'wp_dynamiccta_option_group' );
	require_once ('wp_autoupdate.php');
	new wp_auto_update ('1.2', 'http://bickelsandhuconsulting.com/update.php', plugin_basename(__FILE__));
}

function wp_dynamiccta_plugin_menu() 
{
	add_menu_page( 'Dynamic CTA', 'Dynamic CTA', 'manage_options', 'wp_dynamiccta_plugin_menu', 'wp_dynamiccta_plugin_menu_content' );
}

function wp_dynamiccta_plugin_menu_content() 
{
	if ( !current_user_can( 'manage_options' ) )  {
		wp_die( __( 'You do not have sufficient permissions to access this page.' ) );
	}
	$categories = get_categories(array('type' => 'post','child_of' => 0,'orderby' => 'name','order' => 'ASC','hide_empty' => true));
	if(isset($_POST["links"]))
	{
		foreach($categories as $category) 
		{
			if($_POST["links"][$category->slug] == '')
				{
					unset($_POST["links"][$category->slug]);
				}
		}
		
		$options["links"] = $_POST["links"];
		update_option( 'wp_dynamiccta_option_group', $options );
		$Message = 'Settings saved successfully.';
	}
	else
	{
		$options = get_option('wp_dynamiccta_option_group');	
	}
	$links = $options["links"];	
	echo '<div class="wrap"><div id="icon-users" class="icon32"></div><h2>Call To Action Mapping</h2>';

	if(isset($Message))
		echo '<div id="message" class="updated"><p>'.$Message.'</p></div>';

	echo '<form action="'. $_SERVER["REQUEST_URI"] .'" method="post"><table class="form-table"><tbody>';
	$pages = get_pages();
	
	foreach($categories as $category) 
	{
		$slug = $links[$category->slug];
		echo '<tr><td>'.$category->name.'</td><td><select name="links['.$category->slug.']" id="links['.$category->slug.']"><option value="">'.esc_attr( __( 'Select page' ) ).'</option>';
		foreach ( $pages as $page ) 
		{
  			$option = '<option';
			if($slug == $page->ID)
				$option .= ' selected="selected"';
			$option .= ' value="' . $page->ID . '">'.$page->post_title.'</option>';
			echo $option;
		}
		echo '</select></td></tr>';
	}

	echo '</tbody></table><input name="Submit" type="submit" value="Save Changes" class="button-primary" /></form></div>';
}

if ( is_admin() )
{ 
	add_action( 'admin_menu', 'wp_dynamiccta_plugin_menu' );
	add_action( 'admin_init', 'wp_dynamiccta_register_settings' );
}

function prefix_add_my_stylesheet() {
	// Respects SSL, Style.css is relative to the current file
	wp_register_style( 'prefix-style', plugins_url('css/style.css', __FILE__) );
	wp_enqueue_style( 'prefix-style' );
}

add_action( 'wp_enqueue_scripts', 'prefix_add_my_stylesheet', 12 );

?>