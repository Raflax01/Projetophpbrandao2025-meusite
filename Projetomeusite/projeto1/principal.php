<?php
echo "<h2>Fale conosco:</h2>";
echo "<p>Solicite o reboque 24h:</p>";
?>
<form action="?pg=envia-form-home" method="post">
    <label>Nome:</label>
    <input type="text" name="name"> <br>
    <label>Telefone:</label>
    <input type="text" name="fone"> <br>
    <label>Seu local exato:</label>
    <input type="text" name="local"> <br>
    <label>Qual seu plano:</label>
    <input type="text" name="plano"> <br>
    <label>Descreva o ocorrido:</label>
    <textarea name="mensage"></textarea> <br>
    <input type="submit" value="Enviar">
</form>

