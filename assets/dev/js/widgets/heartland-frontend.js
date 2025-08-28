document.addEventListener('DOMContentLoaded', () => {
	// FAQ toggle
	document.querySelectorAll('.faq-question').forEach((question) => {
		if (question) {
			question.addEventListener('click', () => {
				const parent = question.parentElement;
				const answer = parent.querySelector('.faq-answer');
				const icon = question.querySelector('.icon');

				if (answer && icon) {
					question.classList.toggle('active');
					answer.classList.toggle('active');
					icon.textContent = question.classList.contains('active') ? '-' : '+';
				}
			});
		}
	});
});
