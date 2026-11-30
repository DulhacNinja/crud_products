function populateForm(data) {

    console.log(data)

    const nameElm = document.querySelector("#name");
    nameElm.value = data['name'];

    const priceElm = document.querySelector("#price");
    price.value = data['price'];

    // how to update datepicker date
    // https://stackoverflow.com/questions/11507508/how-to-dynamically-set-bootstrap-datepickers-date-value
    const availabilityDateElm = document.querySelector("#availabilityDate");
    $('.input-group.date').datepicker(
        'update', new Date(data['availabilityDate'])
    )

    const descriptionElm = document.querySelector("#description");
    descriptionElm.value = data['description'];

    const isInStockElm = document.querySelector("#isInStock");
    isInStockElm.checked = data['isInStock'];

}