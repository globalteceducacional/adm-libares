<?php
$page_title = "Ver Comentários";

include('includes/header.php');

function total_comments($book_id)
{
    global $mysqli;

    $query = "SELECT COUNT(*) AS total_comments FROM tbl_comments WHERE `book_id`='$book_id'";
    $sql = mysqli_query($mysqli, $query) or die(mysqli_error());
    $row = mysqli_fetch_assoc($sql);
    return stripslashes($row['total_comments']);
}

function get_thumb($filename, $thumb_size)
{
    $file_path = getBaseUrl();
    return $thumb_path = $file_path . 'thumb.php?src=' . $filename . '&size=' . $thumb_size;
}

$id = trim($_GET['book_id']);

$sql = "SELECT * FROM tbl_books LEFT JOIN tbl_category ON tbl_books.cat_id=tbl_category.cid WHERE tbl_books.status='1' AND tbl_books.id='$id'";
$res = mysqli_query($mysqli, $sql);
$row = mysqli_fetch_assoc($res);

$sql1 = "SELECT tbl_comments.*, tbl_users.`user_image` FROM tbl_comments,tbl_users WHERE tbl_comments.`book_id`='$id' and tbl_users.name=tbl_comments.user_name ORDER BY tbl_comments.`comment_text` DESC";
echo $sql1;
echo "hjkl";
$res_comment = mysqli_query($mysqli, $sql1) or die(mysqli_error($mysqli));
$arr_dates = array();
$i = 0;

while ($comment = mysqli_fetch_assoc($res_comment)) {
    $dates = date('d M Y', $comment['comment_on']);
    $arr_dates[$dates][$i++] = $comment;
}
?>
<style>
    .app-messaging-container {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: start;
        justify-content: flex-start;
        padding: 0 30px;
        margin-bottom: 30px;
        -ms-flex: 1;
        flex: 1;
    }

    a {
        color: #337ab7;
        text-decoration: none;
    }

    .pull-left {
        float: left !important;
    }

    .fa {
        display: inline-block;
        font: normal normal normal 14px/1 FontAwesome;
        font-size: inherit;
        text-rendering: auto;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .app-messaging {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: start;
        justify-content: flex-start;
        -ms-flex: 1;
        flex: 1;
        width: 100%;
        background-color: #FFF;
        border-radius: 3px;
        box-shadow: 0 1px 2px #c8d1d3;
    }

    .app-messaging .chat-group {
        height: 100% !important;
        width: 300px;
        min-width: 0;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: start;
        justify-content: flex-start;
        transition: all 0.3s ease;
    }

    .app-messaging .chat-group .heading {
        width: 100%;
        padding: 0 20px;
        height: 60px;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: start;
        justify-content: flex-start;
        color: #8d9293;
        border-right: 1px solid #dfe6e8;
        border-bottom: 1px solid #dfe6e8;
    }

    .app-messaging .chat-group ul.group {
        background-color: #FFF;
        -ms-flex: 1;
        flex: 1;
        width: 100%;
        padding: 0;
        list-style: none;
        margin-bottom: 0;
        border-right: 1px solid #dfe6e8;
        overflow: auto;
        position: relative;
    }

    .full-height {
        height: 100%;
    }

    .app-messaging .chat-group ul.group>li.message {
        padding: 0;
        border-bottom: 1px solid #dfe6e8;
    }

    .app-messaging .chat-group ul.group>li {
        padding: 20px;
    }

    .app-messaging .chat-group ul.group>li.message a {
        display: block;
        text-decoration: none;
        color: #444;
        padding: 20px;
    }

    .app-messaging .chat-group ul.group>li.message a .message {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: start;
        justify-content: flex-start;
    }

    .app-messaging .chat-group ul.group>li.message a .message .content {
        -ms-flex: 1;
        flex: 1;
    }

    .app-messaging .messaging {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: start;
        justify-content: flex-start;
        height: 100%;
        width: auto;
        min-width: auto;
        -ms-flex: 1;
        flex: 1;
        transition: all 0.3s ease;
    }

    .app-messaging .messaging>.heading {
        padding: 0 20px;
        height: 60px;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: start;
        justify-content: flex-start;
        width: 100%;
        color: #8d9293;
        border-bottom: 1px solid #dfe6e8;
    }

    .app-messaging .messaging ul.chat {
        -ms-flex: 1;
        flex: 1;
        min-width: 0;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: column;
        flex-direction: column;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: start;
        align-items: flex-start;
        -ms-flex-pack: start;
        justify-content: flex-start;
        background-color: #FFF;
        width: 100%;
        list-style: none;
        padding: 0;
        margin: 0;
        overflow: auto;
        position: relative;
    }

    .app-messaging .messaging>.heading .title {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: start;
        justify-content: flex-start;
    }

    .app-messaging .messaging>.heading .title .btn-back {
        font-size: 2em;
        color: #444;
        display: inline-block;
        text-decoration: none;
        width: 30px;
        text-align: center;
        display: -ms-flexbox;
        display: flex;
        -ms-flex-direction: row;
        flex-direction: row;
        -ms-flex-wrap: nowrap;
        flex-wrap: nowrap;
        -ms-flex-align: center;
        align-items: center;
        -ms-flex-pack: start;
        justify-content: flex-start;
    }

    .app-messaging .messaging ul.chat>li.line {
        width: 100%;
        position: relative;
        text-align: center;
        font-size: 0.9em;
        z-index: 2;
        padding-right: 20px;
        margin-top: 20px;
        margin-bottom: 20px;
        color: #8d9293;
    }

    .app-messaging .messaging ul.chat>li.line .title {
        background-color: #FFF;
        position: relative;
        z-index: 2;
        width: 140px;
        margin: 0 auto;
    }

    .app-messaging .messaging ul.chat>li.line:after {
        content: '';
        position: absolute;
        width: 50%;
        bottom: 50%;
        left: 50%;
        transform: translate(-50%, 0);
        z-index: 1;
        border-bottom: 1px solid #dfe6e8;
    }

    .app-messaging .messaging ul.chat>li.chat-header {
        padding: 10px;
        text-align: left;
        background-color: #f1f1f1;
        color: #444;
    }

    .app-messaging .messaging ul.chat>li.chat-footer {
        padding: 10px;
        text-align: left;
        background-color: #f1f1f1;
        color: #444;
    }
</style>

<section class="app-messaging-container">
    <div class="app-messaging">
        <div class="heading">
            <h3>Comentários de <?php echo $row['book_title']; ?></h3>
        </div>
        <ul class="chat">
            <?php
            if (empty($arr_dates)) {
                echo '<li class="line"><span class="title">Nenhum comentário</span></li>';
            } else {
                foreach ($arr_dates as $date => $comments) {
                    echo '<li class="line"><span class="title">' . $date . '</span></li>';
                    foreach ($comments as $comment) {
                        echo '<li><a href="#">' . $comment['comment_text'] . '</a></li>';
                    }
                }
            }
            ?>
        </ul>
    </div>
</section>
