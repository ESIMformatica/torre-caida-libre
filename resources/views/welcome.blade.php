<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $titulo }}</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#0f172a;
            color:white;
        }

        /* HERO */

        .hero{
            height:100vh;
            background:
            linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.7)),
            url('{{ $imagen }}');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:20px;
        }

        .hero-content{
            max-width:900px;
        }

        .hero h1{
            font-size:80px;
            color:#22c55e;
            margin-bottom:20px;
        }

        .hero p{
            font-size:25px;
            line-height:1.7;
        }

        /* BOTON */

        .btn{
            display:inline-block;
            margin-top:30px;
            padding:15px 35px;
            background:#22c55e;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-size:20px;
            transition:.3s;
        }

        .btn:hover{
            background:#16a34a;
            transform:scale(1.05);
        }

        /* SECCIONES */

        section{
            padding:80px 10%;
        }

        .titulo{
            text-align:center;
            font-size:45px;
            color:#22c55e;
            margin-bottom:50px;
        }

        /* CARDS */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .card{
            background:#1e293b;
            padding:30px;
            border-radius:20px;
            transition:.3s;
            box-shadow:0 10px 20px rgba(0,0,0,.3);
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card h3{
            margin-bottom:15px;
            color:#22c55e;
        }

        /* INFO */

        .info{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:30px;
            align-items:center;
        }

        .info img{
            width:100%;
            border-radius:20px;
            box-shadow:0 10px 20px rgba(0,0,0,.4);
        }

        .info-text{
            font-size:20px;
            line-height:1.8;
        }

        .info-text ul{
            margin-top:20px;
        }

        .info-text li{
            margin-bottom:15px;
        }

        /* FOOTER */

        footer{
            background:#020617;
            text-align:center;
            padding:30px;
            font-size:18px;
            color:#94a3b8;
        }

    </style>

</head>
<body>

    <!-- HERO -->

    <div class="hero">

        <div class="hero-content">

            <h1>{{ $titulo }}</h1>

            <p>{{ $descripcion }}</p>

            <a href="#info" class="btn">
                Descubrir Más
            </a>

        </div>

    </div>

    <!-- CARACTERISTICAS -->

    <section>

        <h2 class="titulo">
            Características del Juego
        </h2>

        <div class="cards">

            @foreach($caracteristicas as $item)

                <div class="card">

                    <h3>{{ $item }}</h3>

                    <p>
                        Experimenta una aventura extrema diseñada para ofrecer emoción,
                        velocidad y diversión sin límites.
                    </p>

                </div>

            @endforeach

        </div>

    </section>

    <!-- INFORMACION -->

    <section id="info">

        <h2 class="titulo">
            ¿Cómo es el Juego?
        </h2>

        <div class="info">

            <img src="{{ $imagen }}" alt="Torre Caída Libre">

            <div class="info-text">

                <p>
                    La Torre Caída Libre es una de las atracciones más extremas y emocionantes
                    del parque. Los jugadores suben a gran velocidad hasta la cima y luego
                    caen repentinamente a toda velocidad, generando una experiencia llena
                    de adrenalina.
                </p>

                <ul>
                    <li><strong>Tipo:</strong> {{ $informacion['tipo'] }}</li>
                    <li><strong>Altura:</strong> {{ $informacion['altura'] }}</li>
                    <li><strong>Duración:</strong> {{ $informacion['duracion'] }}</li>
                    <li><strong>Ubicación:</strong> {{ $informacion['ubicacion'] }}</li>
                    <li><strong>Jugadores:</strong> {{ $informacion['jugadores'] }}</li>
                </ul>

            </div>

        </div>

    </section>

    <!-- COMO SE JUEGA -->

    <section>

        <h2 class="titulo">
            ¿Cómo se Juega?
        </h2>

        <div class="cards">

            <div class="card">
                <h3>1. Subida</h3>
                <p>
                    Los jugadores son elevados lentamente hasta la cima de la torre.
                </p>
            </div>

            <div class="card">
                <h3>2. Suspenso</h3>
                <p>
                    En la parte más alta sentirás la tensión y la vista panorámica.
                </p>
            </div>

            <div class="card">
                <h3>3. Caída Libre</h3>
                <p>
                    El sistema libera la torre y desciendes a máxima velocidad.
                </p>
            </div>

            <div class="card">
                <h3>4. Diversión</h3>
                <p>
                    Una experiencia inolvidable llena de emoción y adrenalina.
                </p>
            </div>

        </div>

    </section>

    <!-- FOOTER -->

    <footer>

        © 2025 Torre Caída Libre | Juego Extremo de Adrenalina

    </footer>

</body>
</html>