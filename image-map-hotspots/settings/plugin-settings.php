<?php
if (!defined('ABSPATH'))
   exit;
?>
<div class="imh-6310">
   <h1>Plugin Settings</h1>
   <?php

   wp_enqueue_media();


   $font_awesome = imh_6310_get_option('imh_6310_font_awesome_status');
   $closeIcon = imh_6310_get_close_icon();
   $desktopSize = imh_6310_get_size_option('imh_6310_desktop_size', 30);
   $mobileSize = imh_6310_get_size_option('imh_6310_mobile_size', 20);
   $iPadSize = imh_6310_get_size_option('imh_6310_ipad_size', $mobileSize);

   if (!empty($_POST['update']) && $_POST['update'] == 'Update') {
      $nonce = isset($_REQUEST['_wpnonce']) ? sanitize_text_field(wp_unslash($_REQUEST['_wpnonce'])) : '';
      if (!current_user_can(imh_6310_get_user_roles()) || !wp_verify_nonce($nonce, 'imh-6310-nonce-update')) {
         wp_die(esc_html__('You do not have sufficient permissions to access this page.'));
      } else {
         //fontawesome status: only 1 (inactive) or 2 (active) allowed
         $font_awesome = (isset($_POST['font_awesome']) && (int) $_POST['font_awesome'] === 1) ? 1 : 2;
         imh_6310_set_option('imh_6310_font_awesome_status', $font_awesome);

         //Close icon: must be a valid http(s) URL, otherwise fall back to default
         $postedIcon = isset($_POST['imh_6310_close_icon']) ? esc_url_raw(trim(wp_unslash($_POST['imh_6310_close_icon'])), array('http', 'https')) : '';
         imh_6310_set_option('imh_6310_close_icon', $postedIcon);
         $closeIcon = $postedIcon ? $postedIcon : imh_6310_plugin_dir_url . 'assets/images/close.png';

         //Sizes: positive integers only
         $desktopSize = isset($_POST['imh_6310_desktop_size']) ? absint($_POST['imh_6310_desktop_size']) : 0;
         $iPadSize = isset($_POST['imh_6310_ipad_size']) ? absint($_POST['imh_6310_ipad_size']) : 0;
         $mobileSize = isset($_POST['imh_6310_mobile_size']) ? absint($_POST['imh_6310_mobile_size']) : 0;
         imh_6310_set_option('imh_6310_desktop_size', $desktopSize);
         imh_6310_set_option('imh_6310_ipad_size', $iPadSize);
         imh_6310_set_option('imh_6310_mobile_size', $mobileSize);

         $desktopSize = $desktopSize ? $desktopSize : 30;
         $mobileSize = $mobileSize ? $mobileSize : 20;
         $iPadSize = $iPadSize ? $iPadSize : $mobileSize;
      }
   }
   ?>
   <form action="" method="post">
      <?php wp_nonce_field("imh-6310-nonce-update") ?>
      <div class="imh-6310-modal-body-form">
         <table width="100%" cellpadding="10" cellspacing="0">
            <tr>
               <td width="200px">
                  <b>Font Awesome Activation:</b><br />
               </td>
               <td width="500px" colspan="2">
                  <input type="radio" name="font_awesome" value="2" checked> Active &nbsp;&nbsp;&nbsp;
                  <input type="radio" name="font_awesome" value="1" <?php echo ((int) $font_awesome === 1) ? ' checked' : '' ?>> Inactive
               </td>
            </tr>
            <tr>
               <td width="200px"><b>Change Close Icon</b></td>
               <td width="500px">
                  <input type="text" required name="imh_6310_close_icon" id="close-icon-src" value="<?php echo esc_attr($closeIcon) ?>" class="imh-form-input lg">
                  <input type="button" id="close-icon" value="Change Image" class="imh-6310-btn-success">
               </td>
               <td>
                  <img src="<?php echo esc_url($closeIcon) ?>" width="40" />
               </td>
            </tr>
            <tr>
               <td width="200px"><b>Close Icon Size in Desktop</b></td>
               <td width="500px">
                  <input type="number" required min="10" name="imh_6310_desktop_size" id="close-icon-src" value="<?php echo esc_attr($desktopSize) ?>" class="imh-form-input lg">
               </td>
            </tr>
            <tr>
               <td width="200px"><b>Close Icon Size in iPad</b></td>
               <td width="500px">
                  <input type="number" required min="10" name="imh_6310_ipad_size" id="close-icon-src" value="<?php echo esc_attr($iPadSize) ?>" class="imh-form-input lg">
               </td>
            </tr>
            <tr>
               <td width="200px"><b>Close Icon Size in Mobile</b></td>
               <td width="500px">
                  <input type="number" required min="10" name="imh_6310_mobile_size" id="close-icon-src" value="<?php echo esc_attr($mobileSize) ?>" class="imh-form-input lg">
               </td>
            </tr>
            <tr>
               <td colspan="3">
                  <input type="submit" name="update" class="imh-6310-btn-primary imh-margin-right-10" value="Update" />
               </td>
            </tr>
         </table>
      </div>
      <br class="imh-6310-clear" />
   </form>

   <script type="text/javascript">
      jQuery(document).ready(function() {
         jQuery("body").on("click", "#close-icon", function(e) {
            e.preventDefault();
            var image = wp
               .media({
                  title: "Upload Image",
                  multiple: false,
               })
               .open()
               .on("select", function(e) {
                  var uploaded_image = image.state().get("selection").first();
                  var image_url = uploaded_image.toJSON().url;
                  jQuery("#close-icon-src").val(image_url);
               });

            jQuery("#imh_6310_add_new_media").css({
               "overflow-x": "hidden",
               "overflow-y": "auto",
            });
         });
      })
   </script>