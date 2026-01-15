<?php

/**
 * Plugin Name:       REST API Related
 * Version:           1.0.0
 * Description:       Practice For REST API
 * Author:            Muhammad Aniab
 * Author URI:        example.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * 
 */

class rar_rest_api_related{
    public function __construct(){
        add_action('rest_api_init',[$this,'rest_api_register']);
    }

    public function rest_api_register(){
        register_rest_route( 'muhammad/v1', '/posts', [
            'methods'=>'GET',
            'callback'=>[$this,'api_show_get'],
        ] );

        register_rest_route(  'muhammad/v1', '/posts', [
            'methods'=>'POST',
            'callback'=>[$this,'api_show_post'],
        ] );

        register_rest_route( 'muhammad/v1', '/author/(?P<id>\d+)',  [
            'methods'=>'GET',
            'callback'=>[$this,'api_show_author'],
        ]);

        register_rest_route('muhammad/v1', '/authdata',[
            'method'=>'GET',
            'callback'=> [$this,'api_show_authdata'],
            'permassion_callback'=> function($data){
                return is_user_logged_in();
            }
        ]);
    }

    function api_show_authdata($data){
    $current_user=wp_get_current_user();
        return rest_ensure_response([
            'name'=>'Muhammad',
            'id'=>'52',
            'user'=> $current_user->display_name,

        ]);
    }

    function api_show_author($data){
        $author_id= $data->get_params('author');
        return rest_ensure_response( [
            'author'=> $author_id,
        ] );
    }
    function api_show_post($data){
        $param=$data->get_params();
        return rest_ensure_response( [
        'name'=>'This is api content for POST',
        'id'=>'15',
        'params_data'=>$param,
    ]);
    }
    

    function api_show_get($data){
        return rest_ensure_response( [
        'name'=>'This is api content for GET',
        'id'=>'15',
    ]);
    }

    
}

new rar_rest_api_related();