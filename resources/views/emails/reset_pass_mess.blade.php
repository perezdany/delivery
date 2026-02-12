<x-mail::message>
# A ne pas répondre!
	
@php
  
    $url = env('APP_URL').":8000/login_admin";
   
@endphp
<p>
    <i>Votre mot de passe a été réinitialisé:<br>Nouveau mot de passe <b>{{$data['pass']}}</b></i><br>
    Veuillez bien garder ce mot de passe pour une prochaine connexion.
</p>

<x-mail::button :url="$url" color="success">
    Cliquez ici pour vous connecter
</x-mail::button>


Cordialement,<br>
{{ config('app.name') }}
</x-mail::message>
