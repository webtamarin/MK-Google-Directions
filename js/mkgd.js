/* Front-end maps using the Routes API and Places API (New). */
window.mkgdInit = async function () {
    const [{ Map }, { Route }, { PlaceAutocompleteElement }] = await Promise.all(
        ['maps', 'routes', 'places', 'marker'].map(function (name) {
            return google.maps.importLibrary(name);
        })
    );

    // Swap a visible text input for Google's autocomplete, keeping id and value.
    function autocomplete(input) {
        if (input.type !== 'text') {
            return input;
        }
        const element = new PlaceAutocompleteElement();
        element.id = input.id;
        element.className = input.className;
        element.value = input.value;
        input.replaceWith(element);
        return element;
    }

    document.querySelectorAll('.mkgd-wrap').forEach(function (wrap) {
        const summary = wrap.querySelector('.mkgd-summary');
        const panel = wrap.querySelector('.mkgdDirections');
        const button = wrap.querySelector('.mkgd-route');
        const origin = autocomplete(wrap.querySelector('.mkgd-origin'));
        const destination = autocomplete(wrap.querySelector('.mkgd-destination'));
        const unitSystem = wrap.dataset.unit === 'imperial'
            ? google.maps.UnitSystem.IMPERIAL
            : google.maps.UnitSystem.METRIC;
        const map = new Map(wrap.querySelector('.mkgdMap'), {
            zoom: 7,
            center: { lat: 18.975, lng: 72.8258 },
            mapId: wrap.dataset.mapId
        });
        let lines = [];
        let markers = [];
        let latest = 0;

        function clear() {
            lines.forEach(function (line) { line.setMap(null); });
            markers.forEach(function (marker) { marker.map = null; });
            lines = [];
            markers = [];
            panel.textContent = '';
            summary.textContent = '';
        }

        function listSteps(route) {
            (route.warnings || []).forEach(function (warning) {
                const note = document.createElement('p');
                note.textContent = warning;
                panel.append(note);
            });
            const list = document.createElement('ol');
            route.legs.forEach(function (leg) {
                leg.steps.forEach(function (step) {
                    const item = document.createElement('li');
                    const distance = step.localizedValues && step.localizedValues.distance;
                    item.textContent = (step.instructions || '') + (distance ? ' (' + distance + ')' : '');
                    list.append(item);
                });
            });
            panel.append(list);
        }

        async function getRoute() {
            const from = (origin.value || '').trim();
            const to = (destination.value || '').trim();
            if (!from || !to) {
                return;
            }
            const current = ++latest;
            clear();

            try {
                const { routes } = await Route.computeRoutes({
                    origin: from,
                    destination: to,
                    travelMode: 'DRIVING',
                    units: unitSystem,
                    fields: ['path', 'legs', 'viewport', 'localizedValues', 'warnings']
                });
                if (current !== latest) {
                    return; // A newer request replaced this one.
                }
                if (!routes || !routes.length) {
                    throw new Error('No route found');
                }
                const route = routes[0];

                summary.textContent = summary.dataset.distance + ' ' + route.localizedValues.distance +
                    ' | ' + summary.dataset.duration + ' ' + route.localizedValues.duration;
                listSteps(route);

                lines = route.createPolylines();
                lines.forEach(function (line) { line.setMap(map); });
                map.fitBounds(route.viewport);

                const created = await route.createWaypointAdvancedMarkers();
                if (current === latest) {
                    markers = created;
                    markers.forEach(function (marker) { marker.map = map; });
                }
            } catch (error) {
                console.error('MKGD:', error);
                if (current === latest) {
                    summary.textContent = summary.dataset.error;
                }
            }
        }

        if (button) {
            button.addEventListener('click', getRoute);
        }
        getRoute();
    });
};
