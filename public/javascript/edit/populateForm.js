
// populate form with product values gotten from server, if there are any
function populateForm() {

    const nameElm = document.querySelector("#name");
    nameElm.value = globalData['name'] ? globalData['name'] : null;

    const priceElm = document.querySelector("#price");
    price.value = globalData['price'] ? globalData['price'] : null;

    const descriptionElm = document.querySelector("#description");
    descriptionElm.value = globalData['description'] ? globalData['description'] : null;

    const isInStockElm = document.querySelector("#isInStock");
    isInStockElm.checked = globalData['isInStock'] ? globalData['isInStock'] : false;

    // how to update datepicker date
    // should have a toggle, if it's toggled on, show date, if it's off show button to toggle on
    // availabilityDate is null when not set
    // https://stackoverflow.com/questions/11507508/how-to-dynamically-set-bootstrap-datepickers-date-value
    // if (globalData['availabilityDate'] == null) {
    //     globalData['availabilityDate'] = new Date().toISOString().split("T", 1)[0];
    // }
    console.log(globalData['availabilityDate'])
    $('.input-group.date').datepicker({
        format: 'yyyy-mm-dd'
    }).datepicker(
        'update', globalData['availabilityDate'] ? new Date(globalData['availabilityDate']): null)

    // https://www.youtube.com/watch?v=VElnT8EoEEM
    // tutorial how to display image
    const imageElm = document.getElementById("image");

    // reset input file
    imageElm.value = null;
    const previewContainer = document.getElementById("imagePreview");
    const previewImageElm = previewContainer.querySelector(".image-preview__image");
    const previewDefaultElm = previewContainer.querySelector(".image-preview__default-text");

    if (globalData['image']) {
        previewDefaultElm.style.display = "none";
        previewImageElm.style.display = "block";
        previewImageElm.src = `data:image;base64,${globalData['image']}`;
    }

    imageElm.addEventListener('change', imageEventHandler);
}