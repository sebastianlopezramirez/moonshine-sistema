seccion para crear empleados

<form action = "{{url('/empleados')}}" method ="post" enctype="multipart/form-data">
{{csrf_field() }}

<label for="nombre">{{'nombre'}}</label>
<input type="text" name="nombre" id="nombre" value="">
<br>

<label for="apellido">{{'apellido'}}</label>
<input type="text" name="apellido" id="apellido" value="">
<br>

<label for="correo">{{'correo'}}</label>
<input type="email" name="correo" id="correo" value="">
<br>

<label for="años">{{'años'}}</label>
<input type="int" name="años" id="años" value="">
<br>

<label for="foto">{{'foto'}}</label>
<input type="file" name="foto" id="foto" value="">

<input type="submit" value="agregar">

</form>


