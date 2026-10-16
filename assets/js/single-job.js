/**
 * Single job: hide the mobile apply bar while the apply form is on screen.
 */
(function () {
	var bar = document.querySelector('.apply-bar');
	var card = document.getElementById('apply');
	if (!bar || !card || !('IntersectionObserver' in window)) {
		return;
	}
	new IntersectionObserver(function (entries) {
		bar.classList.toggle('is-hidden', entries[0].isIntersecting);
	}).observe(card);
})();
