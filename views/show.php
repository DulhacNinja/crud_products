<?php
use src\services\ProductsService;
use src\StatusCodes;

$prodService = new ProductsService();

if (isset($_GET['id'])) {
    $id = intval($_GET["id"]);
    try {
        $product = $prodService->getByID($id);
    } catch (Exception $e) {
        // this should be a 404 screen, but just a message is fine for now
        http_response_code(StatusCodes::HTTP_NOT_FOUND);
        echo "{ \"error\" : \"{$e->getMessage()}\"}";
        die();
    }

    $image = $product->getImage();
    if ($image === null) {
        $image = "";
    }
    $image = '<img src="data:image;base64, ' . $image . '"  alt="Image Preview" class="image-preview__image"';

} else {
    echo "You didn't specify an ID";
    die();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $product->getName(); ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link id="bsdp-css" href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css"
        rel="stylesheet">
    <script src="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/js/bootstrap-datepicker.min.js"></script>
</head>

<style>
    .image-preview {
        width: 300px;
        min-height: 100px;
        border: 2px solid #dddddd;
        margin-top: 15px;

        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #dddddd;
    }

    .image-preview__image {
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #FFFFFFFF;
        width: 100%;
    }

    #product-container {
        background-color: dodgerblue;
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;
        justify-content: center;
        padding: 5%
    }

    #product-container div {
        background-color: violet;
        border: 1px solid black;
        padding: 2%;
    }
</style>


<body>
    <div id="product-container">
        <div>
            <h2>Name</h2>
            <h3><?php echo $product->getName(); ?></h3>
        </div>
        <div>
            <h2>Price</h2>
            <h3>
                <?php echo $product->getPrice() . "$"; ?>
            </h3>
        </div>
        <div>
            <h2>Availability Date</h2>
            <h3>
                <?php echo $product->getAvailabilityDate() ?? "No date available"; ?>
            </h3>
        </div>
        <div>
            <h2>Is in stock?</h2>
            <h3>
                <?php echo $product->isInStock()? "True, In stock!" : "False not in stock!" ?>
            </h3>
        </div>
        <div>
            <h2>Image</h2>
            <div class="image-preview" id="imagePreview">
                <?php echo $image; ?>
            </div>
        </div>
    </div>
    <div>
        <h2>Description</h2>
        <h3><?php echo $product->getDescription(); ?></h3>
    </div>
</body>

</html>