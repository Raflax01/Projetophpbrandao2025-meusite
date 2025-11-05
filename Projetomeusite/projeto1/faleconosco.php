<?php
echo "<h2>Fale conosco:</h2>";
echo "<p>Em casos de duvida ou contratação de nossos planos, preencha o formulario abaixo:</p>";
?>
<form action="?pg=envia-form" method="post">
    <label>Nome:</label>
    <input type="text" name="nome"> <br>
    <label>E-mail:</label>
    <input type="text" name="email"> <br>
    <label>Telefone:</label>
    <input type="text" name="telefone"> <br>
    <label>Mensagem:</label>
    <textarea name="mensagem"></textarea> <br>
    <input type="submit" value="Enviar">
</form>
