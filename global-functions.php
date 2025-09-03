<?
//function for pwd encryption & decryption starts
function encrypt_decrypt($action, $string) {
    $output = false;
    $encrypt_method = "AES-256-CBC";
    $secret_key = 'AllisWEll-123CBE';
    $secret_iv = 'AllisWEll-123CBE';
    // hash
    $key = hash('sha256', $secret_key);
    
    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    if ( $action == 'encrypt' ) {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } else if( $action == 'decrypt' ) {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }
    return $output;
}
//function for pwd encryption & decryption ends

//function for removing tags and slashes
function remove_slash_other_tags($text) {
	$stripslashes_result=stripslashes($text);
	$final_result=strip_tags($stripslashes_result,"<p><a><i><span><b><strong><li><ul><h1><h2><h3><h4><h5><h6><address><area><blockquote><br><center><button><caption><em><fieldset><figure><font><form><frame><frameset><head><hr><iframe><img><label><link><map><ol><optgroup><option><pre><select><small><source><style><sub><sup><col><textarea><u><video><wbr><canvas><figcaption><audio><track><nav><meta><head><base><script><table><th><thead><tbody><td><tfoot><tr><tt>");
	//$final_result = preg_replace('/<[\/]*div[^>]*>/i', '', $stripslashes_result);
		return( $final_result );
}
//function for removing tags and slashes ends

function get_absolute_directory_path()
{
    $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    
    if($_SERVER['SERVER_NAME'] == 'localhost')
    {
        $directory_path = $protocol.$_SERVER['SERVER_NAME'].dirname($_SERVER['PHP_SELF']).'/';
    }
    else
    {
        $domainName = $_SERVER['HTTP_HOST'];
        $directory_path = $protocol.$domainName.dirname($_SERVER['PHP_SELF']);
    }
    return $directory_path;
}

function get_absolute_url($url_type, $slug1, $slug2)
{
    $host_name = get_absolute_directory_path();
    if($url_type == 'category')
    {
        $slug_url = 'category/'.$slug1;
    }
    if($url_type == 'features')
    {
        $slug_url = 'features/'.$slug1;
    }
    if($url_type == 'attributes')
    {
        $slug_url = 'attributes/'.$slug1;
    }
    
    if($url_type == 'subcategory')
    {
        $slug_url = 'category/'.$slug1.'/'.$slug2;
    }
    if($url_type == 'product')
    {
        $slug_url = 'product/'.$slug1;
    }
    if($url_type == 'blog')
    {
        $slug_url = 'blog/'.$slug1.'/';
    }
    if($url_type == 'page')
    {
        if($slug1 == 'index.php')
        {
            $slug_url = '';
        }
        else
        {
            $slug_url = str_replace(".php","/", $slug1);
        }
    }
    
    $absolute_url = $host_name.$slug_url;
    return $absolute_url;
}

//function for getting page_url starts
function get_page_url()
{
    $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    
    if($_SERVER['SERVER_NAME'] == 'localhost')
    {
        $page_url = $protocol.$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
    }
    else
    {
        $domainName = $_SERVER['HTTP_HOST'];
        $page_url = $protocol.$domainName.$_SERVER['REQUEST_URI'];
    }
    return $page_url;
}
//function for getting page_url ends

?>