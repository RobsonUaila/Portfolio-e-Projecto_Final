document.addEventListener('DOMContentLoaded', function () {
	const buttons = document.querySelectorAll('.collapse-btn');

	buttons.forEach(btn => {
		const targetId = btn.getAttribute('data-target');
		const content = document.getElementById(targetId);
		if (!content) return;

		
		content.style.maxHeight = '0px';
		content.classList.add('collapsed');

		btn.addEventListener('click', () => {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			if (expanded) {
				
				content.style.maxHeight = '0px';
				content.classList.add('collapsed');
				btn.setAttribute('aria-expanded', 'false');
				
				btn.textContent = btn.textContent.replace('Ocultar', 'Mostrar');
			} else {
				
				content.style.maxHeight = content.scrollHeight + 'px';
				content.classList.remove('collapsed');
				btn.setAttribute('aria-expanded', 'true');
				btn.textContent = btn.textContent.replace('Mostrar', 'Ocultar');
			}
		});
	});

	
	window.addEventListener('resize', () => {
		document.querySelectorAll('.collapse-content').forEach(c => {
			const btn = document.querySelector(`[data-target="${c.id}"]`);
			if (btn && btn.getAttribute('aria-expanded') === 'true') {
				c.style.maxHeight = c.scrollHeight + 'px';
			}
		});
	});
});
