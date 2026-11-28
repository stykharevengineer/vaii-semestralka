const RATING_LABELS = {
    1: 'Slabé',
    2: 'Priemerné',
    3: 'Dobré',
    4: 'Veľmi dobré',
    5: 'Výborné',
};

class StarRating {
    constructor(fieldset) {
        this.inputs = Array.from(fieldset.querySelectorAll('input[type="radio"]'));
        this.labels = this.inputs.map((input) => input.closest('label'));
        this.caption = document.createElement('p');
        this.caption.className = 'rating-caption muted';
        fieldset.after(this.caption);
        fieldset.classList.add('star-rating');

        this.labels.forEach((label, index) => {
            label.addEventListener('mouseenter', () => this.paint(index + 1));
            label.addEventListener('mouseleave', () => this.paint(this.getSelected()));
        });
        this.inputs.forEach((input) => {
            input.addEventListener('change', () => this.paint(this.getSelected()));
        });

        this.paint(this.getSelected());
    }

    getSelected() {
        const checked = this.inputs.find((input) => input.checked);
        return checked ? Number(checked.value) : 0;
    }

    paint(value) {
        this.labels.forEach((label, index) => {
            label.classList.toggle('active', index < value);
        });
        this.caption.textContent = value > 0
            ? `${value}/5 – ${RATING_LABELS[value]}`
            : 'Kliknite na počet hviezdičiek';
    }
}

class CharacterCounter {
    constructor(textarea) {
        this.textarea = textarea;
        this.min = Number(textarea.getAttribute('minlength')) || 0;
        this.max = Number(textarea.getAttribute('maxlength'));
        this.output = document.createElement('p');
        this.output.className = 'char-count muted';
        textarea.after(this.output);

        textarea.addEventListener('input', () => this.update());
        this.update();
    }

    update() {
        const length = this.textarea.value.length;
        this.output.textContent = `${length} / ${this.max}`;

        const tooShort = length > 0 && length < this.min;
        this.output.classList.toggle('char-count-warning', tooShort || length > this.max * 0.9);
        if (tooShort) {
            const missing = this.min - length;
            const word = missing === 1 ? 'znak' : (missing <= 4 ? 'znaky' : 'znakov');
            this.output.textContent += ` (ešte aspoň ${missing} ${word})`;
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.rating-input').forEach((fieldset) => new StarRating(fieldset));
    document.querySelectorAll('textarea[maxlength]').forEach((textarea) => new CharacterCounter(textarea));
});
