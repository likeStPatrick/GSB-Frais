
<p>Désolé une erreur technique empêche le bon fonctionnement du site !</p>
@if (is_a($exception,"\App\Exception\UserException"))
    <p>{{ $exception->getUserMessage() }}</p>
@endif
<p>Veuillez réessayer plus tard...</p>
@if (env('APP_DEBUG')&& isset($exception))
    <hr>
    <p><b>Type : </b>{{ get_class($exception) }}</p>
    <p><b>Message : </b>{{ $exception->getMessage() }}</p>
    <p><b>Code : </b>{{ $exception->getMessage() }}</p>
    <p><b>File : </b>{{ $exception->getMessage() }}</p>
    <p><b>Line : </b>{{ $exception->getMessage() }}</p>
@endif
