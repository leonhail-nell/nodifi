@php
    $key = uniqid();
@endphp

<div id="svg-tree-{{ $key }}"></div>
<script type="application/javascript">
    (new ApexTree(document.getElementById('svg-tree-{{ $key }}'), {
        width: 1000,
        height: 400,
        direction: 'top',
        siblingSpacing: 30,
        childrenSpacing: 20,
        nodeWidth: 200,
        nodeHeight: 110,
        borderWidth: 2,
        borderStyle: 'solid',
        borderRadius: 4,
        borderColor: '#327e73',
        contentKey: 'content',
        nodeTemplate: function(content) {
            return `<div style="border-top-left-radius: 4px; border-bottom-left-radius: 4px; padding: 5px;">
                        <h3>${content.header}</h3>
                        <p><strong>${content.subheading}</strong></p>
                        <p>${content.text}</p>
                    </div>`
        }
    })).render({{ $data }});

    /**
     * Modifies the viewbox to zoom out a little bit as by default ApexTree zooms in too far and can cut
     * off the bottom of the lower nodes
     */
    {
        const roleTree = document.querySelector('#svg-tree-{{ $key }} svg');
        const existingViewBox = roleTree.getAttribute('viewBox');
        const split = existingViewBox.split(' ');

        const minX = split[0];
        const minY = split[1];
        const width = parseInt(split[2]) + 40;
        const height = parseInt(split[3]) + 40;

        roleTree.setAttribute('viewBox', `${minX} ${minY} ${width} ${height}`)
    }

</script>
