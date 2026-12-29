<?php // controle de acesso ao formulário
session_start();
if (!isset($_SESSION['newsession'])) {
    die('Acesso não autorizado!!!');
}
include("../conexao.php");
include("../links2.php");
$c_solicitacao = $_SESSION['ocorrencia'];
$c_ocorrencia = $_SESSION['valor_ocorrencia'];
$i_id_tipo_ocorrencia = $_SESSION['i_id_tipo_ocorrencia'];
$_SESSION['finaliza'] = false;


if ($_SESSION['tiposolicitacao'] == 'R') { // recurso fisico
    // pego id do recurso selecionado na página anterior
    if (isset($_GET['id'])) {
        $i_id_recurso = $_GET['id'];
        $_SESSION['id_recurso'] = $i_id_recurso;
    } else {
        $i_id_recurso = $_SESSION['id_recurso'];
    }
    //$i_id_recurso = $_GET["id"];
    // sql para pegar nome
    $c_sql = "SELECT recursos.id, recursos.descricao FROM recursos where recursos.id='$i_id_recurso'";
    $result = $conection->query($c_sql);
    $registro = $result->fetch_assoc();
    $c_recurso = $registro['descricao'];
}
if ($_SESSION['tiposolicitacao'] == 'E') {  // espaço físico
    // pego id do recurso selecionado na página anterior
    if (isset($_GET['id'])) {
        $i_id_espaco = $_GET['id'];
        $_SESSION['id_espaco'] = $i_id_espaco;
    } else {
        $i_id_espaco = $_SESSION['id_espaco'];
    }
    // sql para pegar nome
    $c_sql = "SELECT espacos.id, espacos.descricao FROM espacos where espacos.id='$i_id_espaco'";
    $result = $conection->query($c_sql);
    $registro = $result->fetch_assoc();
    $c_espaco = $registro['descricao'];
}

//$c_solicitacao = "";

if (($_SERVER['REQUEST_METHOD'] == 'POST')) {

    // procuro solicitante
    $c_solicitante = $_SESSION['c_usuario'];
    $c_sql_solicitante = "Select id,email, email_cc from usuarios where login='$c_solicitante'";
    $result_solicitante = $conection->query($c_sql_solicitante);
    $registro_solicitante = $result_solicitante->fetch_assoc();
    $i_solicitante = $registro_solicitante['id'];
    $c_email = $registro_solicitante['email'];
    $c_email_copia = $registro_solicitante['email_cc'];
    $c_responsavel = $_POST['responsavel'];

    // tipo da solicitação
    if ($_POST['tipo'] == "Programada") {
        $c_tipo = "P";
    } else {
        $c_tipo = 'U';
    }
    // data de abertura
    date_default_timezone_set('America/Sao_Paulo');
    $d_data_abertura =   date("Y-m-d");
    $c_agora = date('H:i');
    $c_descricao = addcslashes($_POST['solicitacao'], "'");

    $msg_erro = "";
    do {

        if (($_POST['ocorrencia'] == '') || ($_POST['setor'] == '') || ($_POST['tipo'] == '') || ($_POST['solicitacao'] == '') || ($_POST['responsavel'] == '')) {
            $msg_erro = 'Todos os campos devem selecionados e preenchidos!!';
            break;
        }
        // procuro setor selecionado
        $c_setor = $_POST['setor'];
        $c_sql_setor = "Select id from setores where descricao='$c_setor'";
        $result_setor = $conection->query($c_sql_setor);
        $registro_setor = $result_setor->fetch_assoc();
        $i_setor = $registro_setor['id'];
        // select da tabela de ocorrencia
        $c_ocorrencia = $_POST['ocorrencia'];
        $c_sql_ocorrencia = "SELECT ocorrencias.id, ocorrencias.descricao FROM ocorrencias where descricao='$c_ocorrencia'";
        $result_ocorrencia = $conection->query($c_sql_ocorrencia);
        $c_linha = $result_ocorrencia->fetch_assoc();
        $i_ocorrencia = $c_linha['id'];
        //$d_data_abertura = $d_data_abertura->format('Y-m-d');
        // gravar informações 
        if ($_SESSION['tiposolicitacao'] == 'V') { // avulso
            $c_sql = "Insert into solicitacao (id_setor, id_solicitante, data_abertura, hora_abertura, 
                status, classificacao,tipo,descricao,id_ocorrencia, responsavel) value ('$i_setor', '$i_solicitante',  '$d_data_abertura', 
                '$c_agora', 'A', 'V', '$c_tipo', '$c_descricao', $i_ocorrencia, '$c_responsavel')";
        }
        if ($_SESSION['tiposolicitacao'] == 'R') { // recurso fisico
            $c_sql = "Insert into solicitacao (id_setor, id_solicitante, data_abertura, hora_abertura, 
            status, classificacao,tipo,descricao,  id_ocorrencia, id_recursos, responsavel) value ('$i_setor', '$i_solicitante', '$d_data_abertura', 
            '$c_agora', 'A', 'R', '$c_tipo', '$c_descricao', '$i_ocorrencia', '$i_id_recurso', '$c_responsavel')";
        }
        if ($_SESSION['tiposolicitacao'] == 'E') { // espaço fisico
            $c_sql = "Insert into solicitacao (id_setor, id_solicitante,id_espaco, data_abertura, hora_abertura, 
            status, classificacao,tipo,descricao, id_ocorrencia,responsavel) value ('$i_setor', '$i_solicitante', '$i_id_espaco', '$d_data_abertura', 
            '$c_agora', 'A', 'E', '$c_tipo', '$c_descricao', $i_ocorrencia, '$c_responsavel')";
        }

        //echo $c_sql;
        $result = $conection->query($c_sql);
        $c_email_oficina = "";
        // verifico se a query foi correto
        if (!$result) {
            die("Erro ao Executar Sql!!" . $conection->connect_error);
        }
        // pego o email da manutenção
        $c_sql_config = "select email_manutencao, email_envio from configuracoes";
        $result = $conection->query($c_sql_config);
        $c_linha_email = $result->fetch_assoc();
        $c_email_manutencao = $c_linha_email['email_manutencao'];
        $c_email_envio = $c_linha_email['email_envio'];
        // desabilita o botão finalizar após o envio
        $c_sql = "SELECT MAX(solicitacao.ID) AS id_solicitacao FROM solicitacao";
        $result = $conection->query($c_sql);
        $c_linha = $result->fetch_assoc();
        $solicitacao = $c_linha['id_solicitacao'];


        // chamo o envio de email
        // barra de progresso
        // mensagem em javascript de espera do envio do email
        if (filter_var($c_email, FILTER_VALIDATE_EMAIL)) {
            $c_sql = "SELECT MAX(solicitacao.ID) AS id_solicitacao FROM solicitacao";
            $result = $conection->query($c_sql);
            $c_linha = $result->fetch_assoc();
            $solicitacao = $c_linha['id_solicitacao'];
            // armazeno na váriave $c_assunto o assunto do email e $c_body o corpo do e-mail com o numero da solicitação e a descrição da ocorrência
            $c_assunto = "GOP - Nova Solicitação de Serviço - Nº $solicitacao";

            $c_body = "<html><body>";
            $c_body .= "<h3>GOP - Nova Solicitação de Serviço - Nº $solicitacao</h3>";
            $c_body .= "<p><strong>Responsável pela Solicitação:</strong> $c_responsavel</p>";
            $c_body .= "<p><strong>Tipo de Ocorrência:</strong> $c_ocorrencia</p>";
            $c_body .= "<p><strong>Descrição:</strong> " . nl2br($c_descricao) . "</p>";
            $c_body .= "<p><strong>Observação:</strong> Este é um e-mail automático, por favor não responda.</p>";
            $c_body .= "<p>Para acessar o sistema GOP, clique no link abaixo:</p>";
            $c_body .= "<p><a href='http://179.106.96.58:11080/gop/'>Acessar Sistema GOP</a></p>";
            $c_body .= "</body></html>";

            include('../email_gop.php');
        }
        header('location: /gop/solicitacao/solicitacao_gerada.php?id_recurso=$i_id_recurso');
    } while (false);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOP - Conclusão de Solicitação</title>
    <link rel="stylesheet" href="/gop/css/basico.css">


</head>

<body>

    <script>
        // chama arquivo para pegar ocorrencia
        function verifica(value) {
            window.location.href = "/gop/solicitacao/verifica_ocorrencia.php?id=" + value;
        }
    </script>

    <script>
        // chama arquivo para pegar id do tipo de ocorencia  as ocorrencias da mesma
        function verifica_tipo(value) {
            window.location.href = "/gop/solicitacao/verifica_tipo.php?id=" + value;
        }
    </script>



    <div class="panel panel-primary class">
        <div class="panel-heading text-center">
            <h4>GOP - Gestão Operacional</h4>
            <h5>Conclusão de abertura de Solicitação de Serviço<h5>
        </div>
    </div>
    <!-- Estrutura do Loading (oculta inicialmente) -->
    <div id="loading" style="display:none; text-align:center; margin-top:20px;">
        <img src="/gop/images/loading.gif" alt="Carregando..." width="50" height="50">
        <p>Aguarde, processando sua solicitação...</p>
    </div>

    <?php
    if (!empty($msg_erro)) {
        echo "
            <div class='alert alert-warning' role='alert'>
               
                <h3><img Align='left' src='\gop\images\aviso.png' alt='30' height='35'><span>&nbsp;&nbsp;&nbsp; $msg_erro</span></h3>
            </div>
            ";
    }
    ?>
    <div class="container content-box">
        <div class='alert alert-info' role='alert'>
            <div style="padding-left:15px;">
                <img Align="left" src="\gop\images\escrita.png" alt="30" height="35">
            </div>
            <h5>Informações para geração da Solicitação de Serviço. Preencha as informações, clique em Finalizar e aguarde o envio do email de notificação da solicitação.</h5>
        </div>

        <form method="post" name="frm_solicitacao" id="frm_solicitacao">
            <div class="row mb-3">

                <label class="col-sm-3 col-form-label">Tipo de Ocorrência </label>
                <div class="col-sm-9">

                    <select onchange="verifica_tipo(value)" class="form-select form-select-lg mb-3" id="tipo_ocorrencia" name="tipo_ocorrencia" required>

                        <option></option>
                        <?php
                        // select da tabela de ocorrencia
                        $c_sql_tipo = "SELECT tipo_ocorrencia.id, tipo_ocorrencia.descricao FROM tipo_ocorrencia ORDER BY tipo_ocorrencia.descricao";
                        $result_tipo = $conection->query($c_sql_tipo);
                        while ($c_linha = $result_tipo->fetch_assoc()) {
                            $op = "";
                            if ($_SESSION['i_id_tipo_ocorrencia'] == $c_linha['id'])
                                $op = 'selected';
                            else
                                $op = "";
                            echo "<option $op>$c_linha[descricao]</option>";
                        }
                        ?>
                    </select>

                </div>
            </div>
            <div class="row mb-3">

                <label class="col-sm-3 col-form-label">Ocorrência </label>
                <div class="col-sm-9">

                    <select onchange="verifica(value)" class="form-select form-select-lg mb-3" id="ocorrencia" name="ocorrencia" value="<?php echo $c_ocorrencia ?>" required>

                        <option></option>
                        <?php
                        // select da tabela de ocorrencia
                        $c_sql_ocorrencia = "SELECT ocorrencias.id, ocorrencias.descricao FROM ocorrencias where id_tipo_ocorrencia='$i_id_tipo_ocorrencia'  ORDER BY ocorrencias.descricao";
                        echo $c_sql_ocorrencia;
                        //die();
                        $result_ocorrencia = $conection->query($c_sql_ocorrencia);
                        while ($c_linha = $result_ocorrencia->fetch_assoc()) {
                            if (!empty($_SESSION['valor_ocorrencia'])) {
                                if ($_SESSION['valor_ocorrencia'] == $c_linha['descricao'])
                                    $op = 'selected';
                                else
                                    $op = "";
                            }
                            echo "  
          <option $op>$c_linha[descricao]</option>
        ";
                        }
                        ?>
                    </select>

                </div>
            </div>


            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Tipo de Solicitação</label>
                <div class="col-sm-2">
                    <select class="form-select form-select-lg mb-3" id="tipo" name="tipo" required>
                        <option>Programada</option>
                        <option>Urgência</option>

                    </select>
                </div>
                <label class="col-sm-1 col-form-label">Setor </label>
                <div class="col-sm-6">
                    <select class="form-select form-select-lg mb-3" id="setor" name="setor" required>
                        <option></option>
                        <?php
                        // select da tabela de setores
                        $c_sql_setor = "SELECT setores.id, setores.descricao FROM setores ORDER BY setores.descricao";
                        $result_setor = $conection->query($c_sql_setor);
                        // o setor do usuário logado é selecionado por padrão se tipo do usuário for igual a solicitante, caso contrário nenhum setor é selecionado por padrão  
                        if ($_SESSION['tipo'] <> 'Solicitante') {
                            while ($c_linha = $result_setor->fetch_assoc()) {
                                echo "  
                          <option>$c_linha[descricao]</option>";
                            }
                        } else {
                            while ($c_linha = $result_setor->fetch_assoc()) {
                                if ($_SESSION['id_setor'] == $c_linha['id'])
                                    $op = 'selected';
                                else
                                    $op = "";
                                echo "  
                              <option $op>$c_linha[descricao]</option>";
                            }
                        }

                        ?>
                    </select>
                </div>

            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Responsável pela Solicitação</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" placeholder="Informar nome do responsável pela solicitação" id="responsavel" name="responsavel" required>
                </div>
            </div>
            <div style="padding-top:5px;">
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Descrição da Solicitação</label>
                    <div class="col-sm-9">
                        <textarea title="Responda o Questionário aqui quando for solicitado!!!" class="form-control" id="solicitacao" name="solicitacao" rows="10"><?php echo $c_solicitacao; ?></textarea>
                    </div>
                </div>


            </div>
            <div style="padding-top:20px;"></div>

            <div class="alert alert-warning" role="alert" style="margin-left: 5px; margin-right: 5px;">
                <strong>Atenção:</strong> Por favor, para ajudar no atendimento preencha o questionário na descrição acima com detalhes sobre sua solicitação.
            </div>

            <div class="row mb-3">
                <div class="offset-sm-0 col-sm-3">
                    <button type="submit" class="btn"><img src="\gop\images\certo.png" onclick="this.innerText='Finalizando...';" name='finalizar' id='finalizar' alt="" width="25" height="25"></span> Finalizar</button>
                    <a class='btn btn' href='/gop/solicitacao/solicitacao.php'><img src="\gop\images\saida.png" alt="" width="25" height="25"> Voltar</a>
                </div>
            </div>


        </form>
    </div>


</body>

<script>
    // não houve submit do formulário, então o modal não é exibido. O modal só será exibido quando o formulário for submetido.
    if (document.getElementById('frm_solicitacao')) {
        document.getElementById('frm_solicitacao').addEventListener('submit', function() {
            document.getElementById('modalProcessamento').style.display = 'block';
        });
    }
</script>

<div id="modalProcessamento" class="modal" style="display:none; position:fixed; z-index:1; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.4);">
    <div class="modal-content" style="background-color:#fefefe; margin:15% auto; padding:20px; border:1px solid #888; width:300px; border-radius:5px; text-align:center;">
        <h4>Processando...</h4>
        <p>Aguarde o envio do email de notificação</p>
        <div style="margin-top:20px;">
            <div class="spinner-border" role="status" style="display:inline-block;">
                <span class="sr-only">Carregando...</span>
            </div>
        </div>
    </div>
</div>



</html>