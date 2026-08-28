<?php
include_once('conexao.php');

$query = mysqli_query($conexao, "SELECT * FROM ALUNOS");
$query1 = mysqli_query($conexao, "SELECT * FROM PROFESSORES");
$query2 = mysqli_query($conexao, "SELECT * FROM MATERIAS");
$query3 = mysqli_query($conexao, "SELECT p.nm_professor AS professor, m.nm_materia AS materia FROM PROFESSOR_MATERIA pm INNER JOIN PROFESSORES p ON p.cd_professor = pm.cd_professor INNER JOIN MATERIAS m ON m.cd_materia = pm.cd_materia
");

if (!$query) {
    die("Query inválida: " . mysqli_error($conexao));
}
if (!$query1) {
    die("Query inválida: " . mysqli_error($conexao));
}
if (!$query2) {
    die("Query inválida: " . mysqli_error($conexao));
}
if (!$query3) {
    die("Query inválida: " . mysqli_error($conexao));
}



?>

 <!DOCTYPE html>
 <html lang="pt-br">
 <head>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Select em PHP</title>
   <style>
      body{
         background-color: #000;
      }
      h1{
         color: white;
      }
   </style>
 </head>
 <body>
   <h1> alunos </h1>
 <table class="table table-dark table-striped">
   <thead>
    <tr>
      <th scope="col">Codigo</th>
      <th scope="col">Nome</th>
      <th scope="col">RM</th>
      <th scope="col">Email</th>
    </tr>
   </thead>
   <tbody>
    <tr>
     <tbody>
<?php while ($dados = mysqli_fetch_array($query)) { ?>
    <tr>
        <td><?php echo $dados['cd_aluno']; ?></td>          
        <td><?php echo $dados['nm_aluno']; ?></td>      
        <td><?php echo $dados['ds_matricula']; ?></td>        
        <td><?php echo $dados['ds_email']; ?></td>      
    </tr>
<?php } ?>
</tbody>
    </tr>
 </table>

<h1> professores </h1>
 <table class="table table-dark table-striped">
   <thead>
    <tr>
      <th scope="col">Codigo</th>
      <th scope="col">Nome</th>
      <th scope="col">Email</th>
    </tr>
   </thead>
   <tbody>
    <tr>
     <tbody>
<?php while ($dados1 = mysqli_fetch_array($query1)) { ?>
    <tr>
        <td><?php echo $dados1['cd_professor']; ?></td>          
        <td><?php echo $dados1['nm_professor']; ?></td>      
        <td><?php echo $dados1['ds_email']; ?></td>      
    </tr>
<?php } ?>
</tbody>
    </tr>
 </table>



<h1> materia </h1>
 <table class="table table-dark table-striped">
   <thead>
    <tr>
      <th scope="col">codigo</th>
      <th scope="col">materia</th>
    </tr>
   </thead>
   <tbody>
    <tr>
     <tbody>
<?php while ($dados2 = mysqli_fetch_array($query2)) { ?>
    <tr>
        <td><?php echo $dados2['cd_materia']; ?></td>          
        <td><?php echo $dados2['nm_materia']; ?></td>       
    
    </tr>
<?php } ?>
</tbody>
    </tr>
 </table>



 <h1> MATERIA_PROFESSORES </h1>
 <table class="table table-dark table-striped">
   <thead>
    <tr>
      <th scope="col">professor</th>
      <th scope="col">materia</th>
    </tr>
   </thead>
   <tbody>
    <tr>
     <tbody>
<?php while ($dados3 = mysqli_fetch_array($query3)) { ?>
    <tr>
        <td><?php echo $dados3['professor']; ?></td>        
        <td><?php echo $dados3['materia']; ?></td>      
    
    </tr>
<?php } ?>
</tbody>
    </tr>
 </table>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
 </body>
 </html>