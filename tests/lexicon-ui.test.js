const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

function createApp() {
	const elements = new Map();
	const delegated = {};
	const requests = [];
	const document = {};

	class Element {
		constructor() {
			this.attributes = {};
			this.events = {};
			this.value = '';
			this.content = '';
			this.visible = false;
		}
		ready(callback) { callback(); return this; }
		on(event, selector, callback) {
			if (callback) delegated[selector] = callback;
			else this.events[event] = selector;
			return this;
		}
		click(callback) { this.events.click = callback; return this; }
		trigger(event) {
			if (this.events[event]) this.events[event].call(this);
			if (event === 'focus') this.focused = true;
			return this;
		}
		attr(name, value) {
			if (value === undefined) return this.attributes[name];
			this.attributes[name] = value;
			return this;
		}
		prop(name, value) { return this.attr(name, value); }
		val(value) {
			if (value === undefined) return this.value;
			this.value = value;
			return this;
		}
		text(value) {
			if (value === undefined) return this.content;
			this.content = value;
			return this;
		}
		html(value) { return this.text(value); }
		empty() { this.content = ''; return this; }
		modal(action) { this.visible = action === 'show'; return this; }
		hasClass() { return false; }
	}

	function $(selector) {
		if (selector instanceof Element) return selector;
		if (!elements.has(selector)) elements.set(selector, new Element());
		return elements.get(selector);
	}
	$.ajax = function(options) {
		const request = {
			options,
			aborted: false,
			abort() {
				this.aborted = true;
				options.error({}, 'abort');
				options.complete();
			},
			resolve(data) {
				options.success(data);
				options.complete();
			},
			fail(message) {
				options.error({ responseText: message }, 'error');
				options.complete();
			},
		};
		requests.push(request);
		return request;
	};

	const source = fs.readFileSync(path.join(__dirname, '../js/app.js'), 'utf8');
	vm.runInNewContext(source, {
		$, document, URL, console, book: 1, locate: 'NULL',
		window: { location: { href: 'https://example.test/bible/index.php' } },
		bibleLegacyPage: true, initialChapter: 1,
	});

	return {
		$, requests,
		clickWord(word, number, language) {
			const link = new Element().text(word).attr('href', `getStrongs.php?num=${number}&language=${language}`);
			const event = {
				preventDefault() { this.prevented = true; },
				stopPropagation() { this.stopped = true; },
			};
			delegated['.awesome a.strongs-link'].call(link, event);
			assert.ok(event.prevented && event.stopped);
			return link;
		},
		closeModal() {
			$('#wordModal').trigger('hide.bs.modal').trigger('hidden.bs.modal');
		},
	};
}

test('a linked word opens the modal and automatically loads its lexicon', () => {
	const app = createApp();
	const link = app.clickWord('heaven', '8064', 'hebrew');
	assert.equal(app.$('#wordModal').visible, true);
	assert.equal(app.$('#wordModalTitle').text(), 'heaven');
	assert.equal(app.$('#wordModalReference').text(), "Strong's H8064");
	assert.equal(app.$('#wordModalResult').text(), 'Loading...');
	assert.equal(app.requests[0].options.url, 'https://example.test/bible/getStrongs.php?num=8064&language=hebrew&related=1');
	app.requests[0].resolve('<strong>H8064</strong>');
	assert.equal(app.$('#wordModalResult').text(), '<strong>H8064</strong>');
	assert.equal(app.$('#wordModalReference').text(), "Strong's H8064");
	app.closeModal();
	assert.equal(link.focused, true);

	app.clickWord('Jesus', '2424', 'greek');
	assert.equal(app.$('#wordModalTitle').text(), 'Jesus');
	assert.equal(app.$('#wordModalReference').text(), "Strong's G2424");
	assert.equal(app.requests[1].options.url, 'https://example.test/bible/getStrongs.php?num=2424&language=greek&related=1');
});

test('untranslated words and lookup failures are shown in the modal', () => {
	const app = createApp();
	app.clickWord('°', '9144', 'greek');
	assert.equal(app.$('#wordModalTitle').text(), 'Untranslated word (°)');
	app.requests[0].fail("Strong's entry not found");
	assert.equal(app.$('#wordModalResult').text(), "Strong's entry not found");
});

test('changing words or dismissing the modal cancels an outstanding lookup', () => {
	const app = createApp();
	app.clickWord('heaven', '8064', 'hebrew');
	app.clickWord('Jesus', '2424', 'greek');
	assert.equal(app.requests[0].aborted, true);
	assert.equal(app.$('#wordModalTitle').text(), 'Jesus');
	assert.equal(app.$('#wordModalResult').text(), 'Loading...');
	app.closeModal();
	assert.equal(app.requests[1].aborted, true);
});
