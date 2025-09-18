<?php
    $datas = [
        [
            "nama" => "Mangga",
            "desc" => "Manis, kadang kecut"
        ],
        [
            "nama" => "Jeruk",
            "desc" => "Kecut"
        ],
        [
            "nama" => "Alpukat",
            "desc" => "Biasa aja"
        ]
    ];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body{
            padding: 40px;
        }
        .cardcontainer{

            display:flex;
        }
        .card{
            margin-right:20px;
            
        }
    </style>
</head>
  <body>
    <h1>Daftar buah-buahan</h1>
    <hr>
    <div class="cardcontainer">
    <?php foreach ($datas as $data) : ?>
    <?php if ($data["nama"]=="Jeruk") : ?>
        <div class="card" style="width: 18rem;background-color: #ffc109;">
            <div class="card-body">
                <h5 class="card-title"><?php echo $data["nama"] ?></h5>
                <p class="card-text"><?php echo $data["desc"] ?></p>
            </div>
        </div>
    <?php else : ?>
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title"><?php echo $data["nama"] ?></h5>
                <p class="card-text"><?php echo $data["desc"] ?></p>
            </div>
        </div>
    
    
    
    <?php endif ; ?>
    <?php endforeach ; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>