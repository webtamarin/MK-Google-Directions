/* Address search on the map edit screen (Places API New). */
window.mkgdAdminInit = async function () {
    const { PlaceAutocompleteElement } = await google.maps.importLibrary('places');

    ['mkgd_origin', 'mkgd_destination'].forEach(function (id) {
        const input = document.getElementById(id);
        if (!input) {
            return;
        }
        // Show only the search box. The hidden CMB2 input is what gets saved.
        const search = new PlaceAutocompleteElement();
        search.value = input.value;
        search.style.display = 'block';
        search.style.maxWidth = '400px';

        function sync() {
            input.value = search.value;
        }

        search.addEventListener('input', sync);
        search.addEventListener('gmp-select', async function (event) {
            const place = event.placePrediction.toPlace();
            await place.fetchFields({ fields: ['formattedAddress'] });
            search.value = place.formattedAddress;
            sync();
        });
        // Also covers the clear button and typed text with no suggestion picked.
        input.form.addEventListener('submit', sync, true);

        input.type = 'hidden';
        input.after(search);
    });
};
