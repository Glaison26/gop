<?php
///////////////////////////////////////////////////////////
// pagina de detalhe da solicitação de recurso fisico
//////////////////////////////////////////////////////////

session_start(); // controle de acesso ao formulário
if (!isset($_SESSION['newsession'])) {
    die('Acesso não autorizado!!!');
}
include("../conexao.php");
include("../links2.php");
date_default_timezone_set('America/Sao_Paulo');
// pego id da solicitação selecionado na página anterior
if (isset($_GET['id'])) {
    $i_id = $_GET['id'];
    $_SESSION['id_solicitacao'] = $i_id;
} else {
    $i_id = $_SESSION['id_solicitacao'];
}
$i_id_usuario = $_SESSION["id_usuario"];
$c_sql_acesso = "select usuarios.tipo, perfil_usuarios.servicos_solicitacoes, perfil_usuarios.gera_os FROM usuarios
JOIN perfil_usuarios ON usuarios.id_perfil=perfil_usuarios.id
WHERE usuarios.id='$i_id_usuario'";

$result_acesso = $conection->query($c_sql_acesso);
$registro_acesso = $result_acesso->fetch_assoc();
if ($registro_acesso['tipo'] == 'Operador' && $registro_acesso['servicos_solicitacoes'] == 'N') {

    header('location: /gop/acesso.php');
}

// verifico classificação da solicitação
$c_sql = "select solicitacao.classificacao from solicitacao where solicitacao.id='$i_id'";
$result = $conection->query($c_sql);
$registro = $result->fetch_assoc();
// sql para pegar dados da solicitação selecionada

$c_sql = "SELECT solicitacao.id, solicitacao.conclusao, solicitacao.data_abertura, solicitacao.prazo_data, solicitacao.prazo_hora, solicitacao.hora_abertura, solicitacao.id_solicitante,
solicitacao.id_recursos, solicitacao.tipo, solicitacao.id_ocorrencia, solicitacao.`status`, solicitacao.descricao, solicitacao.classificacao,
usuarios.nome AS solicitante, setores.descricao AS setor, solicitacao.responsavel,";
if ($registro['classificacao'] == 'R') {
    $c_sql = $c_sql . "recursos.descricao AS recurso,";
}
if ($registro['classificacao'] == 'E') {
    $c_sql = $c_sql . "espacos.descricao AS espaco,";
}
$c_sql = $c_sql . "case 
WHEN solicitacao.tipo='P' THEN 'Programada'
ELSE 'Urgência'
END AS solicitacao_tipo,
case
when solicitacao.status='A' then 'Aberta'
when solicitacao.status='E' then 'Em Andamento'
when solicitacao.status='C' then 'Concluída'
END AS solicitacao_status

FROM solicitacao
JOIN usuarios ON solicitacao.id_solicitante=usuarios.id";
if ($registro['classificacao'] == 'R') {
    $c_sql = $c_sql . " JOIN recursos ON solicitacao.id_recursos=recursos.id";
}
if ($registro['classificacao'] == 'E') {
    $c_sql = $c_sql . " JOIN espacos ON solicitacao.id_espaco=espacos.id";
}
$c_sql = $c_sql . " JOIN setores ON solicitacao.id_setor=setores.id
where solicitacao.id='$i_id'";

//echo $c_sql;

$result = $conection->query($c_sql);
$registro = $result->fetch_assoc();
// variaveis do formulário
$c_descricao = $registro['descricao'];
$c_conclusao = $registro['conclusao'];
$c_responsavel = $registro['responsavel'];
if (empty($c_conclusao)) {
    $c_conclusao = "Solicitação ainda não foi concluída, favor aguardar ou entrar em contato com o setor responsável";
}

$c_setor = $registro['setor'];
$d_data = date("d-m-Y", strtotime(str_replace('/', '-', $registro['data_abertura'])));
$c_hora = $registro['hora_abertura'];
if (!empty($registro['prazo_data']))
    $d_prazo_data = date("d-m-Y", strtotime(str_replace('/', '-', $registro['prazo_data'])));
else
    $d_prazo_data = '';
if (!empty($registro['prazo_hora']))
    $c_prazo_hora = $registro['prazo_hora'];
else
    $c_prazo_hora = '';

$c_Solicitante = $registro['solicitante'];
$c_status = $registro['solicitacao_status'];
$c_tipo = $registro['solicitacao_tipo'];
$i_id_ocorrencia = $registro['id_ocorrencia'];

$c_sql = "select id,descricao from ocorrencias where ocorrencias.id='$i_id_ocorrencia'";

$result_ocorrencia = $conection->query($c_sql);
$registro_ocorrencia = $result_ocorrencia->fetch_assoc();
$c_ocorrencia = $registro_ocorrencia['descricao'];
// capturo o numero de mensagens na solicitacao para mostrar na aba de mensagens
$c_sql = "SELECT COUNT(*) AS total_mensagens FROM mensagens WHERE id_solicitacao='$i_id'";
$result_mensagens = $conection->query($c_sql);
$registro_mensagens = $result_mensagens->fetch_assoc();
$total_mensagens = $registro_mensagens['total_mensagens'];
// capturo o numero de anexos na solicitacao para mostrar na aba de anexos
$c_sql = "SELECT COUNT(*) AS total_anexos FROM anexos WHERE id_solicitacao='$i_id'";
$result_anexos = $conection->query($c_sql);
$registro_anexos = $result_anexos->fetch_assoc();
$total_anexos = $registro_anexos['total_anexos'];
?>

<!-- frontend html da página -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhe da Solicitação de Serviços</title>
    <link rel="stylesheet" href="/gop/css/basico.css">

</head>

<body>
    <!-- Função javascript e ajax para inclusão dos dados -->
    <script type="text/javascript">
        $(document).on('submit', '#frm_add', function(e) {
            e.preventDefault();
            var c_descricao = $('#add_texto').val();

            if (c_descricao != '') {

                $.ajax({
                    url: "mensagem_nova.php",
                    type: "post",
                    data: {
                        c_descricao: c_descricao

                    },
                    success: function(data) {
                        var json = JSON.parse(data);
                        var status = json.status;

                        location.reload();

                        if (status == 'true') {

                            $('#novoModal').modal('hide');
                            location.reload();
                        } else {
                            alert('falha ao incluir dados');
                        }
                    }
                });
            } else {
                alert('Preencha todos os campos obrigatórios');
            }
        });
    </script>


    <div class="panel panel-primary class">
        <div class="panel-heading text-center">
            <h4>GOP - Gestão Operacional</h4>
            <h5>Detalhe da Solicitação de Serviços<h5>
        </div>
    </div>
    <div class="container-fluid">

        <div class="container content-box">


            <hr>
            <div class='alert alert-info' role='alert'>

                <h5><strong>Detalhe da Solicitação de Serviço No. <?php echo $registro['id'] ?> </strong></h5>
            </div>
            <?php
            $c_id_ordem = $registro["id"];

            if ($_SESSION['tipo'] <> 'Solicitante' && $registro['status'] == 'A') {
                if (($registro_acesso['gera_os'] == 'S' && $_SESSION['tipo'] == 'Operador') || ($_SESSION['tipo'] == 'Administrador'))
                    echo '<a class="btn btn btn-sm" href="\gop\solicitacao\solicitacao_gera_os.php?id=' . $c_id_ordem . '"><img src="\gop\images\ordem.png" alt="" width="25" height="25"> Gerar Ordem de Serviço</a>';
            }
            ?>
            <br><br>
            <!-- abas de solicitações por recursos físicos -->
            <ul class="nav nav-tabs" role="tablist">

                <li role="presentation" class="active"><a href="#detalhe" aria-controls="detalhe" role="tab" data-toggle="tab">Detalhe da Solicitação</a></li>
                <li role="presentation"><a href="#descritivo" aria-controls="descritivo" role="tab" data-toggle="tab">Descrição do Serviço</a></li>
                <li role="presentation"><a href="#conclusao" aria-controls="conclusao" role="tab" data-toggle="tab">Conclusão <?php if (empty($registro['conclusao'])) { echo '<span style="background-color: #dc3545; color: white; padding: 5px 10px; border-radius: 10px;">Pendente</span>'; } else { echo '<span style="background-color: #28a745; color: white; padding: 5px 10px; border-radius: 10px;">Concluído</span>'; } ?></a></li>
                <li role="presentation"><a href="#mensagens" aria-controls="mensagens" role="tab" data-toggle="tab">Troca de Mensagens <span style="background-color: #00b7ff;; color: white; padding: 5px 10px; border-radius: 10px;"> <?php echo '  ' . $total_mensagens  ?></span></a></li>
                <li role="presentation"><a href="#anexos" aria-controls="anexos" role="tab" data-toggle="tab">Anexos <span style="background-color: #00b7ff;; color: white; padding: 5px 10px; border-radius: 10px;"> <?php echo '  ' . $total_anexos ?></span></a></li>
            </ul>

            <div class="tab-content">
                <!-- aba da descricao fisico-->
                <div role="tabpanel" class="tab-pane" id="descritivo">
                    <div style="padding-top:15px;padding-left:20px;">

                        <div class="form-group">
                            <div class="col-sm-12">
                                <textarea readonly class="form-control" id="descricao" name="descricao" rows="10"><?php echo $c_descricao; ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- aba de conclusão -->
                <div role="tabpanel" class="tab-pane" id="conclusao">
                    <div style="padding-top:15px;padding-left:20px;">
                        <div class="form-group">
                            <div class="col-sm-12">
                                <textarea readonly class="form-control" id="conclusao" name="conclusao" rows="10"><?php echo $c_conclusao; ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- aba de Detalhe -->
                <div role="tabpanel" class="tab-pane active" id="detalhe">
                    <div style="padding-top:15px;padding-left:20px;">
                        <?php
                        if ($registro['classificacao'] == 'R') {
                            $c_recurso = $registro['recurso'];
                            echo " 
                              <div class='row mb-3'>
                                 <label class='col-md-2 form-label'>Recurso Físico</label>
                                 <div class='col-sm-8'>
                                      <input  type='text' readonly class='form-control' name='recurso' id='recurso' value=' $c_recurso'>
                                </div>
                              </div>";
                        }
                        ?>
                        <?php
                        if ($registro['classificacao'] == 'E') {
                            $c_espaco = $registro['espaco'];
                            echo " 
                              <div class='row mb-3'>
                                 <label class='col-md-2 form-label'>Espaço Físico</label>
                                 <div class='col-sm-8'>
                                      <input  type='text' readonly class='form-control' name='espaco' id='espaco' value=' $c_espaco'>
                                </div>
                                </div>";
                        }
                        ?>
                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Ocorrência</label>
                            <div class="col-sm-6">
                                <input type="text" readonly class="form-control" name="ocorrencia" id="ocorrencia" value='<?php echo $c_ocorrencia; ?>'>
                            </div>
                        </div>
                        <!-- linha com responsável pela abertura da solicitação de serviço -->
                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Responsável</label>
                            <div class="col-sm-6">
                                <input type="text"  readonly class="form-control" name="responsavel" id="responsavel" value='<?php echo $c_responsavel; ?>'>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Hora</label>
                            <div class="col-sm-2">
                                <input type="text" readonly class="form-control" name="hora" id="hora" value='<?php echo $c_hora; ?>'>
                            </div>
                            <label class="col-md-2 form-label">Data Abertura</label>
                            <div class="col-sm-2">
                                <input type="text" readonly class="form-control" name="data" id="data" value='<?php echo $d_data; ?>'>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Prazo Data</label>
                            <div class="col-sm-2">
                                <input type="text" readonly class="form-control" name="prazo_data" id="data" value='<?php echo $d_prazo_data; ?>'>
                            </div>
                            <label class="col-md-2 form-label">Prazo Hora</label>
                            <div class="col-sm-2">
                                <input type="text" readonly class="form-control" name="prazo_hora" id="hora" value='<?php echo $c_prazo_hora; ?>'>
                            </div>

                        </div>

                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Setor</label>
                            <div class="col-sm-3">
                                <input type="text" readonly class="form-control" name="setor" id="setor" value='<?php echo $c_setor; ?>'>
                            </div>
                            <label class="col-md-1 form-label">Solicitante</label>
                            <div class="col-sm-2">
                                <input type="text" readonly class="form-control" name="Solicitante" id="Solicitante" value='<?php echo $c_Solicitante; ?>'>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-md-2 form-label">Tipo</label>
                            <div class="col-sm-3">
                                <input type="text" readonly class="form-control" name="tipo" id="tipo" value='<?php echo $c_tipo; ?>'>
                            </div>
                            <label class="col-md-1 form-label">Status</label>
                            <div class="col-sm-3">
                                <input type="text" readonly class="form-control" name="status" id="status" value='<?php echo $c_status; ?>'>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Aba de troca de mensagens -->
                <div role="tabpanel" class="tab-pane" id="mensagens">
                    <div style="padding-top:15px;padding-left:20px;">
                        <!-- tabela com as mensagens trocadas entre usuário final e operador do sistema -->

                        <a class="btn btn-success btn-sm" href="/gop/solicitacao/solicitacao_mensagem.php"><span class="glyphicon glyphicon-envelope"></span> Nova Mensagem</a>
                        <hr>
                        <table class="table table   tab_mensagens">
                            <thead class="thead">
                                <tr>

                                    <th scope="col">Data</th>
                                    <th scope="col">Hora</th>
                                    <th scope="col">Enviado por</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">Mensagem</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // faço a Leitura da tabela com sql
                                $c_sql = "SELECT mensagens.id, mensagens.id_solicitacao, mensagens.id_usuario, usuarios.nome,
                        mensagens.tipo, mensagens.`data`, mensagens.hora, mensagens.`status`, mensagem,
                        case
                            when mensagens.tipo ='0' then 'Operador'
                            when mensagens.tipo ='1' then 'Solicitante'
                        END AS tipo_usuario,
                        case
                            when mensagens.status ='N' then 'Não Lido'
                            when mensagens.status ='S' then 'Lido'
                        END AS status_msg
                        FROM mensagens
                        JOIN usuarios ON mensagens.id_usuario=usuarios.id
                        WHERE mensagens.id_solicitacao='$i_id ' ORDER BY mensagens.`data`,mensagens.hora desc";
                                $result = $conection->query($c_sql);
                                // verifico se a query foi correto
                                if (!$result) {
                                    die("Erro ao Executar Sql!!" . $conection->connect_error);
                                }

                                // insiro os registro do banco de dados na tabela 
                                while ($c_linha = $result->fetch_assoc()) {
                                    $c_data = date("d-m-Y", strtotime(str_replace('/', '-', $c_linha['data'])));
                                    echo "
                    <tr>
                    
                    <td>$c_data</td>
                    <td>$c_linha[hora]</td>
                    <td>$c_linha[nome]</td>
                    <td>$c_linha[tipo_usuario]</td>
                    
                    <td>$c_linha[mensagem]</td>
                    
                   

                    </tr>
                    ";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Aba de Anexos -->
                <div role="tabpanel" class="tab-pane" id="anexos">
                    <div style="padding-top:15px;padding-left:20px;">
                        <!-- botão para chamar a pagina de upload de arquivos com o id da solicitação -->
                        <a class="btn btn-success btn-sm" href="/gop/solicitacao/solicitacao_anexo.php?solicitacao_id=<?php echo $i_id; ?>"><span class="glyphicon glyphicon-paperclip"></span> Gerenciar Anexos</a>
                        <hr>
                        <table class="table table   tab_anexos">
                            <thead class="thead">
                                <tr>

                                    <th scope="col">Data</th>
                                    <th scope="col">Hora</th>
                                    <th scope="col">Enviado por</th>

                                    <th scope="col">Arquivo</th>
                                    <!-- botão para download do arquivo -->


                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // faço a Leitura da tabela com sql
                                $c_sql = "SELECT anexos.id, anexos.id_solicitacao, anexos.id_usuario, usuarios.nome,
                         anexos.`data`, anexos.hora, anexos.arquivo
                        FROM anexos
                        JOIN usuarios ON anexos.id_usuario=usuarios.id
                        WHERE anexos.id_solicitacao='$i_id ' ORDER BY anexos.`data`,anexos.hora desc";
                                $result = $conection->query($c_sql);
                                // verifico se a query foi correto
                                if (!$result) {
                                    die("Erro ao Executar Sql!!" . $conection->connect_error);
                                }

                                // insiro os registro do banco de dados na tabela 
                                while ($c_linha = $result->fetch_assoc()) {
                                    $c_data = date("d-m-Y", strtotime(str_replace('/', '-', $c_linha['data'])));
                                    $c_arquivo = $c_linha['arquivo'];
                                    // tiro a pasta anexos/upload do nome do arquivo para mostrar somente o nome do arquivo na tabela

                                    echo "
                    <tr>
                    
                    <td>$c_data</td>
                    <td>$c_linha[hora]</td>
                    <td>$c_linha[nome]</td>
 
                    <td>$c_arquivo</td>
 
                    </tr>
                    ";
                                }
                                ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <hr>
            <a class="btn btn btn-sm" href="\gop\solicitacao\solicitacao_lista.php"><img src="\gop\images\saida.png" alt="" width="25" height="25"> Voltar</a>
        </div>
    </div>
</body>

</html>