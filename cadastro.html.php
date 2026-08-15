<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport"content="width=device-width, initial-scale=1.0"> 
<meta http-equiv="X-UA-Compatible"content="ie=edge"> 
<title>Cadastro</title> 
</head> 
<body> 
<form id="form1"name="form1"method="post"action="processaCadastro.php"> 
<br>  
     
          Nome <input name="nome1"type="text"id="nome"placeholder = "Digitar 
Nome"><br>
idade<input name="idade2" type="text" id="idade" placeholder = "Ex.:18"><br>
profissão<input name="profi3" type="text" id="profi" placeholder = "Ex:Pintor"><br>
salário pretendido<input name="sal4" type="text" id="sal" placeholder = "Ex: 2000"><br>
<label for="experiência">experiência anterior:</label>
<br>
<textarea id="experiencia" name="experiencia5" rows="6" cols="50" required></textarea>
<br><br>
<input name="Enviar"type="submit"id="enviar"value="enviar"> 
</form> 
</body> 
</html>