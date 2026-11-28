function extractFilter() {

    const filterInputElm = document.getElementById('filterInput');
    // https://stackoverflow.com/questions/11563638/how-do-i-get-the-value-of-text-input-field-using-javascript
    const filter = filterInputElm.value;
    if (filter) {
        return filter;
    }
    return false;
}

// for now limit is global
limit = 5;
globalPageData = '';
globalCurrPage = 1;
globalFilter = false;

function fetchTable(page) {

    // globalFilter gets set whenver extractFilter is triggered on evnet handler on button
    if (globalFilter) {
        var url = `/api/products?page=${page}&limit=${limit}&filter=${globalFilter}`
    }
    else {
        var url = `/api/products?page=${page}&limit=${limit}`;
    }
    fetch(url).then(res => res.json())
        .then(pageData => {
            globalPageData = pageData;
            // if current page returns error, that means it's empty, go back one page
            if (globalPageData.hasOwnProperty('error')) {
                console.log('page error');

                // display empty page
                if (globalCurrPage <= 1) {
                    // display blank table idk
                    renderEmptyTable();
                    return;
                }
                // if the page is empty but the index of the page is greater than 1, go to prev page
                globalCurrPage = globalCurrPage - 1;
                fetchTable(globalCurrPage);
            }
            // if it doesn't return error, it's fine to render it
            else {
                globalCurrPage = pageData['page'];
                renderTable(pageData);
            }
        })
}


const searchButtonElm = document.querySelector('button')
// if button is pressed, first update the filter form input field, then fetch page
searchButtonElm.addEventListener('click', e => { globalFilter = extractFilter(); fetchTable(globalCurrPage) });
fetchTable(globalCurrPage);
