@extends('main_layouts');
@section('content')

    <style>
    
        /* Estilo para a lista */
        ul {
            list-style-type: none;
            padding-left: 0;
        }

        /* Estilo para cada item da lista */
   

        /* Efeito de hover nos itens da lista */
        li:hover {
            transform: translateY(-5px);
        }

        nav > ul > li > a{
            color: black !important;
        } li{
            color: black;
        } .page-link{
            color: black;
        }

        /* Estilo para o botão */
        button {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Efeito de hover no botão */
        button:hover {
            background-color: #d32f2f;
        }

        /* Adicionando espaçamento no botão */
        li button {
            margin-top: 10px;
        }

        .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

/* Estilo dos links de paginação */
.pagination .page-link {
    color: #333;
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 8px 16px;
    margin: 0 4px;
    border-radius: 5px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

/* Efeito de hover nos links da paginação */
.pagination .page-link:hover {
    background-color: #36b8f4;
    color: white;
    border-color: #36b8f4;
}

/* Estilo do item ativo da paginação */
.pagination .active .page-link {
    background-color: #36b8f4;
    color: white;
    border-color: #36b8f4;
}

/* Estilo dos botões de página anterior e próxima */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    background-color: #36b8f4;
    color: white;
    border-radius: 5px;
}


    </style>

    <h1> Total Posts: {{ $totalPosts }} </h1>

    <ul>

        @if(!isset($posts) || count($posts) == 0)

        <p> No post found</p>

        @else 

        @foreach($posts as $post)
        <li style="background-color: #ccc; padding: 1rem; margin: 1rem;">
            <strong>{{ $post->name }}</strong>
            <p>{{ $post->comment }}</p>
            <p>{{  date('d/m/y', strtotime($post->created_at))}}</p>
            <p>{{  $post->created_at->diffForHumans() }}</p>

          @can('delete-post', $post)
    <form action="{{ route('delete.post', ['id' => $post->id]) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Delete post</button>
    </form>
@endcan

        </li>

        
        @endforeach

        @endif

    </ul>

       {{ $posts->links() }}

  

 
@endsection



<script> 

      


</script>