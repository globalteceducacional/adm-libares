<?php
include("includes/connection.php");
include("includes/session_check.php");
require_once('language/language.php');
require("includes/function.php");
require_once('includes/lib/HTMLPurifier/HTMLPurifier.standalone.php');

$currentFile = $_SERVER["SCRIPT_NAME"];
$parts = Explode('/', $currentFile);
$currentFile = $parts[count($parts) - 1];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php _e(APP_NAME); ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link href="assets/sweetalert/sweetalert.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/vendor/select/css/semantic.min.css" rel="stylesheet">
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
  <style>
    /* Customização Select2 */
    .select2-container--bootstrap-5 .select2-selection {
      min-height: 38px;
      border: 1px solid #e3e7eb;
      border-radius: 0.375rem;
      background-color: #ffffff;
      transition: all 0.2s ease;
    }
    
    .select2-container--bootstrap-5 .select2-selection:focus,
    .select2-container--bootstrap-5 .select2-selection--focus {
      border-color: #adb5bd;
      background-color: #ffffff;
      box-shadow: 0 0 0 0.1rem rgba(173, 181, 189, 0.15);
    }
    
    /* Tags de categorias selecionadas - brancas com borda */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
      background-color: #ffffff !important;
      border: 1px solid #dee2e6 !important;
      color: #495057 !important;
      padding: 0.25rem 0.5rem;
      border-radius: 0.25rem;
      font-weight: 500;
    }
    
    /* Cor do X para remover */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
      color: #6c757d !important;
      cursor: pointer;
      margin-right: 0.25rem;
    }
    
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove:hover {
      color: #dc3545 !important;
    }
    
    /* Hover nas tags */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice:hover {
      background-color: #f8f9fa !important;
      border-color: #adb5bd !important;
    }
    
    /* Input de busca dentro do select2 - cor mais leve */
    .select2-container--bootstrap-5 .select2-search--inline .select2-search__field {
      background-color: transparent !important;
      border: none !important;
      color: #6c757d;
      padding: 0.375rem 0.5rem;
      font-size: 0.875rem;
    }
    
    .select2-container--bootstrap-5 .select2-search--inline .select2-search__field::placeholder {
      color: #adb5bd;
    }
    
    .select2-container--bootstrap-5 .select2-search--inline .select2-search__field:focus {
      outline: none;
    }
    
    /* Dropdown com cor mais leve */
    .select2-dropdown {
      border: 1px solid #e3e7eb;
      border-radius: 0.5rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      background-color: #ffffff;
    }
    
    /* Campo de busca no dropdown */
    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
      border: 1px solid #e3e7eb !important;
      border-radius: 0.375rem;
      padding: 0.5rem 0.75rem;
      background-color: #f8f9fa;
      color: #6c757d;
      font-size: 0.875rem;
    }
    
    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field:focus {
      border-color: #adb5bd !important;
      background-color: #ffffff;
      outline: none;
    }
    
    /* Opções do dropdown */
    .select2-results__option {
      padding: 0.5rem 0.75rem;
      color: #495057;
    }
    
    /* Opção destacada no hover */
    .select2-results__option--highlighted {
      background-color: #e9ecef !important;
      color: #495057 !important;
    }
    
    /* Placeholder mais leve */
    .select2-container--bootstrap-5 .select2-selection__placeholder {
      color: #909090;
    }
    
    /* Melhorias no campo único (autor) */
    .select2-container--bootstrap-5 .select2-selection--single {
      background-color: #ffffff;
    }
    
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
      color: #495057;
      padding-left: 0.5rem;
    }
    
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
      height: 36px;
    }
    
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow b {
      border-color: #6c757d transparent transparent transparent;
    }
    
    /* Scrollbar personalizada */
    .select2-results__options::-webkit-scrollbar {
      width: 6px;
    }
    
    .select2-results__options::-webkit-scrollbar-track {
      background: #f8f9fa;
      border-radius: 3px;
    }
    
    .select2-results__options::-webkit-scrollbar-thumb {
      background: #ced4da;
      border-radius: 3px;
    }
    
    .select2-results__options::-webkit-scrollbar-thumb:hover {
      background: #adb5bd;
    }
  </style>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="assets/ckeditor/ckeditor.js"></script>
  <script src="assets/vendor/select/js/semantic.min.js"></script>
  <style>
    .loader-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.8);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    /* Estilo para aumentar o tamanho dos ícones nos submenus */
    .nav-content .nav-link i {
      font-size: 1.2rem;
      margin-right: 8px;
    }

    /* Estilo específico para os ícones do menu Site */
    #site-nav .nav-link i {
      font-size: 1.5rem;
      margin-right: 10px;
    }

    /* Estilo específico para os ícones do menu Livros */
    #content-nav .nav-link i {
      font-size: 1.5rem;
      margin-right: 10px;
    }

    /* Estilo específico para os ícones do menu Configurações */
    #forms-nav .nav-link i {
      font-size: 1.5rem;
      margin-right: 10px;
    }

    #sidebar .nav-link i.fs-4 {
      font-size: 1.5rem !important;
      margin-right: 10px;
    }
    
    #sidebar .nav-link i.fs-5 {
      font-size: 1.25rem !important;
      margin-right: 10px;
    }
    
    #jogo-nav .nav-link i {
      display: inline-block;
      width: 24px;
      text-align: center;
      margin-right: 10px;
    }
  </style>
</head>

<body>
  <div class="loader-container">
    <div class="spinner-grow text-primary" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-secondary" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-success" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-danger" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-warning" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-info" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-light" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
    <div class="spinner-grow text-dark" role="status">
      <span class="visually-hidden">Carregando...</span>
    </div>
  </div>`
  <header id="header" class="header fixed-top d-flex align-items-center">
    <i class="bi bi-list toggle-sidebar-btn"></i>
    
    <div class="d-flex align-items-center justify-content-between ms-4">
      <a href="#" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block"><?php _e(APP_NAME); ?></span>
      </a>
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li>

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="images/<?php _e(PROFILE_IMG); ?>" alt="Perfil" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php _e(USERNAME); ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php _e(USERNAME); ?></h6>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="profile.php">
                <i class="bi bi-person"></i>
                <span>Meu Perfil</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="app_settings.php">
                <i class="bi bi-gear"></i>
                <span>Configurações da Conta</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sair</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "home.php") ? '' : 'collapsed'; ?>" href="home.php">
        <i class="bi bi-grid"></i>
        <span>Painel</span>
      </a>
    </li>

  <!-- Menu Suspenso para Site -->
    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "manage_site.php" || $currentFile == "add_site.php" || $currentFile == "edit_site.php" || $currentFile == "manage_categoria_site.php" || $currentFile == "add_categoria_site.php" || $currentFile == "edit_categoria_site.php" || $currentFile == "manage_autor_site.php" || $currentFile == "add_autor_site.php" || $currentFile == "edit_autor_site.php" || $currentFile == "secoes_site.php" || $currentFile == "add_seção_site.php") ? '' : 'collapsed'; ?>" data-bs-target="#site-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-globe fs-4"></i>
        <span>Site</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="site-nav" class="sidebar-nav nav-content collapse <?php echo (strpos($_SERVER['REQUEST_URI'], 'manage_site.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_autor_site.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_categoria_site.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_comentarios_site.php') !== false || strpos($_SERVER['REQUEST_URI'], 'secoes_site.php') !== false || strpos($_SERVER['REQUEST_URI'], 'auto_cadastro_site.php') !== false) ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_site.php") ? '' : 'collapsed'; ?>" href="manage_site.php">
            <i class="bi bi-globe-americas fs-5"></i>
            <span>Gerenciar Sites</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_autor_site.php") ? '' : 'collapsed'; ?>" href="manage_autor_site.php">
            <i class="bi bi-person fs-5"></i>
            <span>Autores</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_categoria_site.php") ? '' : 'collapsed'; ?>" href="manage_categoria_site.php">
            <i class="bi bi-tags fs-5"></i>
            <span>Categoria</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_comentarios_site.php") ? '' : 'collapsed'; ?>" href="manage_comentarios_site.php">
            <i class="bi bi-chat-left-dots-fill fs-5"></i>
            <span>Comentários</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "seçãos_site.php") ? '' : 'collapsed'; ?>" href="secoes_site.php">
            <i class="bi bi-house-heart-fill fs-5"></i>
            <span>Seção Inicial</span>
          </a>
        </li>
      </ul>
    </li>


    <!-- Menu Suspenso para Livros, Categorias, Autores, Comentários e Seção Inicial -->
    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "manage_books.php" || $currentFile == "add_book.php" || $currentFile == "edit_book.php" || $currentFile == "manage_category.php" || $currentFile == "add_category.php" || $currentFile == "manage_author.php" || $currentFile == "add_author.php" || $currentFile == "manage_comments.php" || $currentFile == "view_comments.php" || $currentFile == "home_section.php" || $currentFile == "add_section.php" || $currentFile == "edit_section.php" || $currentFile == "manage_acervo.php" || $currentFile == "add_acervo.php") ? '' : 'collapsed'; ?>" data-bs-target="#content-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-collection fs-4"></i>
        <span>Livros</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="content-nav" class="sidebar-nav nav-content collapse <?php echo (strpos($_SERVER['REQUEST_URI'], 'manage_books.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_book.php') !== false || strpos($_SERVER['REQUEST_URI'], 'edit_book.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_category.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_category.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_author.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_author.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_comments.php') !== false || strpos($_SERVER['REQUEST_URI'], 'view_comments.php') !== false || strpos($_SERVER['REQUEST_URI'], 'home_section.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_section.php') !== false || strpos($_SERVER['REQUEST_URI'], 'edit_section.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_acervo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_acervo.php') !== false) ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_books.php" || $currentFile == "add_book.php" || $currentFile == "edit_book.php") ? '' : 'collapsed'; ?>" href="manage_books.php">
            <i class="bi bi-book-half fs-5"></i>
            <span>Gerenciar Livros</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_category.php" || $currentFile == "add_category.php") ? '' : 'collapsed'; ?>" href="manage_category.php">
            <i class="bi-diagram-3-fill fs-5"></i>
            <span>Categorias</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_author.php" || $currentFile == "add_author.php") ? '' : 'collapsed'; ?>" href="manage_author.php">
            <i class="bi-person-square fs-5"></i>
            <span>Autores</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_acervo.php" || $currentFile == "add_acervo.php") ? '' : 'collapsed'; ?>" href="manage_acervo.php">
            <i class="bi bi-archive fs-5"></i>
            <span>Acervos</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_comments.php" || $currentFile == "view_comments.php") ? '' : 'collapsed'; ?>" href="manage_comments.php">
            <i class="bi bi-chat-left-dots-fill fs-5"></i>
            <span>Comentários</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "home_section.php" || $currentFile == "add_section.php" || $currentFile == "edit_section.php") ? '' : 'collapsed'; ?>" href="home_section.php">
            <i class="bi bi-house-heart-fill fs-5"></i>
            <span>Seção Inicial</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- Menu Suspenso para Jogos -->
    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "manage_jogo.php" || $currentFile == "add_jogo.php" || $currentFile == "edit_jogo.php" || $currentFile == "manage_categoria_jogo.php" || $currentFile == "add_categoria_jogo.php" || $currentFile == "edit_categoria_jogo.php" || $currentFile == "manage_autor_jogo.php" || $currentFile == "add_autor_jogo.php" || $currentFile == "edit_autor_jogo.php" || $currentFile == "secoes_jogo.php" || $currentFile == "add_seção_jogo.php") ? '' : 'collapsed'; ?>" data-bs-target="#jogo-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-controller fs-4"></i>
        <span>Jogos</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="jogo-nav" class="sidebar-nav nav-content collapse <?php echo (strpos($_SERVER['REQUEST_URI'], 'manage_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'edit_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_categoria_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_categoria_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_autor_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'add_autor_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'manage_comentarios_jogo.php') !== false || strpos($_SERVER['REQUEST_URI'], 'secoes_jogo.php') !== false) ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_jogo.php" || $currentFile == "add_jogo.php" || $currentFile == "edit_jogo.php") ? '' : 'collapsed'; ?>" href="manage_jogo.php">
            <i class="bi bi-joystick fs-5"></i>
            <span>Gerenciar Jogos</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_categoria_jogo.php" || $currentFile == "add_categoria_jogo.php") ? '' : 'collapsed'; ?>" href="manage_categoria_jogo.php">
            <i class="bi-diagram-3-fill fs-5"></i>
            <span>Categorias</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_autor_jogo.php" || $currentFile == "add_autor_jogo.php") ? '' : 'collapsed'; ?>" href="manage_autor_jogo.php">
            <i class="bi-person-square fs-5"></i>
            <span>Desenvolvedores</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "manage_comentarios_jogo.php") ? '' : 'collapsed'; ?>" href="manage_comentarios_jogo.php">
            <i class="bi bi-chat-dots-fill fs-5"></i>
            <span>Comentários</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "secoes_jogo.php") ? '' : 'collapsed'; ?>" href="secoes_jogo.php">
            <i class="bi bi-house-door-fill fs-5"></i>
            <span>Seção Inicial</span>
          </a>
        </li>
      </ul>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "manage_users.php" || $currentFile == "add_user.php") ? '' : 'collapsed'; ?>" href="manage_users.php">
        <i class="bi bi-people-fill"></i>
        <span>Usuários</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "send_notification.php") ? '' : 'collapsed'; ?>" href="send_notification.php">
        <i class="bi bi-bell-fill"></i>
        <span>Notificações</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?php echo ($currentFile == "admob_setting.php" || $currentFile == "app_settings.php" || $currentFile == "app_privacy_policy.php" || $currentFile == "api_setting.php") ? '' : 'collapsed'; ?>" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-gear-wide-connected"></i>
        <span>Configurações</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="forms-nav" class="sidebar-nav nav-content collapse <?php echo (strpos($_SERVER['REQUEST_URI'], 'admob_setting.php') !== false || strpos($_SERVER['REQUEST_URI'], 'app_settings.php') !== false || strpos($_SERVER['REQUEST_URI'], 'api_setting.php') !== false || strpos($_SERVER['REQUEST_URI'], 'app_privacy_policy.php') !== false) ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "admob_setting.php") ? '' : 'collapsed'; ?>" href="admob_setting.php">
            <i class="bi bi-award-fill"></i>
            <span>Configuração Admob</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "app_settings.php") ? '' : 'collapsed'; ?>" href="app_settings.php">
            <i class="bi bi-award-fill"></i>
            <span>Configuração Painel e APP</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "api_setting.php") ? '' : 'collapsed'; ?>" href="api_setting.php">
            <i class="bi bi-award-fill"></i>
            <span>Configuração API</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentFile == "app_privacy_policy.php") ? '' : 'collapsed'; ?>" href="app_privacy_policy.php">
            <i class="bi bi-award-fill"></i>
            <span>App Política de Privacidade</span>
          </a>
        </li>
      </ul>
    </li>

    <li class="A">
      <a class="nav-link <?php echo ($currentFile == "api_urls.php") ? '' : 'collapsed'; ?>" href="api_urls.php">
        <i class="bi bi-sliders"></i>
        <span>API URLS</span>
      </a>
    </li>
  </ul>
</aside><!-- End Sidebar-->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var loaderContainer = document.querySelector('.loader-container');
      if (loaderContainer) {
        loaderContainer.style.display = 'none';
      }
    });
  </script>