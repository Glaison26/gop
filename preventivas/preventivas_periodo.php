<?php
include("../links2.php");
include ("../conexao.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/gop/css/basico.css">
</head>

<body>
    <div class="panel panel-primary class">
        <div class="panel-heading text-center">
            <h4>GOP - Gestão Operacional</h4>
            <h5>Geração de Preventivas por Período</h5>
        </div>
    </div>
    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h1 class="h4 mb-0">Geração de preventivas por período</h1>
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="data_inicio" class="form-label">Data inicial</label>
                                    <input type="date" class="form-control" id="data_inicio" name="data_inicio" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="data_fim" class="form-label">Data final</label>
                                    <input type="date" class="form-control" id="data_fim" name="data_fim" required>
                                </div>
                                <div class="col-12">
                                    <label for="oficina" class="form-label">Oficina</label>
                                    <select class="form-select" id="oficina" name="oficina">
                                        <option value="">Todas as oficinas</option>
                                        <?php 
                                        $sql = "SELECT id, descricao FROM oficinas ORDER BY descricao";
                                        $result = $conection->query($sql);
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['descricao'], ENT_QUOTES, 'UTF-8') . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="setor" class="form-label">Setor</label>
                                    <select class="form-select" id="setor" name="setor">
                                        <option value="">Todos os setores</option>
                                        <?php 
                                        $sql = "SELECT id, descricao FROM setores ORDER BY descricao";
                                        $result = $conection->query($sql);
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['descricao'], ENT_QUOTES, 'UTF-8') . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="responsavel" class="form-label">Responsável</label>
                                    <select class="form-select" id="responsavel" name="responsavel">
                                        <option value="">Todos os responsáveis</option>
                                        <?php 
                                        $sql = "SELECT id, nome FROM executores ORDER BY nome";
                                        $result = $conection->query($sql);
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">Gerar preventivas</button>
                                    <!-- botao para voltar ao menu principal -->

                                    <a class="btn btn-secondary ms-2" href="/gop/menu.php">Voltar ao menu principal</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>