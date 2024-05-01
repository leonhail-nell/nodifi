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
     * Modifies the viewbox of all roletree SVGs to be the same viewBox settings as the largest instance
     * of a roletree.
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

        window.addEventListener('DOMContentLoaded', () => {
            const viewBoxes = Array.from(document.querySelectorAll('#apexTreeWrapper svg'))
                .map(svg => ({
                    instance: svg,
                    viewBox: svg.getAttribute('viewBox')
                }));

            const largestInstance = findLargestInstance(viewBoxes);

            if(largestInstance !== null) {
                roleTree.setAttribute('viewBox', largestInstance.getAttribute('viewBox'))
            }
        });

        const findLargestInstance = (viewBoxes) => {
            let largest = 0;
            let instance = null;

            viewBoxes.forEach((viewBox) => {
                const largeness = viewBox
                    .viewBox
                    .split(' ')
                    .map(parseFloat)
                    // Sum all numbers in a `viewBox` specification to compute the "largeness"
                    .reduce((a, v) => a + v, 0)

                // Compare against previous "largeness" values
                if(largeness >= largest) {
                    largest = largeness
                    instance = viewBox.instance
                }
            })

            return instance
        }
    }
</script>
