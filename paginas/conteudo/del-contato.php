<?php
include('../../config/conexao.php');

if (isset($_GET['idDel'])) {
    $id = filter_input(INPUT_GET, 'idDel', FILTER_VALIDATE_INT);

    if ($id) {
        // Primeiro, recupere o nome da imagem do registro
        $select = "SELECT foto_contatos FROM tb_contatos WHERE id_contatos=:id";
        try {
            $stmtSelect = $conect->prepare($select);
            $stmtSelect->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtSelect->execute();
            
            $show = $stmtSelect->fetch(PDO::FETCH_OBJ);
            if ($show) {
                $foto = $show->foto_contatos;
                
                // Verifica se a imagem não é o avatar padrão
                if ($foto != 'avatar-padrao.png') {
                    $filePath = "../../img/cont/" . $foto;
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                // Agora, delete o registro do banco de dados
                $delete = "DELETE FROM tb_contatos WHERE id_contatos=:id";
                try {
                    $stmtDelete = $conect->prepare($delete);
                    $stmtDelete->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmtDelete->execute();

                    header("Location: ../home.php");
                    exit;

                } catch (PDOException $e) {
                    echo "<strong>ERRO DE DELETE: </strong>" . $e->getMessage();
                }
            } else {
                header("Location: ../home.php");
                exit;
            }
        } catch (PDOException $e) {
            echo "<strong>ERRO DE SELECT: </strong>" . $e->getMessage();
        }
    } else {
        header("Location: ../home.php");
        exit;
    }
}
?>
