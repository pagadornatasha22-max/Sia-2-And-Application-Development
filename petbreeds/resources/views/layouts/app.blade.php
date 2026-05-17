<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Dog Breed Viewer')</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            text-align:center;
        }
        header{
            margin-top:20px;
        }
        .container{
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
        }
        .card{
            background:white;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            margin:15px;
            padding:15px;
            width:220px;
            transition:0.3s;
        }
        .card:hover{
            transform:scale(1.05);
        }
        .card img{
            width:100%;
            height:150px;
            object-fit:cover;
            border-radius:8px;
        }
        .card h3, .card h2{
            margin:10px 0;
        }
        .btn{
            display:inline-block;
            padding:8px 12px;
            background:#4CAF50;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
        .btn:hover{
            background:#45a049;
        }
        footer{
            margin-top:40px;
            padding:20px;
            background:#222;
            color:white;
        }
        #searchInput{
            padding:8px;
            width:250px;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<header>
    <h1>🐶 Dog Breed Viewer</h1>
</header>

<div class="content">
    @yield('content')
</div>

<footer>
    Dog Breed Viewer<br>
    Created by: Natasha Pagador
</footer>

<script>
function searchBreed(){
    let input = document.getElementById("searchInput").value.toLowerCase();
    let cards = document.getElementsByClassName("breed");
    for(let i=0;i<cards.length;i++){
        let name = cards[i].getElementsByTagName("h3")[0].innerText.toLowerCase();
        if(name.includes(input)){
            cards[i].style.display="block";
        }else{
            cards[i].style.display="none";
        }
    }
}
</script>

</body>
</html>