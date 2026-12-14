
// variable for storing the product values from the form
var globalData = {};

// init datepicker
$(document).ready(function () {
    $('.input-group.date').datepicker({
        autoclose: true,
        todayHighlight: true,
        format: 'yyyy-mm-dd'
    });
});

// check if creating new product or editing existing product
// hint is placed inside a div with class name "id"
const id = document.querySelector('.id').attributes['product'].value;
if (id == 'create') {
    console.log("creating a new product")
    populateForm();
}
else {
    const url = `/api/products?id=${id}`;
    fetch(url).then(res => res.json()).then(data => { globalData = data; populateForm()});
}

// if submit button is pressed, read fields and send post request
const submitElm = document.getElementById('submit');
submitElm.addEventListener('click', e => readForm());
