<?php
// editar_contato.php
// Versão corrigida do formulário de edição de contato com lógica de atualização (inclui upload de foto)

include('../config/conexao.php'); // ajuste o caminho conforme sua estrutura

// Valida ID vindo por GET
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: home.php");
    exit;
}
$id = (int) $_GET['id'];

// Inicializa variáveis para exibir no form
$nome = $fone = $email = $foto = '';
$mensagem = '';
$errors = [];

// Busca os dados atuais do contato
try {
    $select = "SELECT * FROM tb_contatos WHERE id_contatos = :id";
    $stmt = $conect->prepare($select);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        $idCont = $row->id_contatos;
        $nome = $row->nome_contatos;
        $fone = $row->fone_contatos;
        $email = $row->email_contatos;
        $foto = $row->foto_contatos;
    } else {
        // id não existe
        $_SESSION['flash_error'] = "Contato não encontrado.";
        header("Location: home.php");
        exit;
    }
} catch (PDOException $e) {
    echo "<strong>ERRO DE SELECT NO PDO: </strong>" . $e->getMessage();
    exit;
}

// Processa submissão do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upContato'])) {
    // Sanitiza/valida campos
    $nomePost = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $fonePost = trim(filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
    $emailPost = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));

    if ($nomePost === '') {
        $errors[] = "O campo Nome é obrigatório.";
    }
    if ($fonePost === '') {
        $errors[] = "O campo Telefone é obrigatório.";
    }
    if ($emailPost === '' || !filter_var($emailPost, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Informe um e-mail válido.";
    }

    // Tratamento do arquivo (opcional)
    $newFileName = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['foto'];

        // Verifica se envio ocorreu sem erros
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Erro no upload do arquivo.";
        } else {
            // Valida tamanho (ex: 2MB) e tipo
            $maxSize = 2 * 1024 * 1024; // 2MB
            if ($file['size'] > $maxSize) {
                $errors[] = "Arquivo muito grande. Máximo 2MB.";
            } else {
                // Usa finfo para validar mime-type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/pjpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/gif' => 'gif'
                ];
                if (!array_key_exists($mime, $allowed)) {
                    $errors[] = "Tipo de arquivo não permitido. Use JPG, PNG ou GIF.";
                } else {
                    // Prepara diretório de upload
                    $uploadDir = __DIR__ . '/uploads/contatos/'; // ficará relative ao arquivo atual
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // Gera nome único
                    $ext = $allowed[$mime];
                    $newFileName = uniqid('foto_', true) . '.' . $ext;
                    $destination = $uploadDir . $newFileName;

                    if (!move_uploaded_file($file['tmp_name'], $destination)) {
                        $errors[] = "Falha ao mover o arquivo enviado.";
                        $newFileName = null;
                    } else {
                        // Se quiser, pode ajustar permissões
                        @chmod($destination, 0644);
                    }
                }
            }
        }
    }

    // Se não há erros, atualiza o registro
    if (empty($errors)) {
        try {
            if ($newFileName) {
                // Remove foto antiga se existir (evita remover se é valor vazio)
                if (!empty($foto)) {
                    $oldPath = __DIR__ . '/uploads/contatos/' . $foto;
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $sql = "UPDATE tb_contatos 
                        SET nome_contatos = :nome, fone_contatos = :fone, email_contatos = :email, foto_contatos = :foto
                        WHERE id_contatos = :id";
                $stmt = $conect->prepare($sql);
                $stmt->bindParam(':foto', $newFileName, PDO::PARAM_STR);
            } else {
                // Atualiza sem mexer na foto
                $sql = "UPDATE tb_contatos 
                        SET nome_contatos = :nome, fone_contatos = :fone, email_contatos = :email
                        WHERE id_contatos = :id";
                $stmt = $conect->prepare($sql);
            }

            $stmt->bindParam(':nome', $nomePost, PDO::PARAM_STR);
            $stmt->bindParam(':fone', $fonePost, PDO::PARAM_STR);
            $stmt->bindParam(':email', $emailPost, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            // Atualiza variáveis para exibir valores atualizados no form
            $nome = $nomePost;
            $fone = $fonePost;
            $email = $emailPost;
            if ($newFileName) {
                $foto = $newFileName;
            }

            // Mensagem de sucesso e redirect (ou mantenha na mesma página)
            $_SESSION['flash_success'] = "Contato atualizado com sucesso.";
            header("Location: home.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erro ao atualizar no banco: " . $e->getMessage();
            // Se houve upload e falha na query, opcionalmente remover o novo arquivo pra não deixar lixo
            if ($newFileName) {
                $tryPath = __DIR__ . '/uploads/contatos/' . $newFileName;
                if (file_exists($tryPath)) {
                    @unlink($tryPath);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Editar Contato</title>
  <!-- inclua seus CSS/JS (ex: AdminLTE, Bootstrap) -->
</head>
<body>
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <h1>Editar Contato</h1>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- Form -->
          <div class="col-md-6">
            <div class="card card-primary">
              <div class="card-header"><h3 class="card-title">editar contato</h3></div>

              <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                  <?php foreach ($errors as $err) echo "<div>- " . htmlspecialchars($err) . "</div>"; ?>
                </div>
              <?php endif; ?>

              <form role="form" action="" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" class="form-control" name="nome" id="nome" required value="<?php echo htmlspecialchars($nome); ?>">
                  </div>
                  <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" class="form-control" name="telefone" id="telefone" required value="<?php echo htmlspecialchars($fone); ?>">
                  </div>
                  <div class="form-group">
                    <label for="email">Endereço de E-mail</label>
                    <input type="email" class="form-control" name="email" id="email" required value="<?php echo htmlspecialchars($email); ?>">
                  </div>

                  <div class="form-group">
                    <label for="foto">Foto do contato (opcional)</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="foto" id="foto" accept="image/*">
                        <label class="custom-file-label" for="foto">Arquivo de imagem</label>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card-footer">
                  <button type="submit" name="upContato" class="btn btn-primary">Finalizar edição do contato</button>
                </div>
              </form>
            </div>
          </div>

          <!-- Exibição dos dados -->
          <div class="col-md-6">
            <div class="card">
              <div class="card-header"><h3 class="card-title">Dados do Contato</h3></div>
              <div class="card-body p-3" style="text-align: center;">
                <?php if (!empty($foto) && file_exists(__DIR__ . '/uploads/contatos/' . $foto)): ?>
                  <img src="<?php echo 'uploads/contatos/' . rawurlencode($foto); ?>" alt="Foto do contato" style="max-width: 200px; border-radius: 6px;">
                <?php else: ?>
                  <div style="width:200px;height:200px;display:flex;align-items:center;justify-content:center;background:#f0f0f0;margin:0 auto;border-radius:6px;">
                    Sem foto
                  </div>
                <?php endif; ?>

                <h2 style="margin-top:15px;"><?php echo htmlspecialchars($nome); ?></h2>
                <strong><?php echo htmlspecialchars($fone); ?></strong>
                <p><?php echo htmlspecialchars($email); ?></p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  </div>

  <!-- Inclua seus scripts JS, por exemplo para mostrar nome do arquivo no custom-file-label -->
  <script>
    // script simples para alterar o label do input file (Bootstrap custom-file)
    document.querySelectorAll('.custom-file-input').forEach(function(input){
      input.addEventListener('change', function(){
        var fileName = this.files && this.files.length ? this.files[0].name : 'Arquivo de imagem';
        var label = this.nextElementSibling;
        if (label) label.textContent = fileName;
      });
    });
  </script>
</body>
</html>