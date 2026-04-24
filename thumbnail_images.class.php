<?php
/*
  +----------------------------------------------------------------------+
  | ThumbnaiI Image v.: 0.1 (05.12.2006)                                 |
  +----------------------------------------------------------------------+
  | Gerar miniaturas de imagens                                          |
  +----------------------------------------------------------------------+  
  | Autor: Stigmat <multzone@inbox.ru>                                   |
  +----------------------------------------------------------------------+
*/

class thumbnail_images {

// obter
var $CaminhoImgOriginal;
var $CaminhoImgNova;
var $NovaLargura;
var $NovaAltura;

// temporário
var $mime;

function imagejpeg_novo($NovaImg, $caminho_img) {
    if ($this->mime == 'image/jpeg' or $this->mime == 'image/pjpeg') 
        imagejpeg($NovaImg, $caminho_img);
    elseif ($this->mime == 'image/gif') 
        imagegif($NovaImg, $caminho_img);
    elseif ($this->mime == 'image/png') 
        imagepng($NovaImg, $caminho_img);
    else 
        return(false);
    return(true);
}

function imagecreatefromjpeg_novo($caminho_img) {
    if ($this->mime == 'image/jpeg' or $this->mime == 'image/pjpeg') 
        $ImgOriginal = imagecreatefromjpeg($caminho_img);
    elseif ($this->mime == 'image/gif') 
        $ImgOriginal = imagecreatefromgif($caminho_img);
    elseif ($this->mime == 'image/png') 
        $ImgOriginal = imagecreatefrompng($caminho_img);
    else 
        return(false);
    return($ImgOriginal);
}

function criar_miniatura_imagens() {
    $CaminhoImgOriginal = $this->CaminhoImgOriginal;
    $CaminhoImgNova = $this->CaminhoImgNova;
    $NovaLargura = $this->NovaLargura;
    $NovaAltura = $this->NovaAltura;

    $TamanhoOriginal = @getimagesize($CaminhoImgOriginal);
    $this->mime = $TamanhoOriginal['mime'];
    $LarguraOriginal = $TamanhoOriginal[0];
    $AlturaOriginal = $TamanhoOriginal[1];

    if ($NovaAltura == '' and $NovaLargura != '') {
        $NovaAltura = ceil(($AlturaOriginal * $NovaLargura) / $LarguraOriginal);
    } elseif ($NovaLargura == '' and $NovaAltura != '') {
        $NovaLargura = ceil(($LarguraOriginal * $NovaAltura) / $AlturaOriginal);
    } elseif ($NovaAltura == '' and $NovaLargura == '') {
        return(false);
    }

    $AlturaOriginalCastrada = ceil(($LarguraOriginal * $NovaAltura) / $NovaLargura);
    $CorteInferior = ($AlturaOriginal - $AlturaOriginalCastrada) / 2;

    $LarguraOriginalCastrada = ceil(($AlturaOriginal * $NovaLargura) / $NovaAltura);
    $CorteDireito = ($LarguraOriginal - $LarguraOriginalCastrada) / 2;

    if ($CorteInferior > 0) {
        $LarguraOriginalCastrada = $LarguraOriginal;
        $CorteDireito = 0;
    } elseif ($CorteDireito > 0) {
        $AlturaOriginalCastrada = $AlturaOriginal;
        $CorteInferior = 0;
    } else {
        $LarguraOriginalCastrada = $LarguraOriginal;
        $AlturaOriginalCastrada = $AlturaOriginal;
        $CorteDireito = 0;
        $CorteInferior = 0;
    }

    $ImgOriginal = $this->imagecreatefromjpeg_novo($CaminhoImgOriginal);
    if ($ImgOriginal) {
        $NovaImgCastrada = imagecreatetruecolor($LarguraOriginalCastrada, $AlturaOriginalCastrada);
        if ($NovaImgCastrada) {
            imagecopyresampled($NovaImgCastrada, $ImgOriginal, 0, 0, $CorteDireito, $CorteInferior, $LarguraOriginalCastrada, $AlturaOriginalCastrada, $LarguraOriginalCastrada, $AlturaOriginalCastrada);
            $NovaImg = imagecreatetruecolor($NovaLargura, $NovaAltura);
            if ($NovaImg) {
                imagecopyresampled($NovaImg, $NovaImgCastrada, 0, 0, 0, 0, $NovaLargura, $NovaAltura, $LarguraOriginalCastrada, $AlturaOriginalCastrada);
                imagedestroy($NovaImgCastrada);
                imagedestroy($ImgOriginal);
                if (!$this->imagejpeg_novo($NovaImg, $CaminhoImgNova)) 
                    return(false);
                imagedestroy($NovaImg);
            }
        }
    } else {
        return(false);
    }

    return(true);
}
}
?>
