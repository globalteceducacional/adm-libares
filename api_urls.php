<?php
$page_title = "Exemplo de URLs da API";
include("includes/header.php");

$file_path = 'https://' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI']) . '/';
?>
<style type="text/css">
    /* width */
    ::-webkit-scrollbar {
        width: 10px;
    }

    /* Track */
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Handle */
    ::-webkit-scrollbar-thumb {
        background: #888;
    }

    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
<main id="main" class="main">
    <section class="section">
        <div class="row  g-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body g-3"><br>
                        <div class="pagetitle mb-5">
                            <h1><?php _e($page_title); ?></h1>

                        </div><!-- End Page Title -->
                        <pre style="overflow-x: scroll !important;">
                                        <br><b>Home :-</b> <?php echo $file_path . "api.php?home" ?><br>
                                        <br><b>Últimos livros :-</b> <?php echo $file_path . "api.php?latest" ?><br>
                                        <br><b>Todos os livros :-</b> <?php echo $file_path . "api.php?allbook" ?><br>
                                        <br><b>Pesquisar livros :-</b><?php echo $file_path . "api.php?search_text=Wi" ?><br>
                                        <br><b>Lista de categorias :-</b><?php echo $file_path . "api.php?cat_list" ?><br>
                                        <br><b>Lista de autores :-</b> <?php echo $file_path . "api.php?author_list" ?><br>
                                        <br><b>Lista de livros por ID da categoria :-</b> <?php echo $file_path . "api.php?cat_id=3" ?><br>
                                        <br><b>Lista de livros por ID do autor :-</b> <?php echo $file_path . "api.php?author_id=1" ?><br>
                                        <br><b>Livro único :-</b> <?php echo $file_path . "api.php?book_id=20" ?><br>
                                        <br><b>Avaliação :-</b> <?php echo $file_path . "api_rating.php?book_id=20&device_id=123&user_id=2&rate=4" ?><br>
                                        <br><b>Comentário do usuário :-</b> <?php echo $file_path . "api_comment.php?book_id=20&user_name=kuldip&comment_text=test" ?><br>
                                        <br><b>Obter todos os comentários :-</b> <?php echo $file_path . "api.php?get_all_comments&books_id=25" ?><br>
                                        <br><b>Remover comentário :-</b> <?php echo $file_path . "api.php?removecomment&comment_id=78" ?><br>
                                        <br><b>Remover usuário :-</b> <?php echo $file_path . "api.php?removeuser&user_id=78" ?><br>
                                        <br><b>Continuar lendo :-</b> <?php echo $file_path . "api.php?continue_reading&con_user_id=2&con_book_id=3" ?><br>
                                        <br><b>Obter continuar lendo :-</b> <?php echo $file_path . "api.php?con_reding_book&con_read_user_id=1" ?><br>
                                        <br><b>Detalhes do app :-</b> <?php echo $file_path . "api.php?app_details" ?><br>
                                        <br><b>Cadastro de usuário :-</b><?php echo $file_path . "user_register_api.php?name=john&email=john@gmail.com&password=123456&phone=1234567891&type=Google&auth_id=dfdfgdfgdg" ?><br>
                                        <br><b>Login de usuário :-</b> <?php echo $file_path . "user_login_api.php?email=john@gmail.com&password=123456&type=Google&auth_id=dfdfgdfgdg" ?><br>
                                        <br><b>Perfil de usuário :-</b> <?php echo $file_path . "user_profile_api.php?id=2" ?><br>
                                        <br><b>Atualização do perfil do usuário :-</b><?php echo $file_path . "user_profile_update_api.php?user_id=2&name=john&email=john@gmail.com&password=123456&phone=1234567891" ?><br>
                                        <br><b>Esqueceu sua senha :-</b><?php echo $file_path . "user_forgot_pass_api.php?email=john@gmail.com" ?><br>
                                        <br><b>Lista da seção inicial :-</b><?php echo $file_path . "api.php?method_name=home_section" ?><br>
                                        <br><b>Lista de livros por ID da seção inicial :-</b><?php echo $file_path . "api.php?method_name=home_section_id&homesection_id=1&page=1" ?><br>
                                        <br><b>Comentário do usuário</b>(Método: user_comment)(Parâmetros: book_id, user_id, comment_text)
                                        <br><b>Obter comentários do livro</b> (Método: get_all_comments) (Parâmetros: book_id, user_id, page) 
                                        <br><b>Excluir comentário do livro</b> (Método: delete_comment)(Parâmetros: comment_id, book_id)
                                </pre>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
<?php include("includes/footer.php"); ?>