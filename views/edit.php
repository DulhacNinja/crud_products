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
}
else{
    echo "You didn't specify an id";
    die();
}

?>


<!doctype html>
<html>
<!-- https://youtu.be/VElnT8EoEEM?si=JQddUT4LjYh37y2M -->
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
        color: #cccccc;
    }

    .image-preview__image {
        display: none;
        width: 100%;
    }
</style>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product listing</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link id="bsdp-css" href="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker3.min.css"
        rel="stylesheet">
    <script src="https://unpkg.com/bootstrap-datepicker@1.9.0/dist/js/bootstrap-datepicker.min.js"></script>
</head>

<body>
    <!-- if I'm creating a new product, this should be 'create' else it has the id -->
    <div class="id" product="<?php echo $_GET['id'] ?? 'create' ?>">
    </div>

    <div class="container">
        <h2><?php if (isset($_GET['id'])) {
            echo "Editing product with ID={$_GET['id']}";
        } else {
            echo "Creating a new product";
        } ?></h2>
        <form>
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" placeholder="Enter name" name="name" required>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" min="1" class="form-control" id="price" placeholder="Enter price" name="price"
                    required>
            </div>
            <!-- current image must be added manually after calling backend -->
            <div class="form-group">
                <label>Image (PNG or JPEG)</label>
                <input type="file" name="image" id="image">
                <div class="image-preview" id="imagePreview">
                    <img src="" alt="Image Preview " class="image-preview__image">
                    <span class="image-preview__default-text">Image Preview</span>
                </div>
            </div>
            <!-- https://stackoverflow.com/questions/62069227/how-can-i-make-my-bootstrap-date-picker-work-and-is-there-an-official-bootstra -->
            <label>Availability Date</label>
            <div class="input-group date">
                <input type="text" class="form-control" id="availabilityDate" />
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-calendar"></span>
                </span>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea type="text" class="form-control textarea" id="description"></textarea>
            </div>

            <div class="form-group">
                <label><input type="checkbox" name="isInStock" id="isInStock"> Is in stock?</label>
            </div>
            <button type="button" class="btn btn-default" id="submit">Submit</button>
        </form>
    </div>

</body>
<script src="/javascript/edit/readForm.js"></script>
<script src="/javascript/edit/populateForm.js"></script>
<script src="/javascript/edit/index.js"></script>

</html>