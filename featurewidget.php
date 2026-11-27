<?php

class DynamicCTAFeaturedWidget extends WP_Widget
{
	function DynamicCTAFeaturedWidget()
	{
		$widget_ops = array('classname' => 'DynamicCTAFeaturedWidget', 'description' => 'Displays a widget promoting a product' );
		$this->WP_Widget('DynamicCTAFeaturedWidget', 'Featured CTA Widget', $widget_ops);
	}
	
	function form($instance)
	{
		$instance = wp_parse_args( (array) $instance, array( 'title' => '', 'description' => '', 'footer' => '' ) );
		$title = $instance['title'];
		$description = $instance['description'];
		$footer = $instance['footer'];
?>
<p>
	<label for="<?php echo $this->get_field_id('title'); ?>">
		Title: 
		<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo attribute_escape($title); ?>" />
	</label>
</p>
<p>
	<label for="<?php echo $this->get_field_id('description'); ?>">
		Body: 
		<textarea class="widefat" rows="6" cols="20" id="<?php echo $this->get_field_id('description'); ?>" name="<?php echo $this->get_field_name('description'); ?>" type="text"><?php echo attribute_escape($description); ?></textarea>
	</label>
</p>
<p>
	<label for="<?php echo $this->get_field_id('footer'); ?>">
		Footer: 
		<input class="widefat" id="<?php echo $this->get_field_id('footer'); ?>" name="<?php echo $this->get_field_name('footer'); ?>" type="text" value="<?php echo attribute_escape($footer); ?>" />
	</label>
</p>
<?php
  }
 
	function update($new_instance, $old_instance)
	{
		$instance = $old_instance;
		$instance['title'] = $new_instance['title'];
		$instance['description'] = $new_instance['description'];
		$instance['footer'] = $new_instance['footer'];
		return $instance;
	}
	
	function widget($args, $instance)
	{
		extract($args, EXTR_SKIP);
		
		//echo $before_widget;
		$title = empty($instance['title']) ? ' ' : apply_filters('widget_title', $instance['title']);
		$description = empty($instance['description']) ? ' ' : apply_filters('widget_title', $instance['description']);
		$footer = empty($instance['footer']) ? ' ' : apply_filters('widget_title', $instance['footer']);
		if (!empty($title))
			echo $before_title . $title . $after_title;;
		
		// WIDGET CODE GOES HERE
		?>
    <div class="sidebar-cta feature-graphic">
        <h1><?php echo $title; ?></h1>
        <div class="sidebar-des"><?php echo $description; ?></div>
        <div class="sidebarfooter">
        	<div class="sidebarfooter-left"><?php echo $footer; ?></div>
	        <div class="sidebarfooter-right"><span><a href="/go-track-demo/">learn More</a></span></div>
        </div>
    </div>
        <?php
	
		//echo $after_widget;
	}
 
}

add_action( 'widgets_init', create_function('', 'return register_widget("DynamicCTAFeaturedWidget");') );?>