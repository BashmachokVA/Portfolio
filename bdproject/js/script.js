// ── Navbar scroll effect ──────────────────────
const nav = document.getElementById('main-nav')
window.addEventListener('scroll', () => {
	nav.classList.toggle('scrolled', window.scrollY > 60)
})

// ── Hero background ken-burns on load ────────
window.addEventListener('load', () => {
	document.getElementById('hero-bg').classList.add('loaded')
})

// ── Scroll reveal ─────────────────────────────
const revealEls = document.querySelectorAll('.reveal')

const observer = new IntersectionObserver(
	entries => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('visible')
				observer.unobserve(entry.target)
			}
		})
	},
	{ threshold: 0.15, rootMargin: '0px 0px -60px 0px' },
)

revealEls.forEach(el => observer.observe(el))


const sections = document.querySelectorAll('.section')
const items = document.querySelectorAll('.counter-item')
const progress = document.querySelector('.counter-progress')

window.addEventListener('scroll', () => {
	let current = 0

	sections.forEach((section, index) => {
		const top = section.offsetTop
		const height = section.clientHeight

		if (scrollY >= top - height / 2) {
			current = index
		}
	})

	items.forEach(item => item.classList.remove('active'))
	items[current].classList.add('active')

	progress.style.transform = `translateY(${current * 100}%)`
})
