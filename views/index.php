<!doctype html>
<html>
<!-- i want the pagination controls and create button to be at the bottom of page -->


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product listing</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="jumbotron text-center">
        <h2>Products so great they deserve a jumbotron</h2>
    </div>
    <div class="input-group col-xs-6">
        <input id="filterInput" type="text" class="form-control" placeholder="Search">
        <div class="input-group-btn">
            <button id="searchButton" class="btn btn-default">
                <i class="glyphicon glyphicon-search"></i>
                Update Filter
            </button>
        </div>
    </div>

    <table class="table table-hover">
        <thead>
        </thead>
        <tbody>
        </tbody>
    </table>
    <div class="navigation">
        <h6 class="text-muted" id="countText"></h6>
        <nav aria-label="Page navigation">
            <ul class="pagination">
            </ul>
        </nav>

        <div class="myModal">

        </div>

        <button type="button" class="btn btn-success" onclick="window.location.href = '/edit'">
            Create
        </button>
    </div>
</body>

<script src="/javascript/main/editButton.js"></script>
<script src="/javascript/main/deleteModal.js"></script>
<script src="/javascript/main/pagination.js"></script>
<script src="/javascript/main/table.js"></script>
<script src="/javascript/main/index.js"></script>

</html>