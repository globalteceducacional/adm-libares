<?php //error_reporting(0);

#Admin Login
function adminUser($username, $password)
{

    global $mysqli;
    mysqli_set_charset($mysqli, "utf8");
    $sql = "SELECT id,username FROM tbl_admin where username = '" . $username . "' and password = '" . md5($password) . "'";
    $result = mysqli_query($mysqli, $sql);
    $num_rows = mysqli_num_rows($result);

    if ($num_rows > 0) {
        while ($row = mysqli_fetch_array($result)) {
            echo $_SESSION['ADMIN_ID'] = $row['id'];
            echo $_SESSION['ADMIN_USERNAME'] = $row['username'];

            return true;
        }
    }
}
function checkSignSalt($data_info)
{

    $key = "vocsyinfotech";

    $data_json = $data_info;

    $data_arr = json_decode(urldecode($data_json), true);

    return $data_arr;
}

// Nova função para validação e sanitização de entrada
function sanitizeInput($input) {
    global $mysqli;
    
    if(is_array($input)) {
        $sanitized = array();
        foreach($input as $key => $value) {
            $sanitized[$key] = sanitizeInput($value);
        }
        return $sanitized;
    }
    
    if(is_string($input)) {
        // Remove caracteres que podem causar problemas
        $input = trim($input);
        
        // Preservar quebras de linha - não converter \r\n para \\r\\n
        // Se conteúdo já for HTML (contém tags), não fazer escape
        if (strip_tags($input) != $input) {
            // É conteúdo HTML, apenas garantir que é seguro para SQL
            return $mysqli->real_escape_string($input);
        } else {
            // Escapa caracteres especiais para o MySQL sem converter quebras de linha
            return $mysqli->real_escape_string($input);
        }
    }
    
    return $input;
}

# Insert Data - Versão modificada
function Insert($table, $data)
{
    global $mysqli;
    
    // Garante que a conexão está usando UTF-8
    mysqli_set_charset($mysqli, "utf8mb4");
    
    // Não usamos sanitizeInput aqui, para evitar dupla codificação
    // $sanitized_data = sanitizeInput($data); 
    $sanitized_data = $data; // Assumimos que os dados já foram sanitizados antes
    
    $fields = array_keys($sanitized_data);
    $values = array_values($sanitized_data);
    
    // Prepara a query usando prepared statements
    $fields_str = implode(",", $fields);
    $placeholders = str_repeat("?,", count($fields) - 1) . "?";
    
    $stmt = $mysqli->prepare("INSERT INTO $table ($fields_str) VALUES ($placeholders)");
    
    if($stmt === false) {
        error_log("Erro na preparação da query: " . $mysqli->error);
        return false;
    }
    
    // Cria array de tipos para bind_param
    $types = str_repeat("s", count($values));
    
    // Referências para bind_param
    $refs = array();
    $refs[] = &$types;
    foreach($values as $key => $value) {
        $refs[] = &$values[$key];
    }
    
    call_user_func_array(array($stmt, 'bind_param'), $refs);
    
    if(!$stmt->execute()) {
        error_log("Erro na execução da query: " . $stmt->error);
        $stmt->close();
        return false;
    }
    
    $stmt->close();
    return true;
}

// Update Data - Versão modificada
function Update($table_name, $form_data, $where_clause = '')
{
    global $mysqli;
    
    // Garante que a conexão está usando UTF-8
    mysqli_set_charset($mysqli, "utf8mb4");
    
    // Sanitiza os dados
    $sanitized_data = sanitizeInput($form_data);
    
    // Prepara os campos para update
    $sets = array();
    $values = array();
    $types = "";
    
    foreach($sanitized_data as $column => $value) {
        $sets[] = "`" . $column . "` = ?";
        $values[] = $value;
        $types .= "s"; // assume string para todos os valores
    }
    
    // Monta a query base
    $sql = "UPDATE " . $table_name . " SET " . implode(', ', $sets);
    
    // Adiciona where clause se existir
    if(!empty($where_clause)) {
        if(substr(strtoupper(trim($where_clause)), 0, 5) != 'WHERE') {
            $sql .= " WHERE " . $where_clause;
        } else {
            $sql .= " " . trim($where_clause);
        }
    }
    
    // Prepara e executa a query
    $stmt = $mysqli->prepare($sql);
    
    if($stmt === false) {
        die("Erro na preparação da query: " . $mysqli->error);
    }
    
    // Referências para bind_param
    $refs = array();
    $refs[] = &$types;
    foreach($values as $key => $value) {
        $refs[] = &$values[$key];
    }
    
    call_user_func_array(array($stmt, 'bind_param'), $refs);
    
    if(!$stmt->execute()) {
        die("Erro na execução da query: " . $stmt->error);
    }
    
    $stmt->close();
    return true;
}

//Delete Data, the where clause is left optional incase the user wants to delete every row!
function Delete($table_name, $where_clause = '')
{
    global $mysqli;
    // check for optional where clause
    $whereSQL = '';
    if (!empty($where_clause)) {
        // check to see if the 'where' keyword exists
        if (substr(strtoupper(trim($where_clause)), 0, 5) != 'WHERE') {
            // not found, add keyword
            $whereSQL = " WHERE " . $where_clause;
        } else {
            $whereSQL = " " . trim($where_clause);
        }
    }
    // build the query
    $sql = "DELETE FROM " . $table_name . $whereSQL;

    // run and return the query result resource
    return mysqli_query($mysqli, $sql);
}
function thousandsNumberFormat($num)
{

    if ($num > 1000) {

        $x = round($num);
        $x_number_format = number_format($x);
        $x_array = explode(',', $x_number_format);
        $x_parts = array(' K', ' M', ' B', ' T');
        $x_count_parts = count($x_array) - 1;
        $x_display = $x;
        $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
        $x_display .= $x_parts[$x_count_parts - 1];

        return $x_display;
    }

    return $num;
}
//GCM function
function Send_GCM_msg($registration_id, $data)
{
    $data1['data'] = $data;

    $url = 'https://fcm.googleapis.com/fcm/send';

    $registatoin_ids = array($registration_id);

    $fields = array(
        'registration_ids' => $registatoin_ids,
        'data' => $data1,
    );

    $headers = array(
        'Authorization: key=' . getenv('APP_GCM_KEY') . '',
        'Content-Type: application/json'
    );
    // Open connection
    $ch = curl_init();

    // Set the url, number of POST vars, POST data
    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Disabling SSL Certificate support temporarly
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

    // Execute post
    $result = curl_exec($ch);
    if ($result === FALSE) {
        die('Curl failed: ' . curl_error($ch));
    }

    // Close connection
    curl_close($ch);
    //echo $result;exit;
}


//Image compress
function compress_image($source_url, $destination_url, $quality)
{
    // Verificar se a extensão GD está habilitada
    if (!extension_loaded('gd') || !function_exists('imagecreatefromjpeg')) {
        error_log("Extensão GD não está habilitada no PHP. Por favor, habilite a extensão GD no php.ini");
        // Tentar copiar o arquivo original sem compressão
        if (file_exists($source_url)) {
            @copy($source_url, $destination_url);
            return $destination_url;
        }
        return false;
    }
    
    // Verificar se o arquivo fonte existe
    if (!file_exists($source_url)) {
        error_log("Arquivo fonte não encontrado: " . $source_url);
        return false;
    }

    $info = getimagesize($source_url);
    if ($info === false) {
        error_log("Não foi possível obter informações da imagem: " . $source_url);
        return false;
    }
    
    // Garante que o destino tenha extensão .jpg
    $destination_url = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $destination_url);

    $image = false;
    if ($info['mime'] == 'image/jpeg') {
        $image = imagecreatefromjpeg($source_url);
    } elseif ($info['mime'] == 'image/gif') {
        $image = imagecreatefromgif($source_url);
    } elseif ($info['mime'] == 'image/png') {
        $image = imagecreatefrompng($source_url);
        if ($image !== false) {
            // Preservar transparência para PNG
            imagealphablending($image, true);
            imagesavealpha($image, true);
        }
    } else {
        error_log("Tipo de imagem não suportado: " . $info['mime']);
        return false;
    }

    if ($image === false) {
        error_log("Erro ao carregar a imagem: " . $source_url);
        return false;
    }

    // Criar uma nova imagem com fundo branco (para remover transparência)
    $width = imagesx($image);
    $height = imagesy($image);
    $new_image = imagecreatetruecolor($width, $height);
    $white = imagecolorallocate($new_image, 255, 255, 255);
    imagefill($new_image, 0, 0, $white);
    
    // Copiar a imagem original para a nova imagem com fundo branco
    imagecopy($new_image, $image, 0, 0, 0, 0, $width, $height);
    
    // Salvar como JPG
    $result = imagejpeg($new_image, $destination_url, $quality);
    
    // Liberar memória
    imagedestroy($image);
    imagedestroy($new_image);
    
    if ($result === false) {
        error_log("Erro ao salvar a imagem comprimida: " . $destination_url);
        return false;
    }
    
    return $destination_url;
}

//Create Thumb Image
function create_thumb_image($target_folder = '', $thumb_folder = '', $thumb_width = '', $thumb_height = '')
{
    // Verificar se a extensão GD está habilitada
    if (!extension_loaded('gd') || !function_exists('imagecreatefromjpeg')) {
        error_log("Extensão GD não está habilitada no PHP. Por favor, habilite a extensão GD no php.ini");
        // Tentar copiar o arquivo original sem redimensionar
        if (file_exists($target_folder)) {
            @copy($target_folder, $thumb_folder);
            return $thumb_folder;
        }
        return false;
    }
    
    //folder path setup
    $target_path = $target_folder;
    $thumb_path = $thumb_folder;

    // Garante que o thumbnail tenha extensão .jpg
    $thumb_path = preg_replace('/\.(png|gif|jpeg|jpg)$/i', '.jpg', $thumb_path);
    
    $thumbnail = $thumb_path;
    $upload_image = $target_path;

    // Verificar se o arquivo existe
    if (!file_exists($upload_image)) {
        error_log("Arquivo não encontrado: " . $upload_image);
        return false;
    }

    // Obter informações da imagem
    $image_info = getimagesize($upload_image);
    if ($image_info === false) {
        error_log("Não foi possível obter informações da imagem: " . $upload_image);
        return false;
    }

    list($width, $height) = $image_info;
    $thumb_create = imagecreatetruecolor($thumb_width, $thumb_height);
    
    // Fundo branco para remover transparência
    $white = imagecolorallocate($thumb_create, 255, 255, 255);
    imagefill($thumb_create, 0, 0, $white);
    
    // Determina o tipo MIME da imagem
    $mime_type = $image_info['mime'];
    
    // Criar imagem fonte baseada no tipo MIME
    $source = false;
    switch ($mime_type) {
        case 'image/jpeg':
            $source = imagecreatefromjpeg($upload_image);
            break;
        case 'image/png':
            $source = imagecreatefrompng($upload_image);
            if ($source !== false) {
                // Preservar transparência para PNG
                imagealphablending($source, true);
                imagesavealpha($source, true);
            }
            break;
        case 'image/gif':
            $source = imagecreatefromgif($upload_image);
            break;
        default:
            error_log("Tipo de imagem não suportado: " . $mime_type);
            return false;
    }
    
    // Verificar se a imagem foi carregada com sucesso
    if ($source === false) {
        error_log("Erro ao carregar a imagem: " . $upload_image);
        imagedestroy($thumb_create);
        return false;
    }
    
    imagecopyresized($thumb_create, $source, 0, 0, 0, 0, $thumb_width, $thumb_height, $width, $height);

    // Sempre salvar como JPG
    $result = imagejpeg($thumb_create, $thumbnail, 80);
    
    // Liberar memória
    imagedestroy($source);
    imagedestroy($thumb_create);
    
    return $result;
}

// Substitui a função cleanInput antiga
function cleanInput($inputText) {
    return sanitizeInput($inputText);
}
   
// Get base url
function getBaseUrl($array = false)
{
    $protocol = "http";
    $host = "";
    $port = "";
    $dir = "";

    // Get protocol
    if (array_key_exists("HTTPS", $_SERVER) && $_SERVER["HTTPS"] != "") {
        if ($_SERVER["HTTPS"] == "on") {
            $protocol = "https";
        } else {
            $protocol = "http";
        }
    } elseif (array_key_exists("REQUEST_SCHEME", $_SERVER) && $_SERVER["REQUEST_SCHEME"] != "") {
        $protocol = $_SERVER["REQUEST_SCHEME"];
    }

    // Get host
    if (array_key_exists("HTTP_X_FORWARDED_HOST", $_SERVER) && $_SERVER["HTTP_X_FORWARDED_HOST"] != "") {
        $host = trim(end(explode(',', $_SERVER["HTTP_X_FORWARDED_HOST"])));
    } elseif (array_key_exists("SERVER_NAME", $_SERVER) && $_SERVER["SERVER_NAME"] != "") {
        $host = $_SERVER["SERVER_NAME"];
    } elseif (array_key_exists("HTTP_HOST", $_SERVER) && $_SERVER["HTTP_HOST"] != "") {
        $host = $_SERVER["HTTP_HOST"];
    } elseif (array_key_exists("SERVER_ADDR", $_SERVER) && $_SERVER["SERVER_ADDR"] != "") {
        $host = $_SERVER["SERVER_ADDR"];
    }
    //elseif(array_key_exists("SSL_TLS_SNI", $_SERVER) && $_SERVER["SSL_TLS_SNI"] != "") { $host = $_SERVER["SSL_TLS_SNI"]; }

    // Get port
    if (array_key_exists("SERVER_PORT", $_SERVER) && $_SERVER["SERVER_PORT"] != "") {
        $port = $_SERVER["SERVER_PORT"];
    } elseif (stripos($host, ":") !== false) {
        $port = substr($host, (stripos($host, ":") + 1));
    }
    // Remove port from host
    $host = preg_replace("/:\d+$/", "", $host);

    // Get dir
    if (array_key_exists("SCRIPT_NAME", $_SERVER) && $_SERVER["SCRIPT_NAME"] != "") {
        $dir = $_SERVER["SCRIPT_NAME"];
    } elseif (array_key_exists("PHP_SELF", $_SERVER) && $_SERVER["PHP_SELF"] != "") {
        $dir = $_SERVER["PHP_SELF"];
    } elseif (array_key_exists("REQUEST_URI", $_SERVER) && $_SERVER["REQUEST_URI"] != "") {
        $dir = $_SERVER["REQUEST_URI"];
    }
    // Shorten to main dir
    if (stripos($dir, "/") !== false) {
        $dir = substr($dir, 0, (strripos($dir, "/") + 1));
    }

    // Create return value
    if (!$array) {
        if ($port == "80" || $port == "443" || $port == "") {
            $port = "";
        } else {
            $port = ":" . $port;
        }
        return htmlspecialchars($protocol . "://" . $host . $port . $dir, ENT_QUOTES);
    } else {
        return ["protocol" => $protocol, "host" => $host, "port" => $port, "dir" => $dir];
    }
}

function my_encrypt($data, $key)
{
    // Remove the base64 encoding from our key
    $encryption_key = base64_decode($key);
    // Generate an initialization vector
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    // Encrypt the data using AES 256 encryption in CBC mode using our encryption key and initialization vector.
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryption_key, 0, $iv);
    // The $iv is just as important as the key for decrypting, so save it with our encrypted data using a unique separator (::)
    return base64_encode($encrypted . '::' . $iv);
}

function my_decrypt($data, $key)
{
    // Remove the base64 encoding from our key
    $encryption_key = base64_decode($key);
    // To decrypt, split the encrypted data from our IV - our unique separator used was "::"
    list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
    return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
}
function pre($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}


function __($string, $allow_html = false)
{
    global $mysqli;
    if ($allow_html) {
        $string =  html_entity_decode($string);
    } else {
        $string = mysqli_real_escape_string($mysqli, $string);
    }
    return $string;
}

function _e($string, $allow_html = false)
{
    if ($allow_html) {
        // Para conteúdo HTML, decodificamos entidades HTML e removemos barras invertidas de escape
        $string = html_entity_decode($string);
        $string = stripslashes($string);
    } else {
        // Para texto normal, apenas exibimos o conteúdo sem processamento adicional
        // Removendo mysqli_real_escape_string que não é necessário para exibição
        $string = $string;
    }
    echo $string;
}

function validate_input($input, $allow_html = false, $allow_iframe = false)
{
    if ($input == null) {
        return $input;
    }
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = validate_input($value, $allow_html);
        }
        return $input;
    } else {

        if ($allow_html) {
            $config = HTMLPurifier_Config::createDefault();
            $config->set('HTML.Nofollow', true);
            $config->set('HTML.TargetBlank', true);
            $config->set('Attr.EnableID', true);
            $config->set('CSS.AllowTricky', true);

            if ($allow_iframe) {
                $config->set('HTML.SafeIframe', true);
                $config->set('URI.SafeIframeRegexp', '%^(https?:)?//%'); //allow Safe Url
            }
            $config->set('HTML.Allowed', 'p,b,i,em,br,strong,div,a,span,ul,ol,li,img,table,thead,th,tr,td,iframe');
            $config->set('HTML.AllowedAttributes', 'a.href,a.target,a.rel,a.id,src, height, width, alt, style, class');

            $def = $config->getHTMLDefinition(true);
            $def->addAttribute('iframe', 'allowfullscreen', 'Bool');

            $purifier = new HTMLPurifier($config);
            $input = $purifier->purify($input);
            
            // Remover caracteres \n e \r literais que podem aparecer ao copiar/colar
            // Remover a string literal "\n" e "\r" (não os caracteres de quebra de linha)
            $input = str_replace(['\r\n', '\n\n', '\n', '\r'], '', $input);
            
            // Também remover os caracteres de quebra de linha reais
            $input = str_replace(["\r\n", "\r", "\n"], '', $input);
            
            // Remover espaços em branco excessivos
            $input = trim($input);
            
            // Para textos HTML, não aplicamos htmlentities, pois queremos preservar as tags
        } else {
            $input = strip_tags($input);
            // Para URLs, não aplicamos htmlentities para preservar caracteres especiais
            if (!is_url($input)) {
                // Usamos ENT_QUOTES para converter aspas simples e duplas apenas para texto normal
                $input = htmlentities($input, ENT_QUOTES, 'UTF-8');
            }
        }
        $input = trim($input);

        return $input;
    }
}

// Função auxiliar para detectar se é uma URL
function is_url($string) {
    return filter_var($string, FILTER_VALIDATE_URL) !== false || 
           preg_match('/^https?:\/\//', $string);
}

// Função para limpar URLs corrompidas com entidades HTML múltiplas
function clean_corrupted_url($url) {
    if (empty($url)) {
        return $url;
    }
    
    // Decodificar múltiplas entidades HTML
    $url = html_entity_decode($url, ENT_QUOTES, 'UTF-8');
    $url = html_entity_decode($url, ENT_QUOTES, 'UTF-8'); // Dupla decodificação para casos extremos
    
    // Limpar caracteres problemáticos comuns
    $url = str_replace(['&amp;', '&lt;', '&gt;', '&quot;', '&#039;'], ['&', '<', '>', '"', "'"], $url);
    
    return trim($url);
}

// Função para buscar acervo_id do usuário
function get_user_acervo_id($user_id) {
    global $mysqli;
    
    if (empty($user_id)) {
        return null;
    }
    
    $query = "SELECT acervo_id FROM tbl_users WHERE id = " . intval($user_id) . " LIMIT 1";
    $result = mysqli_query($mysqli, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $acervo_id = $row['acervo_id'];
        mysqli_free_result($result);
        return !empty($acervo_id) ? intval($acervo_id) : null;
    }
    
    return null;
}

// Função auxiliar para adicionar filtro de acervo no SQL
function add_acervo_filter($query, $acervo_id) {
    if (empty($acervo_id)) {
        return $query; // Sem filtro se não houver acervo
    }
    
    // Verifica se já tem INNER JOIN com livros_acervos
    if (strpos($query, 'livros_acervos') === false) {
        // Adiciona o JOIN
        $query = str_replace(
            'FROM tbl_books',
            'FROM tbl_books INNER JOIN livros_acervos la ON la.book_id = tbl_books.id',
            $query
        );
        
        // Adiciona o WHERE ou AND
        if (stripos($query, 'WHERE') !== false) {
            $query .= " AND la.acervo_id = " . intval($acervo_id);
        } else {
            $query .= " WHERE la.acervo_id = " . intval($acervo_id);
        }
    } else {
        // Se já tem JOIN, apenas adiciona/atualiza a condição
        if (stripos($query, 'la.acervo_id') === false) {
            if (stripos($query, 'WHERE') !== false) {
                $query .= " AND la.acervo_id = " . intval($acervo_id);
            } else {
                $query .= " WHERE la.acervo_id = " . intval($acervo_id);
            }
        }
    }
    
    return $query;
}

// Função para verificar se um livro pertence a um acervo
function book_belongs_to_acervo($book_id, $acervo_id) {
    global $mysqli;
    
    if (empty($book_id) || empty($acervo_id)) {
        return false;
    }
    
    $query = "SELECT COUNT(*) as total FROM livros_acervos WHERE book_id = " . intval($book_id) . " AND acervo_id = " . intval($acervo_id);
    $result = mysqli_query($mysqli, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
        return $row['total'] > 0;
    }
    
    return false;
}

// Função para filtrar lista de IDs de livros por acervo (para home_section)
function filter_book_ids_by_acervo($book_ids_string, $acervo_id) {
    global $mysqli;
    
    if (empty($book_ids_string) || empty($acervo_id)) {
        return $book_ids_string;
    }
    
    // Limpar e converter string de IDs em array
    $book_ids = array_filter(array_map('intval', explode(',', trim($book_ids_string))));
    
    if (empty($book_ids)) {
        return '';
    }
    
    // Buscar apenas IDs que pertencem ao acervo
    $ids_escaped = array_map('intval', $book_ids);
    $ids_string = implode(',', $ids_escaped);
    
    $query = "SELECT book_id FROM livros_acervos WHERE acervo_id = " . intval($acervo_id) . " AND book_id IN ($ids_string)";
    $result = mysqli_query($mysqli, $query);
    
    $filtered_ids = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $filtered_ids[] = $row['book_id'];
        }
        mysqli_free_result($result);
    }
    
    return implode(',', $filtered_ids);
}

/**
 * Verifica se já existe uma seção inicial (livros) com o mesmo título.
 * Comparação case-insensitive e ignorando espaços no início/fim.
 * Uso: bloquear "teatro", "Teatro", "TEATRO", " teatro " como duplicatas.
 *
 * @param string $title Título a verificar
 * @param int|null $exclude_id ID da seção a excluir da busca (ao editar)
 * @return bool true se já existir, false se o título estiver livre
 */
function section_title_exists($title, $exclude_id = null) {
    global $mysqli;

    $title_trimmed = trim($title);
    if ($title_trimmed === '') {
        return false;
    }

    $escaped = $mysqli->real_escape_string($title_trimmed);
    $sql = "SELECT id FROM tbl_home_section WHERE LOWER(TRIM(section_title)) = LOWER(TRIM('" . $escaped . "'))";
    if ($exclude_id !== null && $exclude_id !== '') {
        $exclude_id = intval($exclude_id);
        $sql .= " AND id != " . $exclude_id;
    }
    $sql .= " LIMIT 1";
    $result = mysqli_query($mysqli, $sql);
    if (!$result) {
        return false;
    }
    $exists = mysqli_num_rows($result) > 0;
    mysqli_free_result($result);
    return $exists;
}