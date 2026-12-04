
<p>Désolé une erreur technique empêche le bon fonctionnement du site !</p>
@if (is_a($expeception,"\App\Exceptions\UserException"))
    <p>{{ $exception->getUserMessage() }}</p>
@endif
<p>Veuillez réessayer plus tard...</p>
@if (env('APP_DEBUG')&& isset($exception))
    <hr>
    <p><b>Type : </b>{{ get_class($exeception) }}</p>
    <p><b>Message : </b>{{ $exeception->getMessage() }}</p>
    <p><b>Code : </b>{{ $exeception->getMessage() }}</p>
    <p><b>File : </b>{{ $exeception->getMessage() }}</p>
    <p><b>Line : </b>{{ $exeception->getMessage() }}</p>
@endif
