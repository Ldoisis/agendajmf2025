<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Cadastro de Contatos</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- left column: formulário de cadastro -->
        <div class="col-md-4">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Cadastrar contato</h3>
            </div>
            <!-- /.card-header -->

            <form role="form" action="" method="post" enctype="multipart/form-data">
              <div class="card-body">
                <div class="form-group">
                  <label for="nome">Nome</label>
                  <input type="text" class="form-control" name="nome" id="nome" required placeholder="Digite o nome de contato">
                </div>
                <div class="form-group">
                  <label for="telefone">Telefone</label>
                  <input type="text" class="form-control" name="telefone" id="telefone" required placeholder="(00) 00000-0000">
                </div>
                <div class="form-group">
                  <label for="email">Endereço de E-mail</label>
                  <input type="email" class="form-control" name="email" id="email" required placeholder="Digite um e-mail">
                </div>
                <div class="form-group">
                  <label for="foto">Foto do contato</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" class="custom-file-input" name="foto" id="foto">
                      <label class="custom-file-label" for="foto">Arquivo de imagem</label>
                    </div>
                  </div>
                </div>
                <input type="hidden" name="id_user" id="id_user" value="<?php echo $id_user ?>">

                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                  <label class="form-check-label" for="exampleCheck1">Autorizo o cadastro do meu contato</label>
                </div>
              </div>
              <!-- /.card-body -->

              <div class="card-footer">
                <button type="submit" name="botao" class="btn btn-primary">Cadastrar Contato</button>
              </div>
            </form>

            <?php
            // Inclui a conexão com o banco
            include('../config/conexao.php');

            // Processa o envio do formulário
            if (isset($_POST['botao'])) {
                $nome = $_POST['nome'];
                $telefone = $_POST['telefone'];
                $email = $_POST['email'];
                $id_usuario = $_POST['id_user'];

                // Upload de imagem
                $foto = 'avatar_padrao.png';
                if (!empty($_FILES['foto']['name'])) {
                    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
                    $permitidos = ["png","jpg","jpeg","gif"];
                    if (in_array($ext, $permitidos)) {
                        $novoNome = uniqid() . "." . $ext;
                        $pasta = "../img/cont/";
                        if (move_uploaded_file($_FILES['foto']['tmp_name'], $pasta.$novoNome)) {
                            $foto = $novoNome;
                        }
                    }
                }

                // Inserindo no banco
                $sql = "INSERT INTO tb_contatos (nome_contatos, fone_contatos, email_contatos, foto_contatos, id_user) 
                        VALUES (:nome, :telefone, :email, :foto, :id_user)";
                $stmt = $conect->prepare($sql);
                $stmt->bindParam(':nome', $nome);
                $stmt->bindParam(':telefone', $telefone);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':foto', $foto);
                $stmt->bindParam(':id_user', $id_usuario);

                if ($stmt->execute()) {
                    echo '<div class="container">
                            <div class="alert alert-success alert-dismissible">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <h5><i class="icon fas fa-check"></i> OK!</h5>
                              Dados inseridos com sucesso !!!
                            </div>
                          </div>';
                } else {
                    echo '<div class="container">
                            <div class="alert alert-danger alert-dismissible">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <h5><i class="icon fas fa-times"></i> Erro!</h5>
                              Dados não inseridos !!!
                            </div>
                          </div>';
                }
            }
            ?>
          </div>
        </div>

        <!-- right column: tabela de contatos -->
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Contatos Recentes</h3>
            </div>
            <div class="card-body p-0">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  try {
                      $stmt = $conect->prepare("SELECT * FROM tb_contatos WHERE id_user = :id_user ORDER BY id_contatos DESC LIMIT 6");
                      $stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
                      $stmt->execute();

                      $cont = 1;
                      if ($stmt->rowCount() > 0) {
                          while ($c = $stmt->fetch(PDO::FETCH_OBJ)) {
                              echo "<tr>
                                      <td>".$cont++."</td>
                                      <td><img src='../img/cont/".$c->foto_contatos."' width='50' height='50'></td>
                                      <td>".$c->nome_contatos."</td>
                                      <td>".$c->fone_contatos."</td>
                                      <td>".$c->email_contatos."</td>
                                      <td>
                                        <div class='btn-group'>
                                          <a href='home.php?acao=editar&id=".$c->id_contatos."' class='btn btn-success'><i class='fas fa-user-edit'></i></a>
                                          <a href='conteudo/del-contato.php?idDel=".$c->id_contatos."' onclick=\"return confirm('Deseja remover o contato?')\" class='btn btn-danger'><i class='fas fa-user-times'></i></a>
                                        </div>
                                      </td>
                                    </tr>";
                                    
                          }
                      } else {
                          echo "<tr><td colspan='6'>Nenhum contato cadastrado</td></tr>";
                      }
                  } catch (PDOException $e) {
                      echo "<tr><td colspan='6'>Erro: ".$e->getMessage()."</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- /.col (right) -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
