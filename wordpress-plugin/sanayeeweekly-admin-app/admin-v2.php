<?php
/* سنایي اونیز Admin App v2 — replace the default WordPress admin shell with an app-first Pashto panel. */
if (!defined('ABSPATH')) { exit; }
add_action('admin_menu','swav2_replace_admin_page',100);
add_filter('show_admin_bar','swav2_toolbar_off',PHP_INT_MAX);
add_action('admin_head','swav2_hide_wp_shell',100);
add_action('admin_post_swav2_save','swav2_save');
add_action('admin_post_swav2_delete','swav2_delete');
add_action('admin_post_swav2_upload','swav2_upload');
add_action('admin_post_swav2_delete_media','swav2_delete_media');
add_action('admin_post_swav2_category','swav2_category');
add_action('admin_post_swav2_category_delete','swav2_category_delete');
add_action('admin_post_swav2_comment_action','swav2_comment_action');
add_action('admin_post_swav2_user_create','swav2_user_create');
add_action('admin_post_swav2_menu_create','swav2_menu_create');
add_action('admin_post_swav2_menu_add_item','swav2_menu_add_item');
add_action('admin_post_swav2_menu_delete_item','swav2_menu_delete_item');
add_action('admin_post_swav2_menu_assign','swav2_menu_assign');
add_action('admin_post_swav2_settings_save','swav2_settings_save');

function swav2_screen(){return is_admin() && isset($_GET['page']) && sanitize_key(wp_unslash($_GET['page']))==='sanayeeweekly-admin-app';}
function swav2_toolbar_off($show){return swav2_screen()?false:$show;}
function swav2_hide_wp_shell(){if(!swav2_screen())return;echo '<style id="swav2-no-wp-bar">#wpadminbar,#adminmenumain,#adminmenuwrap,#adminmenuback,#screen-meta-links,#screen-meta,#wpfooter{display:none!important}html.wp-toolbar{padding-top:0!important}body.wp-admin{padding-top:0!important;background:#f2f7f9!important}#wpcontent,#wpbody,#wpbody-content{margin:0!important;padding:0!important;min-height:100vh!important}.update-nag,.notice:not(.swav2-notice),.updated:not(.swav2-notice),.error:not(.swav2-notice){display:none!important}</style>';}
function swav2_replace_admin_page(){remove_menu_page('sanayeeweekly-admin-app');add_menu_page('سنایي اونیز','سنایي اونیز','edit_posts','sanayeeweekly-admin-app','swav2_render','dashicons-smartphone',3);}
function swav2_url($tab='home',$args=array()){return add_query_arg(array_merge(array('page'=>'sanayeeweekly-admin-app','tab'=>$tab),$args),admin_url('admin.php'));}
function swav2_back($tab,$notice){wp_safe_redirect(swav2_url($tab,array('notice'=>$notice)));exit;}
function swav2_allowed($tab){
 $caps=array(
  'home'=>'edit_posts','publish'=>'edit_posts','posts'=>'edit_posts',
  'pages'=>'edit_pages','media'=>'upload_files','categories'=>'manage_categories',
  'menus'=>'edit_theme_options','comments'=>'moderate_comments',
  'users'=>'list_users','settings'=>'manage_options'
 );
 return current_user_can(isset($caps[$tab])?$caps[$tab]:'edit_posts');
}
function swav2_render(){
 if(!current_user_can('edit_posts'))wp_die('دې برخې ته د ننوتلو اجازه نه لرئ.','اجازه نشته',array('response'=>403));
 $tab=sanitize_key(wp_unslash($_GET['tab']??'home'));
 $tabs=array(
  'home'=>'لنډیز','publish'=>'نوی خبر','posts'=>'خبرونه',
  'media'=>'انځورونه او فایلونه','categories'=>'کټګورۍ',
  'menus'=>'مېنو','comments'=>'نظرونه','users'=>'کارنان',
  'settings'=>'تنظیمات','pages'=>'پاڼې'
 );
 if(!isset($tabs[$tab])||!swav2_allowed($tab))$tab='home';
 $u=wp_get_current_user();
 $initial=function_exists('mb_substr')?mb_substr(($u->display_name?:$u->user_login),0,1):substr(($u->display_name?:$u->user_login),0,1);
 $logo_id=(int)get_theme_mod('custom_logo');
 $logo=$logo_id?wp_get_attachment_image_url($logo_id,'thumbnail'):'';
 $menu_items=array(
  'home'=>array('لنډیز','▦'),
  'posts'=>array('خبرونه','▤'),
  'publish'=>array('نوی خبر','＋'),
  'media'=>array('انځورونه او فایلونه','▧'),
  'categories'=>array('کټګورۍ','▥'),
  'menus'=>array('مېنو','☷'),
  'comments'=>array('نظرونه','▱'),
  'users'=>array('کارنان','♙'),
  'settings'=>array('د ویبپاڼې تنظیمات','⚙'),
  'pages'=>array('پاڼې','▣')
 );
 echo '<div class="swav2" dir="rtl"><style>'.swav2_css().'</style>';
 echo '<div class="swav2-drawer-backdrop" data-swav2-backdrop aria-hidden="true"></div>';
 echo '<aside class="swav2-drawer" id="swav2-drawer" aria-hidden="true">';
 echo '<div class="swav2-drawer-head">';
 if($logo)echo '<img class="swav2-drawer-logo" src="'.esc_url($logo).'" alt="سنایي اونیز">';
 else echo '<span class="swav2-logo">س</span>';
 echo '<div class="swav2-drawer-brand"><b>سنایي اونیز</b><small>د خپرونو مدیریتي مرکز</small></div>';
 echo '<button type="button" class="swav2-drawer-close" data-swav2-close aria-label="مېنو بندول">×</button></div>';
 echo '<div class="swav2-drawer-profile"><span class="swav2-avatar">'.esc_html($initial).'</span><span><b>'.esc_html($u->display_name?:$u->user_login).'</b><small>مدیریتي حساب</small></span></div>';
 echo '<nav class="swav2-drawer-nav" aria-label="اصلي مېنو">';
 foreach($menu_items as $key=>$item){
  if(!swav2_allowed($key))continue;
  echo '<a class="'.($tab===$key?'active':'').'" href="'.esc_url(swav2_url($key)).'"><span class="swav2-menu-icon">'.esc_html($item[1]).'</span><span>'.esc_html($item[0]).'</span>'.($tab===$key?'<span class="swav2-menu-active" aria-hidden="true"></span>':'').'</a>';
 }
 echo '</nav><div class="swav2-drawer-foot">';
 echo '<a href="'.esc_url(home_url('/')).'" target="_blank" rel="noopener"><span>↗</span> ویب‌سایټ لیدل</a>';
 echo '<a class="swav2-logout" href="'.esc_url(wp_logout_url(wp_login_url())).'"><span>⇥</span> حساب څخه وتل</a>';
 echo '</div></aside>';
 echo '<header class="swav2-appbar">';
 echo '<button type="button" class="swav2-menu-toggle" data-swav2-open aria-label="مېنو پرانیستل" aria-expanded="false" aria-controls="swav2-drawer"><span></span><span></span><span></span></button>';
 if($logo)echo '<img class="swav2-appbar-logo" src="'.esc_url($logo).'" alt="">';
 else echo '<span class="swav2-appbar-logo swav2-logo-letter">س</span>';
 echo '<div class="swav2-appbar-brand"><b>سنایي اونیز</b><small>د خپرونو مدیریتي مرکز</small></div>';
 echo '<span class="swav2-appbar-user" title="'.esc_attr($u->display_name?:$u->user_login).'">'.esc_html($initial).'</span>';
 echo '</header>';
 echo '<main class="swav2-main"><div class="swav2-page-title"><div><small>سنایي اونیز</small><h1>'.esc_html($tabs[$tab]).'</h1></div><time>'.esc_html(wp_date('j F Y')).'</time></div>';
 swav2_notice();
 switch($tab){
  case 'publish':swav2_editor();break;
  case 'posts':swav2_content_list('post');break;
  case 'pages':swav2_content_list('page');break;
  case 'media':swav2_media();break;
  case 'categories':swav2_categories();break;
  case 'menus':swav2_menus();break;
  case 'comments':swav2_comments();break;
  case 'users':swav2_users();break;
  case 'settings':swav2_settings();break;
  default:swav2_home();
 }
 echo '</main></div>';
 echo '<script>(function(){var root=document.querySelector(".swav2");if(!root)return;var drawer=root.querySelector(".swav2-drawer"),backdrop=root.querySelector("[data-swav2-backdrop]"),open=root.querySelector("[data-swav2-open]"),close=root.querySelector("[data-swav2-close]");if(!drawer||!backdrop||!open||!close)return;function show(){drawer.classList.add("is-open");backdrop.classList.add("is-visible");drawer.setAttribute("aria-hidden","false");open.setAttribute("aria-expanded","true");document.documentElement.classList.add("swav2-drawer-open");document.body.classList.add("swav2-drawer-open");}function hide(){drawer.classList.remove("is-open");backdrop.classList.remove("is-visible");drawer.setAttribute("aria-hidden","true");open.setAttribute("aria-expanded","false");document.documentElement.classList.remove("swav2-drawer-open");document.body.classList.remove("swav2-drawer-open");}open.addEventListener("click",show);close.addEventListener("click",hide);backdrop.addEventListener("click",hide);document.addEventListener("keydown",function(e){if(e.key==="Escape")hide();});drawer.querySelectorAll("a").forEach(function(a){a.addEventListener("click",hide);});})();</script>';
}
function swav2_notice(){
 $n=sanitize_key(wp_unslash($_GET['notice']??''));if(!$n)return;$m=array('saved'=>'بدلونونه خوندي شول.','published'=>'خبر خپور شو.','draft'=>'مسوده خوندي شوه.','deleted'=>'توکی حذف شو.','uploaded'=>'فایلونه پورته شول.','warning'=>'ځینې فایلونه پورته نه شول.','failed'=>'عملیات بشپړ نه شول؛ معلومات او د فایل اندازه وګورئ.');$class=in_array($n,array('saved','published','draft','deleted','uploaded'),true)?'ok':'warn';echo '<div class="swav2-notice '.$class.'">'.esc_html($m[$n]??'عملیات بشپړ شول.').'</div>';$errors=get_transient('swav2-errors-'.get_current_user_id());if(is_array($errors)&&$errors){echo '<ul class="swav2-notice warn">';foreach($errors as $e)echo '<li>'.esc_html($e).'</li>';echo '</ul>';delete_transient('swav2-errors-'.get_current_user_id());}
}
function swav2_home(){
 $p=wp_count_posts('post');$a=wp_count_posts('attachment');echo '<section class="swav2-stats"><div><b>'.esc_html(number_format_i18n((int)$p->publish)).'</b><small>خپر شوي خبرونه</small></div><div><b>'.esc_html(number_format_i18n((int)$p->draft)).'</b><small>مسودې</small></div><div><b>'.esc_html(number_format_i18n((int)$a->inherit)).'</b><small>رسنۍ او فایلونه</small></div></section>';
 echo '<section class="swav2-panel"><h2>چټک کارونه</h2><div class="swav2-quick"><a href="'.esc_url(swav2_url('publish')).'"><span>＋</span><b>نوی خبر</b><small>متن او فایلونه خپاره کړئ</small></a><a href="'.esc_url(swav2_url('media')).'"><span>⇧</span><b>فایلونه پورته کړئ</b><small>انځور، ویډیو او PDF</small></a><a href="'.esc_url(swav2_url('posts')).'"><span>▤</span><b>خبرونه</b><small>سمون او حذف</small></a><a href="'.esc_url(swav2_url('categories')).'"><span>◫</span><b>کټګورۍ</b><small>د خبرونو برخې</small></a></div></section>';
 swav2_news_section('ګرم خبرونه',array('meta_key'=>'_sanayeeweekly_breaking','meta_value'=>'1','posts_per_page'=>4));
 swav2_news_section('ډېر لوستل شوي او ټرېنډ',array('meta_key'=>'_sanayeeweekly_views','orderby'=>'meta_value_num','order'=>'DESC','posts_per_page'=>4));
 swav2_news_section('وروستي خبرونه',array('posts_per_page'=>5));
}
function swav2_news_section($title,$query){
 $items=get_posts(array_merge(array('post_type'=>'post','post_status'=>'publish','ignore_sticky_posts'=>true,'no_found_rows'=>true),$query));
 if(!$items&&isset($query['meta_key'])&&$query['meta_key']==='_sanayeeweekly_breaking')$items=get_posts(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>4,'meta_key'=>'_sanayeeweekly_featured','meta_value'=>'1','no_found_rows'=>true));
 if(!$items&&isset($query['meta_key'])&&$query['meta_key']==='_sanayeeweekly_views')$items=get_posts(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>4,'orderby'=>'comment_count','order'=>'DESC','no_found_rows'=>true));
 if(!$items)return;
 echo '<section class="swav2-panel"><div class="swav2-panel-title"><h2>'.esc_html($title).'</h2><a href="'.esc_url(swav2_url('posts')).'">ټول خبرونه ←</a></div><div class="swav2-news">';
 foreach($items as $p){
  $date=function_exists('sanayeeweekly_post_date')?sanayeeweekly_post_date($p->ID):get_the_date('j M Y',$p);
  $thumb=get_the_post_thumbnail($p->ID,'thumbnail',array('class'=>'swav2-news-thumb','loading'=>'lazy'));
  if(!$thumb)$thumb='<span class="swav2-news-thumb swav2-news-no-thumb">S</span>';
  $cats=get_the_category($p->ID);$category=$cats? $cats[0]->name:'خبرونه';
  echo '<article><div class="swav2-news-image">'.$thumb.'</div><div class="swav2-news-copy"><span class="swav2-news-category">'.esc_html($category).'</span><b>'.esc_html(get_the_title($p)).'</b><small>'.esc_html($date).'</small></div><div class="swav2-actions">';
  echo '<a class="swav2-btn swav2-outline swav2-sm" href="'.esc_url(swav2_url('publish',array('edit'=>$p->ID))).'">سمون</a>';
  if($p->post_status==='publish')echo '<a class="swav2-btn swav2-light swav2-sm" href="'.esc_url(get_permalink($p->ID)).'" target="_blank" rel="noopener">کتل</a>';
  if(current_user_can('delete_post',$p->ID))echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'دا خبر حذف شي؟\')"><input type="hidden" name="action" value="swav2_delete"><input type="hidden" name="post_id" value="'.esc_attr($p->ID).'">'.wp_nonce_field('swav2_delete_'.$p->ID,'sw_nonce',true,false).'<button type="submit" class="swav2-btn swav2-danger swav2-sm">حذف</button></form>';
  echo '</div></article>';
 }
 echo '</div></section>';
}
function swav2_editor(){
 $id=absint($_GET['edit']??0);$p=$id?get_post($id):null;$type=(isset($_GET['type'])&&$_GET['type']==='page')?'page':'post';if($p){if(!current_user_can('edit_post',$id)){echo '<section class="swav2-panel">دې توکي ته د سمون اجازه نه لرئ.</section>';return;}$type=$p->post_type;}$page=$type==='page';$cats=$p&&!$page?wp_get_post_categories($id):array();$status=$p?$p->post_status:'publish';
 echo '<form class="swav2-panel swav2-editor" method="post" enctype="multipart/form-data" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_save"><input type="hidden" name="post_id" value="'.esc_attr($id).'"><input type="hidden" name="content_type" value="'.esc_attr($type).'">'.wp_nonce_field('swav2_save','sw_nonce',true,false);
 echo '<label class="full"><span>سرلیک</span><input name="title" required maxlength="250" value="'.esc_attr($p?$p->post_title:'').'" placeholder="د خبر سرلیک ولیکئ"></label>';
 echo '<label class="full"><span>د لیکوال نوم</span><input name="author_name" maxlength="120" value="'.esc_attr($p?get_post_meta($id,'_sanayeeweekly_author_name',true):'').'" placeholder="د لیکوال بشپړ نوم"></label>';
 if(!$page){echo '<label><span>کټګوري</span><select name="category" required><option value="">کټګوري وټاکئ</option>';foreach(get_categories(array('hide_empty'=>false)) as $cat)echo '<option value="'.esc_attr($cat->term_id).'" '.selected(in_array($cat->term_id,$cats),true,false).'>'.esc_html($cat->name).'</option>';echo '</select></label>';}
 echo '<label><span>حالت</span><select name="status"><option value="publish" '.selected($status,'publish',false).'>خپور</option><option value="draft" '.selected($status,'draft',false).'>مسوده</option><option value="pending" '.selected($status,'pending',false).'>د تایید په تمه</option></select></label><label class="full"><span>متن</span><textarea name="content" rows="11" placeholder="د خبر متن ولیکئ...">'.esc_textarea($p?$p->post_content:'').'</textarea></label>';
 if(!$page&&current_user_can('upload_files')){
 echo '<div class="swav2-upload full"><b>اصلي انځور</b><small>د خبر مخکښ انځور وټاکئ.</small><input type="file" name="cover" accept="image/*"></div><div class="swav2-upload full"><b>نور فایلونه</b><small>څو انځورونه، ویډیو، غږ او PDF په یوه وار وټاکئ.</small><input type="file" name="media[]" multiple accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"></div><label class="full"><span>ویډیو لینک (اختیاري)</span><input type="url" name="video_url" value="'.esc_attr($p?get_post_meta($id,'_sanayeeweekly_video',true):'').'"></label><div class="full swav2-checks"><label><input type="checkbox" name="featured" value="1" '.checked($p?get_post_meta($id,'_sanayeeweekly_featured',true):'','1',false).'> مهم خبر</label><label><input type="checkbox" name="breaking" value="1" '.checked($p?get_post_meta($id,'_sanayeeweekly_breaking',true):'','1',false).'> ګرم / بېړنی خبر</label></div>';
 }
 echo '<div class="full swav2-buttons"><button class="swav2-btn swav2-primary">'.($p?'بدلونونه خوندي کړه':($page?'پاڼه جوړه کړه':'خبر خپور کړه')).'</button><a class="swav2-btn swav2-light" href="'.esc_url(swav2_url($page?'pages':'posts')).'">بېرته</a></div></form>';
}
function swav2_content_list($type){
 $cap=$type==='page'?'edit_others_pages':'edit_others_posts';
 $args=array('post_type'=>$type,'post_status'=>array('publish','draft','pending','future','private'),'posts_per_page'=>60,'orderby'=>'date','order'=>'DESC');
 if(!current_user_can($cap))$args['author']=get_current_user_id();
 $items=get_posts($args);
 echo '<section class="swav2-panel"><div class="swav2-panel-title"><h2>'.($type==='page'?'ټولې پاڼې':'ټول خبرونه').'</h2><a class="swav2-btn swav2-primary swav2-sm" href="'.esc_url(swav2_url('publish',array('type'=>$type))).'">＋ نوی</a></div>';
 if(!$items){echo '<div class="swav2-empty">تر اوسه څه نه شته.</div></section>';return;}
 echo '<div class="swav2-table-scroll"><table class="swav2-table"><thead><tr><th>سرلیک</th><th>کټګوري</th><th>حالت</th><th>نېټه</th><th>کړنې</th></tr></thead><tbody>';
 foreach($items as $p){
  $cats=$type==='post'?get_the_category($p->ID):array();
  $cat=$cats?implode('،',wp_list_pluck($cats,'name')):($type==='page'?'پاڼه':'—');
  $st=get_post_status_object($p->post_status);
  $date=function_exists('sanayeeweekly_post_date')?sanayeeweekly_post_date($p->ID):get_the_date('j M Y',$p);
  echo '<tr>';
  echo '<td data-label="سرلیک"><b>'.esc_html(get_the_title($p)).'</b></td>';
  echo '<td data-label="کټګوري">'.esc_html($cat).'</td>';
  echo '<td data-label="حالت"><span class="swav2-state">'.esc_html($st?$st->label:$p->post_status).'</span></td>';
  echo '<td data-label="نېټه">'.esc_html($date).'</td>';
  echo '<td data-label="کړنې"><div class="swav2-actions">';
  echo '<a class="swav2-btn swav2-outline swav2-sm" href="'.esc_url(swav2_url('publish',array('edit'=>$p->ID))).'">سمون</a>';
  if($p->post_status==='publish')echo '<a class="swav2-btn swav2-light swav2-sm" href="'.esc_url(get_permalink($p->ID)).'">کتل</a>';
  if(current_user_can('delete_post',$p->ID)){
   echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'دا توکی حذف شي؟\')"><input type="hidden" name="action" value="swav2_delete"><input type="hidden" name="post_id" value="'.esc_attr($p->ID).'">'.wp_nonce_field('swav2_delete_'.$p->ID,'sw_nonce',true,false).'<button type="submit" class="swav2-btn swav2-danger swav2-sm">حذف</button></form>';
  }
  echo '</div></td></tr>';
 }
 echo '</tbody></table></div></section>';
}
function swav2_file_type($id){$m=(string)get_post_mime_type($id);if(strpos($m,'image/')===0)return array('انځور','image','▧');if(strpos($m,'video/')===0)return array('ویډیو','video','▶');if(strpos($m,'audio/')===0)return array('غږیز فایل','audio','♫');if($m==='application/pdf')return array('PDF سند','pdf','PDF');if(strpos($m,'word')!==false||strpos($m,'msword')!==false)return array('Word سند','document','W');if(strpos($m,'spreadsheet')!==false||strpos($m,'excel')!==false)return array('Excel جدول','document','X');return array('نور فایل','file','⇩');}
function swav2_media(){
 if(current_user_can('upload_files'))echo '<form class="swav2-panel swav2-upload-form" method="post" enctype="multipart/form-data" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_upload">'.wp_nonce_field('swav2_upload','sw_nonce',true,false).'<div><h2>فایلونه پورته کړئ</h2><small>څو فایلونه یوځای ټاکلای شئ؛ اعظمي اندازه '.esc_html(size_format(wp_max_upload_size())).'</small></div><input type="file" name="media[]" multiple required accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip"><button class="swav2-btn swav2-primary">فایلونه پورته کړه</button></form>';
 $items=get_posts(array('post_type'=>'attachment','post_status'=>'inherit','posts_per_page'=>60,'orderby'=>'date','order'=>'DESC'));echo '<section class="swav2-panel"><div class="swav2-panel-title"><h2>د فایلونو کتابتون</h2><span>'.esc_html(number_format_i18n(count($items))).' فایلونه</span></div>';if(!$items){echo '<div class="swav2-empty">تر اوسه فایل نشته.</div></section>';return;}echo '<div class="swav2-media-grid">';
 foreach($items as $it){$url=wp_get_attachment_url($it->ID);$t=swav2_file_type($it->ID);$file=get_attached_file($it->ID);$size=$file&&file_exists($file)?size_format(filesize($file)):'—';$preview=$t[1]==='image'?wp_get_attachment_image($it->ID,'medium',false,array('class'=>'swav2-img')):'<span class="swav2-symbol '.esc_attr($t[1]).'">'.esc_html($t[2]).'</span>';echo '<article class="swav2-media-card"><div class="swav2-preview">'.$preview.'</div><div class="swav2-meta"><span class="swav2-type '.esc_attr($t[1]).'">'.esc_html($t[0]).'</span><b>'.esc_html(get_the_title($it)).'</b><small>'.esc_html($size).' · '.esc_html(get_the_date('j M Y',$it)).'</small></div><div class="swav2-actions"><a class="swav2-btn swav2-outline swav2-sm" href="'.esc_url($url).'">پرانیستل</a><a class="swav2-btn swav2-light swav2-sm" href="'.esc_url($url).'" download>ښکته کول</a>';if(current_user_can('delete_post',$it->ID))echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'دا فایل حذف شي؟\')"><input type="hidden" name="action" value="swav2_delete_media"><input type="hidden" name="attachment_id" value="'.esc_attr($it->ID).'">'.wp_nonce_field('swav2_delete_media_'.$it->ID,'sw_nonce',true,false).'<button class="swav2-btn swav2-danger swav2-sm">حذف</button></form>';echo '</div></article>';}
 echo '</div></section>';
}
function swav2_categories(){if(current_user_can('manage_categories'))echo '<form class="swav2-panel swav2-cat-form" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_category">'.wp_nonce_field('swav2_category','sw_nonce',true,false).'<h2>نوې کټګوري</h2><input name="name" required placeholder="د کټګورۍ نوم"><button class="swav2-btn swav2-primary">اضافه کړه</button></form>';$cats=get_categories(array('hide_empty'=>false));echo '<section class="swav2-panel"><h2>ټولې کټګورۍ</h2><div class="swav2-cat-list">';foreach($cats as $cat){echo '<div><span><b>'.esc_html($cat->name).'</b><small>'.esc_html(number_format_i18n($cat->count)).' خبرونه</small></span><a class="swav2-btn swav2-outline swav2-sm" href="'.esc_url(get_category_link($cat)).'">کتل</a>';if($cat->slug!=='uncategorized'&&current_user_can('manage_categories'))echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'کټګوري حذف شي؟\')"><input type="hidden" name="action" value="swav2_category_delete"><input type="hidden" name="term_id" value="'.esc_attr($cat->term_id).'">'.wp_nonce_field('swav2_category_delete_'.$cat->term_id,'sw_nonce',true,false).'<button class="swav2-btn swav2-danger swav2-sm">حذف</button></form>';echo '</div>'; }echo '</div></section>';}
function swav2_upload_one($f,$parent=0){if(empty($f['name'])||$f['error']===UPLOAD_ERR_NO_FILE)return 0;if($f['error']!==UPLOAD_ERR_OK)return new WP_Error('upload','فایل پورته نه شو.');if($f['size']>wp_max_upload_size())return new WP_Error('size','فایل د سرور له حد لوی دی.');require_once ABSPATH.'wp-admin/includes/file.php';require_once ABSPATH.'wp-admin/includes/image.php';require_once ABSPATH.'wp-admin/includes/media.php';$_FILES['swav2_file']=$f;$id=media_handle_upload('swav2_file',$parent);unset($_FILES['swav2_file']);return $id;}
function swav2_upload_many($field,$parent=0){$ids=array();$errs=array();if(empty($_FILES[$field])||!is_array($_FILES[$field]['name']))return array($ids,$errs);$g=$_FILES[$field];foreach($g['name'] as $i=>$name){if(!$name)continue;$f=array('name'=>$g['name'][$i],'type'=>$g['type'][$i],'tmp_name'=>$g['tmp_name'][$i],'error'=>$g['error'][$i],'size'=>$g['size'][$i]);$id=swav2_upload_one($f,$parent);if(is_wp_error($id))$errs[]=$name.': '.$id->get_error_message();elseif($id)$ids[]=(int)$id;}return array($ids,$errs);}
function swav2_save(){
 $type=sanitize_key(wp_unslash($_POST['content_type']??'post'));$page=$type==='page';if(!current_user_can($page?'edit_pages':'edit_posts'))wp_die('اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_save','sw_nonce');$id=absint($_POST['post_id']??0);if($id&&!current_user_can('edit_post',$id))wp_die('د سمون اجازه نشته.','',array('response'=>403));$title=sanitize_text_field(wp_unslash($_POST['title']??''));$content=wp_kses_post(wp_unslash($_POST['content']??''));if(!$title)swav2_back($page?'pages':'posts','failed');$status=sanitize_key(wp_unslash($_POST['status']??'draft'));if(!in_array($status,array('publish','draft','pending'),true))$status='draft';if($status==='publish'&&!current_user_can($page?'publish_pages':'publish_posts'))$status='pending';$data=array('post_type'=>$page?'page':'post','post_title'=>$title,'post_content'=>$content,'post_status'=>$status);if($id)$data['ID']=$id;else$data['post_author']=get_current_user_id();if(!$page){$cat=absint($_POST['category']??0);if(!$cat||!term_exists($cat,'category'))swav2_back('publish','failed');$data['post_category']=array($cat);}$saved=$id?wp_update_post($data,true):wp_insert_post($data,true);if(is_wp_error($saved)||!$saved)swav2_back('publish','failed');if(!$page){$author_name=sanitize_text_field(wp_unslash($_POST['author_name']??''));if($author_name!=='')update_post_meta($saved,'_sanayeeweekly_author_name',$author_name);else delete_post_meta($saved,'_sanayeeweekly_author_name');}
 if(!$page&&current_user_can('upload_files')){if(!empty($_POST['featured']))update_post_meta($saved,'_sanayeeweekly_featured','1');else delete_post_meta($saved,'_sanayeeweekly_featured');if(!empty($_POST['breaking']))update_post_meta($saved,'_sanayeeweekly_breaking','1');else delete_post_meta($saved,'_sanayeeweekly_breaking');if(!empty($_POST['video_url']))update_post_meta($saved,'_sanayeeweekly_video',esc_url_raw(wp_unslash($_POST['video_url'])));$errs=array();$cover=0;if(!empty($_FILES['cover']['name'])){$cover=swav2_upload_one($_FILES['cover'],$saved);if(is_wp_error($cover)){$errs[]=$cover->get_error_message();$cover=0;}}list($ids,$upload_errs)=swav2_upload_many('media',$saved);$errs=array_merge($errs,$upload_errs);if(!$cover)foreach($ids as $aid)if(strpos((string)get_post_mime_type($aid),'image/')===0){$cover=$aid;break;}if($cover)set_post_thumbnail($saved,$cover);if($ids)update_post_meta($saved,'_sanayeeweekly_app_media_ids',$ids);$append='';$pdf=0;foreach($ids as $aid){$url=wp_get_attachment_url($aid);$mime=(string)get_post_mime_type($aid);if(!$url)continue;if($mime==='application/pdf'&&!$pdf){foreach(wp_get_post_categories($saved) as $cid){$term=get_term($cid,'category');if($term&&!is_wp_error($term)&&in_array($term->slug,array('weekly','weekly-edition'),true)){$pdf=$aid;break;}}}if(strpos($mime,'image/')===0){if($aid!==$cover)$append.=wp_get_attachment_image($aid,'large');}elseif(strpos($mime,'video/')===0){$append.=wp_video_shortcode(array('src'=>$url,'width'=>960));if(!get_post_meta($saved,'_sanayeeweekly_video',true))update_post_meta($saved,'_sanayeeweekly_video',esc_url_raw($url));}elseif(strpos($mime,'audio/')===0)$append.=wp_audio_shortcode(array('src'=>$url));else$append.='<p><a class="sw-file-link" href="'.esc_url($url).'">'.esc_html(swav2_file_type($aid)[0]).' — '.esc_html(get_the_title($aid)).' (پرانیستل / ښکته کول)</a></p>';}if($pdf)update_post_meta($saved,'_sanayeeweekly_weekly_pdf_id',$pdf);if($append)wp_update_post(array('ID'=>$saved,'post_content'=>$content."\n\n".$append));if($errs){set_transient('swav2-errors-'.get_current_user_id(),$errs,120);swav2_back($page?'pages':'posts','warning');}}
 swav2_back($page?'pages':'posts',$status==='publish'?'published':($status==='draft'?'draft':'saved'));
}
function swav2_delete(){ $id=absint($_POST['post_id']??0);if(!$id||!current_user_can('delete_post',$id))wp_die('د حذف اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_delete_'.$id,'sw_nonce');$type=get_post_type($id);wp_trash_post($id);swav2_back($type==='page'?'pages':'posts','deleted');}
function swav2_upload(){if(!current_user_can('upload_files'))wp_die('د اپلوډ اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_upload','sw_nonce');list($ids,$errs)=swav2_upload_many('media',0);if($errs){set_transient('swav2-errors-'.get_current_user_id(),$errs,120);swav2_back('media','warning');}swav2_back('media',$ids?'uploaded':'failed');}
function swav2_delete_media(){ $id=absint($_POST['attachment_id']??0);if(!$id||get_post_type($id)!=='attachment'||!current_user_can('delete_post',$id))wp_die('د فایل د حذف اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_delete_media_'.$id,'sw_nonce');wp_delete_attachment($id,true);swav2_back('media','deleted');}
function swav2_category(){if(!current_user_can('manage_categories'))wp_die('اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_category','sw_nonce');$name=sanitize_text_field(wp_unslash($_POST['name']??''));if(!$name)swav2_back('categories','failed');$r=wp_insert_term($name,'category');swav2_back('categories',is_wp_error($r)?'failed':'saved');}
function swav2_category_delete(){ $id=absint($_POST['term_id']??0);if(!$id||!current_user_can('manage_categories'))wp_die('اجازه نشته.','',array('response'=>403));check_admin_referer('swav2_category_delete_'.$id,'sw_nonce');$term=get_term($id,'category');if($term&&!is_wp_error($term)&&$term->slug!=='uncategorized')wp_delete_term($id,'category');swav2_back('categories','deleted');}

function swav2_menus(){
 if(!current_user_can('edit_theme_options')){echo '<section class="swav2-panel">دې برخې ته اجازه نه لرئ.</section>';return;}
 $menus=wp_get_nav_menus();$menu_id=absint($_GET['menu_id']??0);
 if(!$menu_id&&!empty($menus))$menu_id=(int)$menus[0]->term_id;
 $selected=$menu_id?wp_get_nav_menu_object($menu_id):false;
 $items=$selected?wp_get_nav_menu_items($menu_id):array();
 $locations=get_registered_nav_menus();$assigned=get_nav_menu_locations();
 echo '<section class="swav2-panel"><div class="swav2-panel-title"><h2>د وېب‌پاڼې مېنوګانې</h2><span>اصلي مېنو اداره کړئ</span></div>';
 echo '<form class="swav2-inline-form" method="get"><input type="hidden" name="page" value="sanayeeweekly-admin-app"><input type="hidden" name="tab" value="menus"><label>مېنو وټاکئ <select name="menu_id">';
 foreach($menus as $m)echo '<option value="'.esc_attr($m->term_id).'" '.selected($menu_id,$m->term_id,false).'>'.esc_html($m->name).'</option>';
 echo '</select></label><button class="swav2-btn swav2-primary">ښکاره کړه</button></form></section>';
 echo '<section class="swav2-panel"><h2>نوې مېنو جوړول</h2><form class="swav2-inline-form" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_menu_create">'.wp_nonce_field('swav2_menu_create','sw_nonce',true,false).'<input name="menu_name" required maxlength="80" placeholder="د مېنو نوم"><button class="swav2-btn swav2-primary">مېنو جوړه کړه</button></form></section>';
 if($selected){
  echo '<section class="swav2-panel"><h2>'.esc_html($selected->name).' — د لینکونو لېست</h2>';
  if($items){echo '<div class="swav2-menu-list">';foreach($items as $it){echo '<article><div><b>'.esc_html($it->title).'</b><small>'.esc_html($it->url).'</small></div><form method="post" action="'.esc_url(admin_url('admin-post.php')).'" onsubmit="return confirm(\'دا د مېنو لینک لرې شي؟\')"><input type="hidden" name="action" value="swav2_menu_delete_item"><input type="hidden" name="menu_id" value="'.esc_attr($menu_id).'"><input type="hidden" name="item_id" value="'.esc_attr($it->ID).'">'.wp_nonce_field('swav2_menu_delete_'.$it->ID,'sw_nonce',true,false).'<button class="swav2-btn swav2-danger swav2-sm">لرې کړه</button></form></article>'; }echo '</div>';}else echo '<div class="swav2-empty">په دې مېنو کې لا لینک نشته.</div>';
  echo '<h3 class="swav2-subheading">نوی لینک ورزیات کړئ</h3><form class="swav2-editor swav2-menu-add" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_menu_add_item"><input type="hidden" name="menu_id" value="'.esc_attr($menu_id).'">'.wp_nonce_field('swav2_menu_add_'.$menu_id,'sw_nonce',true,false).'<label><span>د لینک نوم</span><input name="item_title" required></label><label><span>د لینک پته</span><input type="url" name="item_url" required placeholder="https://..."></label><div class="full"><button class="swav2-btn swav2-primary">لینک ورزیات کړه</button></div></form>';
  echo '</section>';
 }
 if($locations){
  echo '<section class="swav2-panel"><h2>د مېنو ځای ټاکل</h2><form class="swav2-inline-form" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_menu_assign">'.wp_nonce_field('swav2_menu_assign','sw_nonce',true,false).'<label>د مېنو ځای <select name="location">';
  foreach($locations as $key=>$label)echo '<option value="'.esc_attr($key).'">'.esc_html($label).'</option>';
  echo '</select></label><label>مېنو <select name="menu_id">';foreach($menus as $m)echo '<option value="'.esc_attr($m->term_id).'">'.esc_html($m->name).'</option>';echo '</select></label><button class="swav2-btn swav2-primary">ځای خوندي کړه</button></form>';
  foreach($locations as $key=>$label){$assigned_id=isset($assigned[$key])?(int)$assigned[$key]:0;$obj=$assigned_id?wp_get_nav_menu_object($assigned_id):false;echo '<p class="swav2-note-line">'.esc_html($label).': <b>'.esc_html($obj?$obj->name:'نه ده ټاکل شوې').'</b></p>';}
  echo '</section>';
 }
}
function swav2_comments(){
 if(!current_user_can('moderate_comments')){echo '<section class="swav2-panel">اجازه نشته.</section>';return;}
 $comments=get_comments(array('status'=>'all','number'=>50,'orderby'=>'comment_date_gmt','order'=>'DESC'));
 echo '<section class="swav2-panel"><div class="swav2-panel-title"><h2>نظرونه او تبصرې</h2><span>'.esc_html(number_format_i18n(count($comments))).' نظرونه</span></div>';
 if(!$comments){echo '<div class="swav2-empty">تر اوسه نظر نشته.</div></section>';return;}
 echo '<div class="swav2-comments">';
 foreach($comments as $comment){
  $post=get_post($comment->comment_post_ID);$status=$comment->comment_approved==='1'?'منظور شوی':($comment->comment_approved==='spam'?'سپم':'د تایید په تمه');
  echo '<article><div class="swav2-comment-head"><b>'.esc_html($comment->comment_author?:'بې نومه').'</b><span>'.esc_html($status).'</span></div><p>'.esc_html(wp_trim_words(wp_strip_all_tags($comment->comment_content),35)).'</p><small>'.esc_html($post?$post->post_title:'حذف شوې مقاله').' · '.esc_html(get_comment_date('',$comment)).'</small><div class="swav2-actions">';
  foreach(array('approve'=>'منظور','unapprove'=>'نا منظور','spam'=>'سپم','delete'=>'حذف') as $task=>$label){
   echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" '.($task==='delete'?'onsubmit="return confirm(\'دا نظر حذف شي؟\')"':'').'><input type="hidden" name="action" value="swav2_comment_action"><input type="hidden" name="task" value="'.esc_attr($task).'"><input type="hidden" name="comment_id" value="'.esc_attr($comment->comment_ID).'">'.wp_nonce_field('swav2_comment_'.$comment->comment_ID,'sw_nonce',true,false).'<button class="swav2-btn '.($task==='delete'?'swav2-danger':'swav2-outline').' swav2-sm">'.$label.'</button></form>';
  }
  echo '</div></article>';
 }
 echo '</div></section>';
}
function swav2_users(){
 if(!current_user_can('list_users')){echo '<section class="swav2-panel">اجازه نشته.</section>';return;}
 if(current_user_can('create_users')){
  $roles=get_editable_roles();
  echo '<section class="swav2-panel"><h2>نوی کارن جوړول</h2><form class="swav2-editor" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_user_create">'.wp_nonce_field('swav2_user_create','sw_nonce',true,false).'<label><span>کارن نوم</span><input name="login" required minlength="3" autocomplete="off"></label><label><span>برېښنالیک</span><input type="email" name="email" required></label><label><span>ښکاره نوم</span><input name="display_name"></label><label><span>پټنوم</span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label><label><span>د کارن دنده</span><select name="role">';foreach($roles as $key=>$role)echo '<option value="'.esc_attr($key).'">'.esc_html(translate_user_role($role['name'])).'</option>';echo '</select></label><div class="full"><button class="swav2-btn swav2-primary">کارن جوړ کړه</button></div></form></section>';
 }
 $users=get_users(array('number'=>50,'orderby'=>'registered','order'=>'DESC'));
 echo '<section class="swav2-panel"><h2>ټول کارنان</h2><div class="swav2-user-list">';
 foreach($users as $user){
  $roles=array_map('translate_user_role',(array)$user->roles);
  echo '<article><span class="swav2-avatar">'.esc_html(function_exists('mb_substr')?mb_substr(($user->display_name?:$user->user_login),0,1):substr(($user->display_name?:$user->user_login),0,1)).'</span><div><b>'.esc_html($user->display_name?:$user->user_login).'</b><small>'.esc_html($user->user_login).' · '.esc_html(implode('، ',$roles)).'</small></div>';
  if(current_user_can('edit_user',$user->ID))echo '<a class="swav2-btn swav2-outline swav2-sm" href="'.esc_url(admin_url('user-edit.php?user_id='.$user->ID)).'">سمون</a>';
  echo '</article>';
 }
 echo '</div></section>';
}
function swav2_settings(){
 if(!current_user_can('manage_options')){echo '<section class="swav2-panel">اجازه نشته.</section>';return;}
 echo '<section class="swav2-panel"><h2>د وېب‌پاڼې عمومي تنظیمات</h2><form class="swav2-editor" method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="swav2_settings_save">'.wp_nonce_field('swav2_settings_save','sw_nonce',true,false).'<label class="full"><span>د وېب‌پاڼې نوم</span><input name="blogname" maxlength="120" required value="'.esc_attr(get_option('blogname')).'"></label><label class="full"><span>د وېب‌پاڼې لنډه پېژندنه</span><input name="blogdescription" maxlength="250" value="'.esc_attr(get_option('blogdescription')).'"></label><div class="full"><button class="swav2-btn swav2-primary">تنظیمات خوندي کړه</button></div></form><p class="swav2-note-line">د قالب، مېنو او ژبو د ځانګړو تنظیماتو لپاره اړوندې برخې وکاروئ.</p></section>';
}
function swav2_comment_action(){
 $id=absint($_POST['comment_id']??0);$task=sanitize_key(wp_unslash($_POST['task']??''));
 if(!$id||!current_user_can('moderate_comments'))wp_die('د نظرونو د مدیریت اجازه نشته.','',array('response'=>403));
 check_admin_referer('swav2_comment_'.$id,'sw_nonce');
 if($task==='delete')wp_delete_comment($id,true);
 elseif($task==='approve')wp_set_comment_status($id,'approve');
 elseif($task==='unapprove')wp_set_comment_status($id,'hold');
 elseif($task==='spam')wp_set_comment_status($id,'spam');
 swav2_back('comments','saved');
}
function swav2_user_create(){
 if(!current_user_can('create_users'))wp_die('د کارن جوړولو اجازه نشته.','',array('response'=>403));
 check_admin_referer('swav2_user_create','sw_nonce');
 $login=sanitize_user(wp_unslash($_POST['login']??''),true);$email=sanitize_email(wp_unslash($_POST['email']??''));
 $display=sanitize_text_field(wp_unslash($_POST['display_name']??''));$password=(string)wp_unslash($_POST['password']??'');
 $role=sanitize_key(wp_unslash($_POST['role']??'subscriber'));$roles=get_editable_roles();
 if(strlen($login)<3||!is_email($email)||strlen($password)<10||!isset($roles[$role]))swav2_back('users','failed');
 $id=wp_insert_user(array('user_login'=>$login,'user_email'=>$email,'display_name'=>$display?:$login,'user_pass'=>$password,'role'=>$role));
 swav2_back('users',is_wp_error($id)?'failed':'saved');
}
function swav2_menu_create(){
 if(!current_user_can('edit_theme_options'))wp_die('اجازه نشته.','',array('response'=>403));
 check_admin_referer('swav2_menu_create','sw_nonce');$name=sanitize_text_field(wp_unslash($_POST['menu_name']??''));
 if(!$name)swav2_back('menus','failed');$id=wp_create_nav_menu($name);
 if(is_wp_error($id))swav2_back('menus','failed');swav2_back('menus','saved');
}
function swav2_menu_add_item(){
 if(!current_user_can('edit_theme_options'))wp_die('اجازه نشته.','',array('response'=>403));
 $menu=absint($_POST['menu_id']??0);$title=sanitize_text_field(wp_unslash($_POST['item_title']??''));$url=esc_url_raw(wp_unslash($_POST['item_url']??''));
 check_admin_referer('swav2_menu_add_'.$menu,'sw_nonce');
 if(!$menu||!wp_get_nav_menu_object($menu)||!$title||!wp_http_validate_url($url))swav2_back('menus','failed');
 $id=wp_update_nav_menu_item($menu,0,array('menu-item-title'=>$title,'menu-item-url'=>$url,'menu-item-type'=>'custom','menu-item-status'=>'publish'));
 swav2_back('menus',is_wp_error($id)?'failed':'saved');
}
function swav2_menu_delete_item(){
 if(!current_user_can('edit_theme_options'))wp_die('اجازه نشته.','',array('response'=>403));
 $menu=absint($_POST['menu_id']??0);$id=absint($_POST['item_id']??0);check_admin_referer('swav2_menu_delete_'.$id,'sw_nonce');
 $terms=wp_get_object_terms($id,'nav_menu',array('fields'=>'ids'));
 if($id&&get_post_type($id)==='nav_menu_item'&&!is_wp_error($terms)&&in_array($menu,array_map('intval',$terms),true))wp_delete_post($id,true);
 swav2_back('menus','saved');
}
function swav2_menu_assign(){
 if(!current_user_can('edit_theme_options'))wp_die('اجازه نشته.','',array('response'=>403));
 check_admin_referer('swav2_menu_assign','sw_nonce');$location=sanitize_key(wp_unslash($_POST['location']??''));$menu=absint($_POST['menu_id']??0);
 $locations=get_registered_nav_menus();
 if(!isset($locations[$location])||!$menu||!wp_get_nav_menu_object($menu))swav2_back('menus','failed');
 $assigned=get_nav_menu_locations();$assigned[$location]=$menu;set_theme_mod('nav_menu_locations',$assigned);swav2_back('menus','saved');
}
function swav2_settings_save(){
 if(!current_user_can('manage_options'))wp_die('اجازه نشته.','',array('response'=>403));
 check_admin_referer('swav2_settings_save','sw_nonce');
 update_option('blogname',sanitize_text_field(wp_unslash($_POST['blogname']??'سنایي اونیز')));
 update_option('blogdescription',sanitize_text_field(wp_unslash($_POST['blogdescription']??'')));
 swav2_back('settings','saved');
}

function swav2_css(){return '
/* Final drawer positioning fix for RTL pages and Android WebView. */
html,body.wp-admin{width:100%!important;max-width:100%!important;overflow-x:hidden!important}
#wpwrap,#wpcontent,#wpbody,#wpbody-content{width:100%!important;max-width:100%!important;float:none!important;margin:0!important;padding:0!important;overflow-x:hidden!important;box-sizing:border-box!important}
.swav2{display:block!important;position:relative!important;width:100%!important;max-width:100%!important;min-width:0!important;margin:0!important;padding:0 0 24px!important;overflow-x:hidden!important;box-sizing:border-box!important}
.swav2-main{width:100%!important;max-width:100%!important;min-width:0!important;margin:0 auto!important;padding:13px 12px 26px!important;overflow-x:hidden!important}
.swav2-appbar{width:100%!important;max-width:100%!important;box-sizing:border-box!important}
.swav2-drawer-backdrop{position:fixed!important;inset:0!important;width:100vw!important;height:100dvh!important;z-index:100000!important;opacity:0!important;visibility:hidden!important;pointer-events:none!important}
.swav2-drawer-backdrop.is-visible{opacity:1!important;visibility:visible!important;pointer-events:auto!important}
.swav2-drawer{position:fixed!important;top:0!important;bottom:0!important;right:0!important;left:auto!important;inset-inline-end:auto!important;inset-inline-start:auto!important;width:min(84vw,330px)!important;max-width:calc(100vw - 42px)!important;height:100dvh!important;z-index:100001!important;display:flex!important;direction:rtl!important;transform:translate3d(110%,0,0)!important;transition:transform .28s ease!important;visibility:visible!important;box-sizing:border-box!important}
.swav2-drawer.is-open{right:0!important;left:auto!important;transform:translate3d(0,0,0)!important}
html.swav2-drawer-open,body.swav2-drawer-open{overflow:hidden!important;overscroll-behavior:none!important}
.swav2-drawer-nav{width:100%!important;min-width:0!important}
.swav2-drawer-nav a{width:100%!important;min-width:0!important}
.swav2-drawer-foot{margin-top:auto!important}
.swav2-drawer-close{flex:0 0 34px!important}
.swav2-page-title h1{overflow-wrap:anywhere}
.swav2-inline-form{display:flex;align-items:end;gap:9px;flex-wrap:wrap;margin-top:11px}
.swav2-inline-form label{display:grid;gap:4px;min-width:170px;font-size:11px;font-weight:800}
.swav2-inline-form input,.swav2-inline-form select{min-height:38px;border:1px solid var(--sw-line);border-radius:8px;padding:7px 10px;font:12px Tahoma,sans-serif;background:#fff}
.swav2-menu-list,.swav2-comments,.swav2-user-list{display:grid;gap:8px;margin-top:12px}
.swav2-menu-list article,.swav2-comments article,.swav2-user-list article{display:flex;align-items:center;gap:10px;justify-content:space-between;padding:10px;border:1px solid #e5edf0;border-radius:11px;background:#fff}
.swav2-menu-list article>div,.swav2-user-list article>div{min-width:0;flex:1}
.swav2-menu-list b,.swav2-menu-list small,.swav2-user-list b,.swav2-user-list small{display:block;overflow-wrap:anywhere}
.swav2-menu-list b,.swav2-user-list b{font-size:11px}
.swav2-menu-list small,.swav2-user-list small{font-size:9px;color:var(--sw-muted);direction:ltr;text-align:right}
.swav2-comments article{display:block}
.swav2-comment-head{display:flex;justify-content:space-between;gap:10px}
.swav2-comment-head b{font-size:11px}
.swav2-comment-head span{font-size:9px;color:#0a718d}
.swav2-comments p{font-size:11px;line-height:1.8;margin:7px 0}
.swav2-comments small{display:block;color:var(--sw-muted);font-size:9px;margin-bottom:8px}
.swav2-subheading{font-size:12px;margin:18px 0 8px}
.swav2-note-line{font-size:10px;color:var(--sw-muted);padding-top:7px;border-top:1px solid #eef2f4}
@media(max-width:620px){
 .swav2-menu-list article{align-items:flex-start}
 .swav2-comments .swav2-actions{display:flex;flex-wrap:wrap}
 .swav2-comments .swav2-actions form{display:inline-flex}
 .swav2-inline-form label{width:100%;min-width:0}
 .swav2-inline-form .swav2-btn{width:100%}
 .swav2-menu-add{grid-template-columns:1fr}
}

:root{--sw-ink:#17394b;--sw-muted:#718894;--sw-line:#dfebef;--sw-shadow:0 10px 28px rgba(7,51,72,.07)}
#wpadminbar,#adminmenumain,#adminmenuwrap,#adminmenuback,#screen-meta-links,#screen-meta,#wpfooter{display:none!important}html.wp-toolbar{padding-top:0!important}body.wp-admin{padding-top:0!important;background:#f2f7f9!important}#wpcontent,#wpbody,#wpbody-content{margin:0!important;padding:0!important;min-height:100vh!important}
.swav2{max-width:1440px;margin:auto;padding:0 17px 22px;color:var(--sw-ink);font:14px/1.8 Tahoma,"Noto Sans Arabic",sans-serif}.swav2 *{box-sizing:border-box}.swav2-head{margin:0 -17px;padding:13px 22px;background:linear-gradient(115deg,#062d46,#087c9c);color:#fff;display:flex;justify-content:space-between;align-items:center;gap:12px}.swav2-brand,.swav2-user{display:flex;align-items:center;gap:10px}.swav2-logo{display:grid;place-items:center;width:42px;height:42px;border-radius:13px;background:#ffffff1a;border:1px solid #ffffff65;font:900 22px Inter,sans-serif}.swav2-brand b,.swav2-brand small,.swav2-user b,.swav2-user small{display:block}.swav2-brand b{font:800 18px Inter,Tahoma,sans-serif}.swav2-brand small,.swav2-user small{font-size:10px;color:#d8eef3}.swav2-user b{font-size:11px;color:#fff}.swav2-avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:#d8f3f6;color:#075a78;font-weight:800}.swav2-nav{display:flex;gap:6px;overflow-x:auto;padding:8px;margin:13px 0;border:1px solid var(--sw-line);border-radius:13px;background:#fff}.swav2-nav a{display:flex;align-items:center;gap:6px;white-space:nowrap;padding:9px 12px;border-radius:9px;color:#526e7e;text-decoration:none;font-size:11px;font-weight:800}.swav2-nav a.active,.swav2-nav a:hover{background:#e3f3f7;color:#056b89}.swav2-nav a span{font:800 17px Inter,sans-serif}.swav2-main{min-height:65vh}.swav2-page-title{display:flex;justify-content:space-between;align-items:end;margin:18px 2px 12px}.swav2-page-title small{font:800 9px Inter,sans-serif;color:#0b83a2;letter-spacing:1.4px}.swav2-page-title h1{font-size:21px;margin:2px 0}.swav2-page-title time{font-size:10px;color:var(--sw-muted)}.swav2-panel{padding:16px;margin:13px 0;background:#fff;border:1px solid var(--sw-line);border-radius:15px;box-shadow:var(--sw-shadow)}.swav2-panel-title{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}.swav2-panel-title h2,.swav2-panel h2{margin:0;font-size:14px}.swav2-panel-title>a:not(.swav2-btn){font-size:10px;color:#087b98;text-decoration:none}.swav2-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:13px}.swav2-stats>div{padding:14px;border:1px solid var(--sw-line);border-radius:12px;background:#fff}.swav2-stats b,.swav2-stats small{display:block}.swav2-stats b{font:800 21px Inter,Tahoma,sans-serif;color:#0a6988}.swav2-stats small{font-size:10px;color:var(--sw-muted)}.swav2-quick{display:grid;grid-template-columns:repeat(4,1fr);gap:9px}.swav2-quick a{display:grid;gap:5px;padding:13px;border:1px solid var(--sw-line);border-radius:11px;text-decoration:none!important;color:var(--sw-ink)!important;background:#fbfdfe}.swav2-quick a:hover{border-color:#8ecbd7;transform:translateY(-2px)}.swav2-quick a>span{font-size:22px;color:#087f9f}.swav2-quick b{font-size:11px}.swav2-quick small{font-size:9px;color:var(--sw-muted)}.swav2-news article{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 0;border-top:1px solid #edf2f4}.swav2-news article:first-child{border-top:0}.swav2-news b,.swav2-news small{display:block}.swav2-news b{font-size:11px}.swav2-news small{font-size:9px;color:var(--sw-muted)}
.swav2-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;min-height:34px;padding:7px 12px;border:1px solid transparent;border-radius:8px;text-decoration:none!important;font:700 11px Tahoma,sans-serif;cursor:pointer}.swav2-sm{min-height:28px;padding:4px 8px;font-size:9px}.swav2-primary{background:#087f9f;color:white!important}.swav2-outline{background:#f3fafb;border-color:#a7cfd8;color:#08708d!important}.swav2-light{background:#fff;border-color:#e0eaee;color:#466475!important}.swav2-danger{background:#fff2f2;border-color:#f0caca;color:#b3313a!important}.swav2-actions{display:flex;gap:5px;align-items:center;flex-wrap:wrap}.swav2-actions form{display:inline-flex;margin:0}.swav2-state{padding:3px 8px;border-radius:20px;background:#edf5f7;color:#537184;font-size:9px}
.swav2-editor{display:grid;grid-template-columns:1fr 1fr;gap:13px}.swav2-editor label{display:block;font-size:11px;font-weight:800;color:#39596b}.swav2-editor label span{display:block;margin-bottom:5px}.swav2-editor label.full,.swav2-editor .full{grid-column:1/-1}.swav2-editor input:not([type=checkbox]),.swav2-editor select,.swav2-editor textarea{display:block;width:100%;max-width:100%;min-height:41px;padding:9px 11px;border:1px solid #d5e3e8;border-radius:8px;background:#fbfdfe;font:12px Tahoma,sans-serif}.swav2-editor textarea{min-height:190px;line-height:1.9}.swav2-upload{padding:13px;border:1px dashed #a3cbd4;border-radius:10px;background:#f7fbfc}.swav2-upload b,.swav2-upload small{display:block}.swav2-upload b{font-size:11px}.swav2-upload small{font-size:9px;color:var(--sw-muted);margin:2px 0 8px}.swav2-upload input{width:100%;font-size:10px}.swav2-checks{display:flex;gap:18px;flex-wrap:wrap}.swav2-checks label{display:flex;align-items:center;gap:6px}.swav2-buttons{display:flex;gap:8px}.swav2-upload-form{display:grid;grid-template-columns:1fr 1.5fr auto;align-items:center;gap:10px}.swav2-upload-form h2{margin:0 0 4px}.swav2-upload-form small{display:block;font-size:9px;color:var(--sw-muted)}.swav2-upload-form input{min-width:0;width:100%;font-size:10px}.swav2-table-scroll{overflow:auto}.swav2-table{width:100%;min-width:670px;border-collapse:collapse}.swav2-table th,.swav2-table td{padding:10px 8px;text-align:right;border-bottom:1px solid #edf2f4;font-size:10px;vertical-align:middle}.swav2-table th{background:#f5fafb;color:#587382}.swav2-media-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.swav2-media-card{overflow:hidden;border:1px solid var(--sw-line);border-radius:12px;background:#fff}.swav2-preview{height:110px;display:grid;place-items:center;background:#f0f7f9;overflow:hidden}.swav2-img{width:100%;height:100%;object-fit:cover}.swav2-symbol{display:grid;place-items:center;width:52px;height:52px;border-radius:14px;background:#e0f1f5;color:#087a99;font:900 16px Inter,Tahoma,sans-serif}.swav2-symbol.pdf{background:#fff0ef;color:#bc4040;font-size:12px}.swav2-symbol.video{background:#e6f1fc;color:#216ca7}.swav2-symbol.audio{background:#f2eafb;color:#7c56a9;font-size:23px}.swav2-meta{display:grid;gap:4px;padding:9px}.swav2-meta b{font-size:10px;overflow-wrap:anywhere}.swav2-meta small{font-size:9px;color:var(--sw-muted)}.swav2-type{width:max-content;padding:2px 7px;border-radius:20px;background:#edf3f5;color:#526f80;font-size:9px;font-weight:800}.swav2-type.image{background:#e7f6ed;color:#218257}.swav2-type.video{background:#e7f2fc;color:#256fa8}.swav2-type.pdf{background:#fff0ef;color:#b13d3d}.swav2-type.audio{background:#f3ebfb;color:#7956a3}.swav2-media-card .swav2-actions{padding:0 8px 9px}.swav2-cat-form{display:flex;align-items:center;gap:9px;flex-wrap:wrap}.swav2-cat-form h2{width:100%}.swav2-cat-form input{flex:1;min-width:180px;min-height:38px;border:1px solid var(--sw-line);border-radius:8px;padding:8px}.swav2-cat-list>div{display:flex;align-items:center;justify-content:space-between;gap:7px;padding:10px 0;border-top:1px solid #edf2f4}.swav2-cat-list b,.swav2-cat-list small{display:block}.swav2-cat-list b{font-size:11px}.swav2-cat-list small{font-size:9px;color:var(--sw-muted)}.swav2-notice{margin:11px 0;padding:10px 13px;border-radius:9px;font-size:10px}.swav2-notice.ok{background:#e8f6ef;color:#176444;border:1px solid #c7ead8}.swav2-notice.warn{background:#fff6e4;color:#835b18;border:1px solid #f0dfb8}.swav2-empty{text-align:center;padding:27px;color:var(--sw-muted);background:#f8fbfc;border-radius:9px;font-size:11px}.swav2-foot{text-align:center;padding:15px;color:#81949e;font-size:9px}
@media(max-width:850px){.swav2-quick{grid-template-columns:repeat(2,1fr)}.swav2-media-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.swav2-upload-form{grid-template-columns:1fr 1fr}.swav2-upload-form .swav2-btn{grid-column:1/-1}}
@media(max-width:540px){.swav2{padding-inline:8px}.swav2-head{margin:0 -8px;padding:10px}.swav2-brand b{font-size:15px}.swav2-user{gap:6px}.swav2-user b{max-width:82px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.swav2-nav{margin:10px -2px;padding:6px;gap:3px}.swav2-nav a{padding:8px 9px;font-size:9px}.swav2-page-title h1{font-size:18px}.swav2-stats{grid-template-columns:1fr 1fr;gap:7px}.swav2-stats>div{padding:10px}.swav2-stats b{font-size:18px}.swav2-panel{padding:11px}.swav2-quick{gap:7px}.swav2-quick a{padding:10px}.swav2-quick b{font-size:10px}.swav2-editor{grid-template-columns:1fr;gap:10px}.swav2-editor label.full,.swav2-editor .full{grid-column:auto}.swav2-upload-form{grid-template-columns:1fr}.swav2-upload-form .swav2-btn{grid-column:auto}.swav2-media-grid{grid-template-columns:1fr 1fr;gap:7px}.swav2-preview{height:85px}.swav2-media-card .swav2-actions{gap:4px}.swav2-media-card .swav2-btn{padding:4px 6px;font-size:8px}.swav2-table{min-width:640px}}

/* 1.2.0 mobile app layout and always-visible management actions */
.swav2-head{padding-top:16px;padding-bottom:16px}
.swav2-nav{scrollbar-width:thin;overscroll-behavior-x:contain}
.swav2-news-copy{min-width:0;flex:1}
.swav2-news article{align-items:center}
.swav2-news .swav2-actions{flex:none}
.swav2-actions .swav2-danger{font-weight:900}
.swav2-btn:focus-visible{outline:3px solid #e2b34c;outline-offset:2px}
.swav2-media-card .swav2-danger{min-width:58px}
@media(max-width:620px){
 .swav2{padding:0 9px 24px;overflow-x:hidden}
 .swav2-head{margin:0 -9px;padding:15px 12px;align-items:center;flex-wrap:wrap;gap:10px}
 .swav2-brand{min-width:0;flex:1}
 .swav2-brand b{font-size:16px;line-height:1.5}
 .swav2-brand small{font-size:10px}
 .swav2-user{max-width:100%;margin-inline-start:auto}
 .swav2-user>span:nth-child(2){min-width:0}
 .swav2-user b{max-width:100px}
 .swav2-nav{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));overflow:visible;gap:5px;margin:10px 0;padding:6px}
 .swav2-nav a{justify-content:center;gap:5px;min-width:0;padding:9px 4px;white-space:normal;text-align:center;font-size:10px;line-height:1.35}
 .swav2-nav a span{font-size:16px}
 .swav2-page-title{margin:13px 2px 9px;align-items:center}
 .swav2-page-title h1{font-size:19px}
 .swav2-stats{grid-template-columns:repeat(2,minmax(0,1fr))}
 .swav2-quick{grid-template-columns:repeat(2,minmax(0,1fr))}
 .swav2-news article{align-items:flex-start;flex-direction:column;gap:8px}
 .swav2-news .swav2-actions{width:100%;justify-content:flex-start}
 .swav2-news .swav2-actions form{display:inline-flex}
 .swav2-table-scroll{overflow:visible}
 .swav2-table{display:block;min-width:0;width:100%;border:0}
 .swav2-table thead{display:none}
 .swav2-table tbody{display:grid;gap:10px}
 .swav2-table tbody tr{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 10px;padding:9px 10px;border:1px solid var(--sw-line);border-radius:12px;background:#fff;box-shadow:var(--sw-shadow)}
 .swav2-table td{display:flex;min-width:0;flex-direction:column;align-items:flex-start;gap:3px;padding:7px 2px;border:0;font-size:11px;overflow-wrap:anywhere}
 .swav2-table td:before{content:attr(data-label);display:block;color:var(--sw-muted);font-size:9px;font-weight:800}
 .swav2-table td:first-child{grid-column:1/-1;border-bottom:1px solid #edf2f4;padding-bottom:9px}
 .swav2-table td:last-child{grid-column:1/-1}
 .swav2-table td:last-child .swav2-actions{width:100%;gap:7px}
 .swav2-table .swav2-btn{min-height:35px;padding:7px 12px;font-size:10px}
 .swav2-table .swav2-actions form{display:inline-flex}
 .swav2-media-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .swav2-media-card .swav2-actions{display:grid;grid-template-columns:1fr 1fr;gap:6px}
 .swav2-media-card .swav2-actions form{display:flex;grid-column:1/-1}
 .swav2-media-card .swav2-actions form .swav2-btn{width:100%;min-height:36px}
 .swav2-upload-form{grid-template-columns:1fr}
 .swav2-upload-form .swav2-btn{grid-column:auto;width:100%}
 .swav2-editor{grid-template-columns:1fr}
 .swav2-editor label.full,.swav2-editor .full{grid-column:1/-1}
 .swav2-buttons .swav2-btn{flex:1}
 .swav2-foot{padding-bottom:20px}
}
@media(max-width:360px){
 .swav2-nav{grid-template-columns:repeat(2,minmax(0,1fr))}
 .swav2-media-grid{grid-template-columns:1fr}
 .swav2-user .swav2-avatar{display:none}
}

/* Afghan Voice-inspired single-shell admin app with a right side drawer. */
.swav2{max-width:100%;padding:0 0 24px;background:#f2f6fa;color:#17394b;min-height:100vh}
.swav2-appbar{position:sticky;top:0;z-index:9000;display:flex;align-items:center;gap:11px;min-height:62px;padding:8px 15px;background:#fff;border-bottom:1px solid #e5edf1;box-shadow:0 2px 9px rgba(7,39,62,.05)}
.swav2-menu-toggle{display:flex;flex:0 0 40px;width:40px;height:40px;flex-direction:column;justify-content:center;align-items:center;gap:5px;border:0;border-radius:11px;background:#eef5f8;cursor:pointer}
.swav2-menu-toggle span{display:block;width:19px;height:2px;border-radius:2px;background:#0b3b5a}
.swav2-appbar-logo{width:38px;height:38px;flex:0 0 38px;object-fit:contain;border-radius:10px}
.swav2-logo-letter{display:grid;place-items:center;background:#0b3b5a;color:#fff;font:900 20px Inter,Tahoma,sans-serif}
.swav2-appbar-brand{min-width:0;flex:1}
.swav2-appbar-brand b,.swav2-appbar-brand small{display:block}
.swav2-appbar-brand b{font-size:15px;font-weight:900;color:#0b3b5a}
.swav2-appbar-brand small{font-size:9px;color:#7c909e}
.swav2-appbar-user{display:grid;place-items:center;width:35px;height:35px;border-radius:50%;background:#e6f4f7;color:#075c7a;font-weight:900}
.swav2-drawer-backdrop{position:fixed;inset:0;z-index:10000;background:rgba(3,18,31,.48);opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s}
.swav2-drawer-backdrop.is-visible{opacity:1;visibility:visible}
.swav2-drawer{position:fixed;z-index:10001;inset-block:0;inset-inline-end:0;width:min(84vw,330px);height:100dvh;overflow-y:auto;display:flex;flex-direction:column;padding:18px 14px 16px;background:linear-gradient(165deg,#0b2f4f 0%,#123f68 58%,#0a3151 100%);color:#eaf4fa;box-shadow:-12px 0 35px rgba(1,20,35,.24);transform:translateX(110%);transition:transform .28s cubic-bezier(.2,.7,.2,1);overscroll-behavior:contain}
.swav2-drawer.is-open{transform:translateX(0)}
.swav2-drawer-head{display:flex;align-items:center;gap:10px;padding:4px 3px 18px;border-bottom:1px solid rgba(255,255,255,.16)}
.swav2-drawer-logo{width:58px;height:58px;flex:0 0 58px;object-fit:contain;border:2px solid #fff;border-radius:12px;background:#fff}
.swav2-drawer-head .swav2-logo{width:58px;height:58px;flex:0 0 58px;background:#fff;color:#0b3b5a;font-size:28px}
.swav2-drawer-brand{min-width:0;flex:1}
.swav2-drawer-brand b,.swav2-drawer-brand small{display:block}
.swav2-drawer-brand b{font-size:17px;color:#fff;font-weight:900}
.swav2-drawer-brand small{font-size:10px;color:#c1d6e4}
.swav2-drawer-close{width:34px;height:34px;border:1px solid rgba(255,255,255,.2);border-radius:9px;background:rgba(255,255,255,.08);color:#fff;font-size:25px;line-height:1;cursor:pointer}
.swav2-drawer-profile{display:flex;align-items:center;gap:12px;padding:17px 6px 19px;border-bottom:1px solid rgba(255,255,255,.14)}
.swav2-drawer-profile .swav2-avatar{width:48px;height:48px;flex:0 0 48px;background:#fff;color:#0c3d60;font-size:18px}
.swav2-drawer-profile b,.swav2-drawer-profile small{display:block}
.swav2-drawer-profile b{font-size:14px;color:#fff}
.swav2-drawer-profile small{font-size:10px;color:#c1d6e4}
.swav2-drawer-nav{display:grid;gap:6px;padding:14px 0}
.swav2-drawer-nav a{position:relative;display:flex;align-items:center;gap:13px;min-height:52px;padding:9px 12px;border-radius:12px;color:#e4eef6;text-decoration:none;font-size:14px;font-weight:700;transition:background .18s,color .18s}
.swav2-drawer-nav a:hover,.swav2-drawer-nav a.active{background:rgba(255,255,255,.15);color:#fff}
.swav2-drawer-nav a.active:after{content:"";position:absolute;inset-block:8px;inset-inline-start:0;width:4px;border-radius:5px;background:#e2b253}
.swav2-menu-icon{display:grid;place-items:center;width:32px;height:32px;flex:0 0 32px;border:1px solid rgba(255,255,255,.22);border-radius:9px;font:700 19px Inter,Tahoma,sans-serif;color:#d9eaf3}
.swav2-menu-active{margin-inline-start:auto;width:7px;height:7px;border-radius:50%;background:#efbd62}
.swav2-drawer-foot{display:grid;gap:4px;margin-top:auto;padding-top:14px;border-top:1px solid rgba(255,255,255,.14)}
.swav2-drawer-foot a{display:flex;align-items:center;gap:12px;padding:10px 12px;color:#dceaf2;text-decoration:none;font-size:12px}
.swav2-drawer-foot a span{font-size:18px}
.swav2-drawer-foot .swav2-logout{color:#ffd4ce}
body.swav2-drawer-open{overflow:hidden!important}
.swav2-main{width:100%;max-width:1080px;min-height:70vh;margin:0 auto;padding:13px 12px 26px}
.swav2-page-title{margin:8px 3px 14px;align-items:center}
.swav2-page-title small{font-size:9px;letter-spacing:0}
.swav2-page-title h1{font-size:20px;color:#103b59}
.swav2-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.swav2-stats>div{position:relative;min-height:77px;padding:13px 15px 12px 50px;border-radius:14px;box-shadow:0 3px 12px rgba(12,53,76,.04)}
.swav2-stats>div:after{content:"▣";position:absolute;inset-inline-end:12px;top:17px;display:grid;place-items:center;width:28px;height:28px;border-radius:9px;background:#e6f3f7;color:#0c6482;font-size:14px}
.swav2-stats b{font-size:22px;color:#0d4567}
.swav2-stats small{font-size:10px}
.swav2-panel{padding:14px;margin:12px 0;border-radius:15px;box-shadow:0 5px 18px rgba(7,51,72,.055)}
.swav2-panel-title h2,.swav2-panel h2{font-size:15px;color:#17394b}
.swav2-quick{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.swav2-quick a{display:grid;grid-template-columns:32px 1fr;align-items:center;gap:2px 8px;min-height:62px;padding:10px 11px;border-radius:13px;background:#fff}
.swav2-quick a>span{grid-row:span 2;display:grid;place-items:center;width:30px;height:30px;border-radius:9px;background:#e8f4f7;font-size:19px}
.swav2-quick b{font-size:11px}
.swav2-quick small{font-size:9px}
.swav2-news{display:grid;gap:9px}
.swav2-news article{display:grid;grid-template-columns:88px minmax(0,1fr);gap:8px 10px;align-items:center;padding:9px;border:1px solid #e7eff3;border-radius:12px;background:#fff}
.swav2-news-image{grid-row:span 2;width:88px;height:82px;overflow:hidden;border-radius:9px;background:#edf5f7}
.swav2-news-thumb{display:block;width:100%;height:100%;object-fit:cover}
.swav2-news-no-thumb{display:grid;place-items:center;color:#0b5472;background:linear-gradient(140deg,#e9f5f7,#cfe5ec);font:900 24px Inter,sans-serif}
.swav2-news-copy{min-width:0;display:grid;gap:3px}
.swav2-news-category{width:max-content;max-width:100%;padding:2px 7px;border-radius:20px;background:#e8f4f7;color:#08708d;font-size:8px}
.swav2-news-copy b{font-size:11px;line-height:1.7;color:#17394b}
.swav2-news-copy small{font-size:9px;color:#82939d}
.swav2-news .swav2-actions{grid-column:2;display:flex;flex-wrap:wrap;gap:5px}
.swav2-news .swav2-actions form{display:inline-flex}
.swav2-news .swav2-btn{min-height:29px;padding:4px 9px;font-size:9px}
.swav2-media-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.swav2-media-card{border-radius:13px}
.swav2-media-card .swav2-actions{display:grid;grid-template-columns:1fr 1fr;gap:5px}
.swav2-media-card .swav2-actions form{display:flex;grid-column:1/-1}
.swav2-media-card .swav2-actions form button{width:100%}
.swav2-table-scroll{overflow:visible}
.swav2-table{min-width:0}
.swav2-table th,.swav2-table td{font-size:11px}
.swav2-notice{font-size:11px}
.swav2-foot{display:none}
@media(max-width:420px){
 .swav2-appbar{min-height:56px;padding:7px 10px}
 .swav2-main{padding:10px 8px 22px}
 .swav2-stats{gap:7px}
 .swav2-stats>div{padding:11px 12px 10px 43px;min-height:69px}
 .swav2-stats>div:after{width:25px;height:25px;inset-inline-end:9px;top:13px}
 .swav2-stats b{font-size:19px}
 .swav2-news article{grid-template-columns:76px minmax(0,1fr);gap:7px}
 .swav2-news-image{width:76px;height:80px}
 .swav2-news .swav2-actions{gap:4px}
 .swav2-news .swav2-btn{padding:4px 7px}
}
';}
