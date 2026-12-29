<?php // controle de acesso ao formulário
session_start();
if (!isset($_SESSION['newsession'])) {
    die('Acesso não autorizado!!!');
}


include('../../conexao.php');
include('../../links2.php');
include_once "../../lib_gop.php";


// variaveis para mensagens de erro e suscessso da gravação
$msg_gravou = "";
$msg_erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {  // metodo get para carregar dados no formulário

    if (!isset($_GET["id"])) {
        header('location: /gop/cadastros/usuarios/usuarios_lista.php');
        exit;
    }

    $c_id = $_GET["id"];
    // leitura do cliente através de sql usando id passada
    $c_sql = "select * from usuarios where id=$c_id";
    $result = $conection->query($c_sql);
    $registro = $result->fetch_assoc();

    if (!$registro) {
        header('location: /gop/cadastro/usuarios/usuarios_lista.php');
        exit;
    }
    $c_nome = $registro["nome"];
    $c_login = $registro['login'];
    $c_cpf = $registro['cpf'];
    $c_senha = base64_decode($registro['senha']);  // senha descriptografia
    $c_ativo = $registro['ativo'];
    $c_tipo = $registro['tipo'];
    $c_email = $registro['email'];
    $c_senha2 = base64_decode($registro['senha']);  // senha descriptografia;
    $i_id_perfil = $registro['id_perfil'];
    $i_id_setor = $registro['id_setor'];
    $c_email_copia = $registro['email_cc'];
    

    if ($c_ativo == 'S') {
        $c_statusativo = 'checked';
    } else {
        $c_statusativo = '';
    }
} else {
    // metodo post para atualizar dados
    $c_id = $_POST["id"];
    $c_nome = $_POST["nome"];
    $c_login = $_POST['login'];
    $c_cpf = $_POST['cpf'];
    $c_senha = $_POST['senha'];
    $c_senha2 = $_POST['senha2'];
    $c_tipo = $_POST['tipo'];
    $c_email = $_POST['email'];
    $i_id_setor = $_POST['setor'];
    $c_email_copia = $_POST['email_copia'];
    // pego o id do setor selecionado para gravar no banco
    $c_sql_setor = "select id from setores where descricao='$i_id_setor'";
    $result_setor = $conection->query($c_sql_setor);
    $registro_setor = $result_setor->fetch_assoc();
    $i_id_setor = $registro_setor['id'];


    if (!isset($_POST['chkativo'])) {
        $c_ativo = 'N';
    } else {
        $c_ativo = 'S';
    }
    do {
        if (empty($c_nome) || empty($c_login) || empty($c_senha) || empty($c_email) || empty($c_cpf)) {
            $msg_erro = "Todos os Campos devem ser preenchidos!!";
            break;
        }
        // consiste se senha igual a confirmação
        if ($c_senha != $c_senha2) {
            $msg_erro = "Senha digitada diferente da senha de confirmação!!";
            break;
        }
        $i_tamsenha = strlen($c_senha);
        if (($i_tamsenha < 8) || ($i_tamsenha > 30)) {
            $msg_erro = "Campo Senha deve ter no mínimo 8 caracteres e no máximo 30 caracteres";

            break;
        }

        // valido o cpf informado
        if (!validaCPF($c_cpf)) {
            $msg_erro = "CPF Inválido! Favor verificar.";
            carregadados();
            break;
        }

        // consiste se senha tem pelo menos 1 caracter numérico
        if (filter_var($c_senha, FILTER_SANITIZE_NUMBER_INT) == '') {
            $msg_erro = "Campo Senha deve ter pelo menos (1) caracter numérico";
            break;
        }
        // if (ctype_digit($c_senha)) {
        //     $msg_erro = "Campo Senha deve conter pelo menos uma letra do Alfabeto";
        //     break;
        // }
        // grava dados no banco
        // criptografo senha
        $c_senha = base64_encode($c_senha);
        // faço a Leitura da tabela com sql
        $c_sql = "Update Usuarios" .
            " SET nome = '$c_nome', login ='$c_login', senha ='$c_senha', cpf ='$c_cpf', ativo='$c_ativo', tipo='$c_tipo',
             email='$c_email', id_setor='$i_id_setor', email_cc='$c_email_copia'" .
            " where id=$c_id";

        $result = $conection->query($c_sql);

        // verifico se a query foi correto
        if (!$result) {
            die("Erro ao Executar Sql!!" . $conection->connect_error);
        }
        $msg_gravou = "Dados Gravados com Sucesso!!";
        header('location: /gop/cadastros/usuarios/usuarios_lista.php');
    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/gop/css/basico.css">
    <title>Editar dados de Executor</title>

</head>
<div class="container-fluid">

    <body>
        <div style="padding-top:5px;">
            <div class="panel panel-primary class">
                <div class="panel-heading text-center">
                    <h4>GOP - Gestão Operacional</h4>
                    <h5>Editar dados do Usuário<h5>
                </div>
            </div>
        </div>

        <?php
        if (!empty($msg_erro)) {
            echo "
            <div class='alert alert-warning' role='alert'>
                <div style='padding-left:15px;'>
                    
                </div>
                <h4><img Align='left' src='\gop\images\aviso.png' alt='30' height='35'> $msg_erro</h4>
            </div>
            ";
        }
        ?>
        <div class="container content-box">
            <div class='alert alert-info' role='alert'>
                <div style="padding-left:15px;">
                    <img Align="left" src="\gop\images\escrita.png" alt="30" height="35">

                </div>
                <h5>Campos com (*) são obrigatórios. A senha do usário deve conter pelo menos 1 letra do alfabeto, 1 caracter numérico, no mínimo 8 caracteres e no máximo 30 caracteres</h5>
            </div>
            <form method="post">
                <input type="hidden" name="id" value="<?php echo $c_id; ?>">
                <div class="row mb-3">
                    <div class="form-check col-sm-3">
                        <label class="form-check-label col-form-label">Usuário Ativo</label>
                        <div class="col-sm-3">
                            <input class="form-check-input" type="checkbox" value="S" name="chkativo" id="chkativo" checked>
                        </div>
                    </div>
                </div>
                <hr>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Nome (*)</label>
                    <div class="col-sm-6">
                        <input type="text" maxlength="120" class="form-control" name="nome" value="<?php echo $c_nome; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Login (*)</label>
                    <div class="col-sm-6">
                        <input type="text" maxlength="40" class="form-control" name="login" value="<?php echo $c_login; ?>" required>
                    </div>
                </div>
                <?php
                $op1 = '';
                $op2 = '';
                $op3 = '';
                if (($c_tipo == '') || ($c_tipo == 'Operador')) {
                    $op1 = 'Selected';
                }
                if ($c_tipo == 'Solicitante') {
                    $op2 = 'Selected';
                }
                if ($c_tipo == 'Administrador') {
                    $op3 = 'Selected';
                }
                ?>
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Tipo de usuário (*)</label>
                    <div class="col-sm-2">
                        <select class="form-select form-select-lg mb-3" id="tipo" name="tipo" value="<?php echo $c_tipo; ?>">
                            <option <?php echo $op1 ?>>Operador</option>
                            <option <?php echo $op2 ?>>Solicitante</option>
                            <option <?php echo $op3 ?>>Administrador</option>
                        </select>
                    </div>
                </div>
                <!-- combo box para editar o setor do usuário -->
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Setor</label>
                    <div class="col-sm-3">
                        <select class="form-select form-select-lg mb-3" id="setor" name="setor" required>

                            <?php
                            $c_sql_setor = "select setores.id, setores.descricao from setores order by setores.descricao";
                            $result_setor = $conection->query($c_sql_setor);
                            //
                            while ($registro2 = $result_setor->fetch_assoc()) {
                                $op = "";
                                if ($registro2['id'] == $i_id_setor)
                                    $op = 'selected';
                                echo "<option $op>$registro2[descricao]</option>";
                            }
                            ?>

                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Perfil</label>
                    <div class="col-sm-3">
                        <select class="form-select form-select-lg mb-3" id="perfil" name="perfil" required>

                            <?php
                            $c_sql_perfil = "select perfil_usuarios.id, perfil_usuarios.descricao from perfil_usuarios order by perfil_usuarios.descricao";
                            $result_perfil = $conection->query($c_sql_perfil);
                            //
                            while ($registro2 = $result_perfil->fetch_assoc()) {
                                $op = "";
                                if ($registro2['id'] == $i_id_perfil)
                                    $op = 'selected';
                                echo "<option $op>$registro2[descricao]</option>";
                            }
                            ?>

                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">CPF (*)</label>
                    <div class="col-sm-2">
                        <input type="text" id="cpf" maxlength="14" class="form-control" name="cpf" value="<?php echo $c_cpf; ?>" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">e-mail (*)</label>
                    <div class="col-sm-6">
                        <input type="email" id="email" class="form-control" name="email" value="<?php echo $c_email; ?>" required>
                    </div>
                </div>
                 <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Cópia de e-mail</label>
                    <div class="col-sm-6">
                        <input type="email" id="email_copia" class="form-control" name="email_copia" value="<?php echo $c_email_copia; ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Senha (*)</label>
                    <div class="col-sm-2">
                        <input type="password" maxlength="32" class="form-control" name="senha" value="<?php echo $c_senha; ?>" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label">Senha Confirmação (*)</label>
                    <div class="col-sm-2">
                        <input type="password" maxlength="32" class="form-control" name="senha2" value="<?php echo $c_senha2; ?>" required>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="offset-sm-0 col-sm-3">
                        <button type="submit" class="btn btn-primary"><span class='glyphicon glyphicon-floppy-saved'></span> Salvar</button>
                        <a class='btn btn-danger' href='/gop/cadastros/usuarios/usuarios_lista.php'><span class='glyphicon glyphicon-remove'></span> Cancelar</a>
                    </div>

                </div>

            </form>
        </div>
    </body>
</div>



</html>