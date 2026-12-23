/* Sul computer la barra del menu lascia spazio ai contatti quando arriva il piè di pagina. */
(() => {
	const barra = document.querySelector('.mia-barra'), piede = document.querySelector('footer.wp-block-template-part');
	if (!barra || !piede) return;
	const segui = () => barra.classList.toggle('via', piede.getBoundingClientRect().top < 90);
	addEventListener('scroll', segui, {passive: true});
	segui();
})();
