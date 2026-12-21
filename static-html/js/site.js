/* dePaz Cabrera - small site helpers */
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

	// Consultation form: pre-select from the link (?type=family / ?type=employment / ?lang=es),
	// and show a thank-you message until a form service is connected (action="").
	var form = document.getElementById('consult-form');
	if (!form) return;
	var q = new URLSearchParams(location.search);
	if (q.get('type') && form.case_type) form.case_type.value = q.get('type');
	if (q.get('lang') === 'es' && form.language) form.language.value = 'es';
	form.addEventListener('submit', function (e) {
		if (form.getAttribute('action')) return;
		e.preventDefault();
		form.querySelector('.consult-thanks').hidden = false;
		form.querySelector('button[type=submit]').disabled = true;
	});
});
