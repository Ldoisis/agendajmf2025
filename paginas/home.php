<?php
// arquivo de conexao com banco de dados 
include_once '../includes/header.php';

// Sanitização de entrada
$acao = isset($_GET['acao']) ? htmlspecialchars($_GET['acao']) : 'bemvindo';

// Definir caminhos em variáveis
$paginas = [
    'bemvindo'  => '../paginas/conteudo/cadastro_contato.php',
    'editar'    => '../paginas/conteudo/update_contato.php',
    'perfil'    => '../paginas/conteudo/perfil.php',
    'relatorio' => '../paginas/conteudo/relatorio.php'
];

// Verificar se a ação existe no array, caso contrário, usar a página padrão
$pagina_incluir = isset($paginas[$acao]) ? $paginas[$acao] : $paginas['bemvindo'];

// Incluir a página correspondente
include_once($pagina_incluir);
?>

<!-- Tabela deve ficar antes do footer -->
<table id="example1" class="table table-bordered table-hover">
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
    $select = "SELECT * FROM tb_contatos ORDER BY id_contatos DESC";
    try {
        $result = $conect->prepare($select);
        $cont = 1;
        $result->execute();

        $contar = $result->rowCount();
        if ($contar > 0) {
            while ($show = $result->FETCH(PDO::FETCH_OBJ)) {
                ?>
                <tr>
                    <td><?php echo $cont++; ?></td>
                    <td>
                        <?php
                        // Verifica se a variável $foto_user é igual a 'avatar-padrao.png'
                        if ($show->foto_contatos == 'avatar-padrao.png') {
                            // Exibe a imagem do avatar padrão
                            echo '<img src="../img/avatar_p/' . $show->foto_contatos . '" alt="' . $show->foto_contatos . '" title="' . $show->foto_contatos . '" style="width: 50px; border-radius: 100%;">';
                        } else {
                            // Exibe a imagem do usuário
                            echo '<img src="../img/cont/' . $show->foto_contatos . '" alt="' . $show->foto_contatos . '" title="' . $show->foto_contatos . '" style="width: 50px; border-radius: 100%;">';
                        }
                        ?>  
                    </td>
                    <td><?php echo $show->nome_contatos; ?></td>
                    <td><?php echo $show->fone_contatos; ?></td>
                    <td><?php echo $show->email_contatos; ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="home.php?acao=editar&id=<?php echo $show->id_contatos; ?>" class="btn btn-success" title="Editar Contato"><i class="fas fa-user-edit"></i></a>
                            <a href="conteudo/del-contato.php?idDel=<?php echo $show->id_contatos; ?>" onclick="return confirm('Deseja remover o contato')" class="btn btn-danger" title="Remover Contato"><i class="fas fa-user-times"></i></a>
                        </div>
                    </td>
                </tr>
                <?php
            }
        }
    } catch (PDOException $e) {
        echo '<strong>ERRO DE PDO= </strong>' . $e->getMessage();
    }
    ?>
  </tbody>
  <tfoot>
    <tr>
      <th>#</th>
      <th>Foto</th>
      <th>Nome</th>
      <th>Telefone</th>
      <th>E-mail</th>
      <th>Ações</th>
    </tr>
  </tfoot>
</table>

<?php
//arquivo de rodape 
include_once '../includes/footer.php';
?>

}
?>
