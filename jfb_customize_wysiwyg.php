/**
 * 1. External Plugin Mapping
 * Sources advanced TinyMCE logic (Table, Code, Visuals) from Advanced Editor Tools 
 * to bypass missing or outdated core files in wp-includes.
 */
add_filter( 'mce_external_plugins', function( $plugins ) {
    $_base_path = 'tinymce-advanced/mce/';
    $plugins['table']        = plugins_url( $_base_path . 'table/plugin.min.js' );
    $plugins['code']         = plugins_url( $_base_path . 'code/plugin.min.js' );
    $plugins['visualchars']  = plugins_url( $_base_path . 'visualchars/plugin.min.js' );
    $plugins['visualblocks'] = plugins_url( $_base_path . 'visualblocks/plugin.min.js' );
    return $plugins;
} );

/**
 * 2. Editor Configuration & UI Setup
 */
$wysiwygConfig = function ( $wysiwyg_config ) {
    
    // Admin Check: Restricts advanced 'code' and 'visual' tools to authenticated admins
    $is_admin = current_user_can( 'manage_options' );
    $code_view = $is_admin ? ",code" : "";
    $extra_admin_tools = $is_admin ? ",visualchars,visualblocks" : "";

    // Interface Structure
    $wysiwyg_config['tinymce']['menubar'] = true;
    
    // Plugin Activation List
    $active_plugins = array( 'table', 'code', 'textcolor', 'colorpicker', 'fullscreen', 'charmap', 'hr', 'insertdatetime', 'visualchars', 'visualblocks' );
    $wysiwyg_config['tinymce']['plugins'] .= ',' . implode( ',', $active_plugins );

    // Custom Menu Bar (Admin-only logic for menu display)
    if ( $is_admin ) {
        $wysiwyg_config['tinymce']['menu'] = array(
            'edit'   => array( 'title' => 'Edit',   'items' => 'undo redo | cut copy paste pastetext | selectall | searchreplace' ),
            'insert' => array( 'title' => 'Insert', 'items' => 'link hr charmap insertdatetime' ),
            'view'   => array( 'title' => 'View',   'items' => 'visualaid | fullscreen' ),
            'format' => array( 'title' => 'Format', 'items' => 'bold italic underline strikethrough | formats | removeformat' ),
            'table'  => array( 'title' => 'Table',  'items' => 'inserttable tableprops deletetable | cell row column' ),
            'tools'  => array( 'title' => 'Tools',  'items' => 'code' )
        );
    }
    
    // Editor Styling: Sets default canvas font to Poppins for a modern writing experience
    $wysiwyg_config['tinymce']['content_style'] = "body { font-family: 'Poppins', sans-serif; font-size: 14px; }";

    // Toolbar Layout
    // Row 1: Typography and Colors
    $wysiwyg_config['tinymce']['toolbar1'] = 'fontselect,|,fontsizeselect,|,styleselect,|,formatselect,|,bold,italic,underline,strikethrough,|,forecolor,backcolor';
    
    // Row 2: Layout, Alignment, and Advanced Utilities
    $wysiwyg_config['tinymce']['toolbar2'] = 'alignleft,aligncenter,alignright,alignjustify,|,bullist,numlist,indent,outdent,blockquote,|,table,|,hr,|,link,unlink,|,undo,redo,|,insertdatetime' . $code_view . ',fullscreen' . $extra_admin_tools;

    /**
     * 3. Date & Time Formats
     * Standardized formats for professional report timestamps.
     */
    $wysiwyg_config['tinymce']['insertdatetime_formats'] = array(
        "%m/%d/%Y", "%d-%m-%Y", "%Y-%m-%d", "%I:%M:%S %p", "%H:%M:%S",
        "%B %d, %Y", "%b %d, %Y", "%A, %B %d, %Y", "%d %B %Y %H:%M", "%m/%d/%Y %I:%M %p"
    );

    /**
     * 4. Comprehensive Font List
     * Optimized alphabetical list with Narrow -> Regular -> Black progressions for key families.
     */
    $fonts = array(
        'Abhaya Libre=abhaya libre,serif', 'Aleo=aleo,serif', 'Alegreya=alegreya,serif',
        'Aptos Narrow=aptos narrow,sans-serif', 'Aptos=aptos,sans-serif', 'Aptos Black=aptos black,sans-serif',
        'Arapey=arapey,serif', 'Arial Narrow=arial narrow,sans-serif', 'Arial=arial,helvetica,sans-serif',
        'Arial Black=arial black,gadget,sans-serif', 'Book Antiqua=book antiqua,palatino,serif',
        'Cabin=cabin,sans-serif', 'Calibri=calibri,candara,segoe,segoe ui,optima,arial,sans-serif','Poppins=poppins,sans-serif', 'PT Sans=pt sans,sans-serif',
        'Raleway=raleway,sans-serif', 'Rakkas=rakkas,cursive', 'Roboto=roboto,sans-serif','Rokkitt=rokkitt,serif', 'Rubik=rubik,sans-serif', 'Rufina=rufina,serif',
        'Tahoma=tahoma,arial,helvetica,sans-serif', 'Times New Roman=times new roman,times,serif', 'Ubuntu=ubuntu,sans-serif', 'Verdana=verdana,geneva,sans-serif', 'Webdings=webdings',
        'Wingdings=wingdings,zapf dingbats', 'Work Sans=work sans,sans-serif'
    );
    $wysiwyg_config['tinymce']['font_formats'] = implode( ';', $fonts );

    return $wysiwyg_config;
};

// Application Hooks
add_filter( 'jet-form-builder/fields/wysiwyg-field/config', $wysiwygConfig );
add_filter( 'jet-engine/forms/fields/wysiwyg-field/config', $wysiwygConfig );
