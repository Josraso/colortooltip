document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.input-color').forEach((input) => {

        let label = input.parentNode.querySelector('span .sr-only');
        let text = label ? label.innerText : '';

        let tooltip = document.createElement('div');
        tooltip.className = 'color-tooltip-custom';
        tooltip.innerText = text;
        document.body.appendChild(tooltip);

        const moveTooltip = (e) => {
            tooltip.style.left = e.pageX + 'px';
            tooltip.style.top = e.pageY + 'px';
        };

        input.parentNode.addEventListener('mouseenter', (e) => {
            tooltip.style.display = 'block';
            moveTooltip(e);
        });

        input.parentNode.addEventListener('mousemove', moveTooltip);

        input.parentNode.addEventListener('mouseleave', () => {
            tooltip.style.display = 'none';
        });

        input.addEventListener('click', (e) => {
            tooltip.style.display = 'block';
            moveTooltip(e);
            setTimeout(() => tooltip.style.display = 'none', 700);
        });

    });

});
