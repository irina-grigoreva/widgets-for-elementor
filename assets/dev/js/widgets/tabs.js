document.addEventListener('DOMContentLoaded', () => {
	const tabs = document.querySelectorAll('[data-tab]');
	const contents = document.querySelectorAll('[data-content]');

	tabs.forEach((tab) => {
		tab.addEventListener('click', () => {
			const target = tab.dataset.tab;

			tabs.forEach((t) =>
				t.classList.remove('border-green-700', 'text-green-700'),
			);
			tab.classList.add('border-green-700', 'text-green-700');

			contents.forEach((content) => {
				if (content.dataset.content === target) {
					content.classList.remove('hidden');
				} else {
					content.classList.add('hidden');
				}
			});
		});
	});
});
