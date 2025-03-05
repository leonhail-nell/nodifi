@php
    $key = uniqid();
@endphp

<div id="svg-tree-{{ $key }}"></div>
<script type="application/javascript">
    (new ApexTree(document.getElementById('svg-tree-{{ $key }}'), {
        width: 800,
        direction: 'top',
        siblingSpacing: 30,
        childrenSpacing: 55,
        nodeWidth: 250,
        nodeHeight: 145,
        borderWidth: 0,
        borderStyle: 'solid',
        borderRadius: 4,
        borderColor: 'transparent',
        contentKey: 'content',
        nodeTemplate: function(content) {
            return `<div style="border: 2px solid ${content.colour};padding: 25px 10px 10px;border-radius: 4px; position: relative; min-height: 100px; height: 100%;">
                        <div style="color: ${content.textColour}; background-color: ${content.colour}; border-top-radius: 4px; position: absolute;top: 0; left: 0; right: 0; padding: 2px; text-align: center; font-size: 10px;"><strong>${content.partKindName}</strong></div>
                        <h5 class="mt-0 mb-1" style="font-size: 12;font-weight: 600;display: -webkit-box;-webkit-box-orient: vertical;-webkit-line-clamp: 3;overflow: hidden;">${content.entityName}</h5>
                        <p class="mt-0 mb-0 text-muted">${content.entityKind}</p>
                        <p class="mt-0 mb-0 text-muted">${content.text}</p>
                    </div>`
        }
    })).render({{ $data }});

    {
        const roleTree = document.querySelector('#svg-tree-{{ $key }} svg');
        const existingViewBox = roleTree.getAttribute('viewBox');
        const split = existingViewBox.split(' ');
        const maximumHeight = Math.max(400, split[3]);

        roleTree.setAttribute(
            'viewBox',
            `${split[0]} 0 ${split[2]} ${maximumHeight}`,
        );
    }
</script>
