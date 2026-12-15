function readForm() {
    const nameElm = document.querySelector("#name");
    const priceElm = document.querySelector("#price");
    const descriptionElm = document.querySelector("#description");
    const isInStockElm = document.querySelector("#isInStock");

    globalData['name'] = nameElm.value;
    globalData['price'] = parseInt(priceElm.value);
    globalData['description'] = descriptionElm.value;
    globalData['isInStock'] = Boolean(isInStockElm.checked);
    var date = $('.input-group.date').datepicker('getDate');
    if (date) {
        // I only care about yyyy-mm-dd
        globalData['availabilityDate'] = new Date(date).toISOString().split("T", 1)[0];
    }
    else {
        globalData['availabilityDate'] = null;
    }


    // globalData['image'] gets updated with the right picture everytime file is changed

    console.log(globalData);
    sendPost();

}

function sendPost() {
    if (id == 'create') {
        method = 'POST'
    }
    else {
        method = 'PUT'
    }
    fetch('/api/products', {
        method: method,
        body: JSON.stringify(globalData),
        headers: {
            "Content-type": "application/json; charset=UTF-8"
        }
    }).then(res =>{
        res.json().then(
            json =>{
                if(res.ok){
                    alert("successfully updated")
                    window.location.href ='/';
                }
                else{
                    alert(json['errors']);
                }
            }
        );
    }
    )



}

function imageEventHandler() {

    const previewContainer = document.getElementById("imagePreview");
    const previewImageElm = previewContainer.querySelector(".image-preview__image");
    const previewDefaultElm = previewContainer.querySelector(".image-preview__default-text");

    // get first file from the file input
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();

        previewDefaultElm.style.display = "none";
        previewImageElm.style.display = "block";
        reader.addEventListener('load', function () {
            // result contains data url
            previewImageElm.setAttribute("src", this.result);

            // crop the header, leave base64 string only
            // https://www.geeksforgeeks.org/javascript/how-to-convert-image-into-base64-string-using-javascript/
            globalData['image'] = this.result.replace("data:", "")
                .replace(/^.+,/, "");
            // console.log(globalData['image']);
        });

        reader.readAsDataURL(file);
    }
    else {
        // use defaults
        previewDefaultElm.style.display = null;
        previewImageElm.style.display = null;
        previewImageElm.setAttribute('src', '');

    }
}