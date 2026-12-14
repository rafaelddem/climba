<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Tarefas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div 
        id="app"
        data-itens="{{ json_encode($itens) }}"
        data-store-endpoint="{{ route('tasks.store') }}"
    ></div>
</body>
</html>
