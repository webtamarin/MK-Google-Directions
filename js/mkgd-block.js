/* Editor side of the mkgd/map block. Rendering happens in PHP. */
(function (blocks, element, components, blockEditor, data, coreData, i18n) {
    const el = element.createElement;
    const __ = i18n.__;

    blocks.registerBlockType('mkgd/map', {
        apiVersion: 3,
        title: __('MK Google Directions', 'mkgd'),
        icon: 'location-alt',
        category: 'widgets',
        attributes: { mapId: { type: 'number', default: 0 } },
        edit: function (props) {
            const maps = data.useSelect(function (select) {
                return select(coreData.store).getEntityRecords('postType', 'mkgd', { per_page: 100 });
            }, []);
            const options = [{ label: __('Select a map', 'mkgd'), value: 0 }].concat(
                (maps || []).map(function (map) {
                    return { label: map.title.rendered || '#' + map.id, value: map.id };
                })
            );

            return el('div', blockEditor.useBlockProps(),
                el(components.Placeholder, { icon: 'location-alt', label: __('MK Google Directions', 'mkgd') },
                    el(components.SelectControl, {
                        label: __('Map', 'mkgd'),
                        value: props.attributes.mapId,
                        options: options,
                        onChange: function (value) {
                            props.setAttributes({ mapId: parseInt(value, 10) });
                        }
                    })
                )
            );
        },
        save: function () {
            return null;
        }
    });
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.blockEditor, window.wp.data, window.wp.coreData, window.wp.i18n);
