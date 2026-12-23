/* Le parole si accendono con lo scorrimento. Senza JavaScript o con movimento ridotto il testo è già acceso. */
(() => {
	if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	const gruppi = [...document.querySelectorAll('.is-style-si-accende')].map(p => {
		const nodi = [], w = document.createTreeWalker(p, NodeFilter.SHOW_TEXT);
		while (w.nextNode()) nodi.push(w.currentNode);
		nodi.forEach(n => n.replaceWith(...n.data.split(/(\s+)/).filter(Boolean).map(t => {
			if (!t.trim()) return t;
			const s = document.createElement('span');
			s.className = 'mia-parola'; s.textContent = t;
			return s;
		})));
		return {p, parole: [...p.querySelectorAll('.mia-parola')]};
	});
	if (!gruppi.length) return;
	let frame = 0;
	const segui = () => {
		frame = 0;
		gruppi.forEach(({p, parole}) => {
			const r = p.getBoundingClientRect(), k = Math.min(1, Math.max(0, (innerHeight * .82 - r.top) / (r.height + innerHeight * .22)));
			parole.forEach((s, i) => s.classList.toggle('accesa', i < k * parole.length));
		});
	};
	const prenota = () => { if (!frame) frame = requestAnimationFrame(segui); };
	addEventListener('scroll', prenota, {passive: true});
	addEventListener('resize', prenota, {passive: true});
	segui();
})();
