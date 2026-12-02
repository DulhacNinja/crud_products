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

    // https://www.youtube.com/watch?v=VElnT8EoEEM
    const imageElm = document.getElementById("image");
    const previewContainer = document.getElementById("imagePreview");
    const previewImageElm = previewContainer.querySelector(".image-preview__image");
    const previewDefaultElm = previewContainer.querySelector(".image-preview__default-text");

    imageElm.addEventListener('change', function () {

        // get first file from the file input
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();

            previewDefaultElm.style.display = "none";
            previewImageElm.style.display = "block";
            reader.addEventListener('load', function () {
                // result contains data url
                previewImageElm.setAttribute("src", this.result);
            });

            reader.readAsDataURL(file);
        }
        else {
            // use defaults
            previewDefaultElm.style.display = null;
            previewImageElm.style.display = null;
            previewImageElm.setAttribute("src", "");

        }
    })
}