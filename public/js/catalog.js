function normalizeText(text) {
    return text.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
}

function getPluralLabel(count) {
    if (count === 1) {
        return 'platňa';
    }
    if (count >= 2 && count <= 4) {
        return 'platne';
    }
    return 'platní';
}

class RecordCatalog {
    constructor(table, toolbar) {
        this.tbody = table.querySelector('tbody');
        this.searchInput = toolbar.querySelector('#catalog-search');
        this.genreSelect = toolbar.querySelector('#catalog-genre');
        this.sortSelect = toolbar.querySelector('#catalog-sort');
        this.resetButton = toolbar.querySelector('#catalog-reset');
        this.countLabel = toolbar.querySelector('#catalog-count');
        this.columnCount = table.querySelectorAll('thead th').length;

        this.records = Array.from(this.tbody.rows).map((row) => ({
            row: row,
            title: row.dataset.title,
            artist: row.dataset.artist,
            genre: row.dataset.genre,
            year: Number(row.dataset.year),
            reviews: Number(row.dataset.reviews),
        }));

        this.emptyRow = this.createEmptyRow();
        this.fillGenreOptions();
        this.bindEvents();
        this.update();
    }

    createEmptyRow() {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = this.columnCount;
        cell.className = 'no-results';
        cell.textContent = 'Žiadna platňa nezodpovedá zadaným filtrom.';
        row.appendChild(cell);
        return row;
    }

    fillGenreOptions() {
        const genres = [...new Set(this.records.map((record) => record.genre))];
        genres.sort((a, b) => a.localeCompare(b, 'sk'));

        for (const genre of genres) {
            const option = document.createElement('option');
            option.value = genre;
            option.textContent = genre;
            this.genreSelect.appendChild(option);
        }
    }

    bindEvents() {
        this.searchInput.addEventListener('input', () => this.update());
        this.genreSelect.addEventListener('change', () => this.update());
        this.sortSelect.addEventListener('change', () => this.update());
        this.resetButton.addEventListener('click', () => this.reset());
    }

    reset() {
        this.searchInput.value = '';
        this.genreSelect.value = '';
        this.sortSelect.value = 'title-asc';
        this.update();
        this.searchInput.focus();
    }

    getFilteredRecords() {
        const query = normalizeText(this.searchInput.value.trim());
        const genre = this.genreSelect.value;

        return this.records.filter((record) => {
            const matchesGenre = genre === '' || record.genre === genre;
            const matchesQuery = query === ''
                || normalizeText(record.title).includes(query)
                || normalizeText(record.artist).includes(query);
            return matchesGenre && matchesQuery;
        });
    }

    sortRecords(records) {
        const [key, direction] = this.sortSelect.value.split('-');
        const factor = direction === 'asc' ? 1 : -1;

        return [...records].sort((a, b) => {
            if (typeof a[key] === 'number') {
                return (a[key] - b[key]) * factor;
            }
            return a[key].localeCompare(b[key], 'sk') * factor;
        });
    }

    update() {
        const visible = this.sortRecords(this.getFilteredRecords());
        this.render(visible);
    }

    render(visible) {
        const query = this.searchInput.value.trim();

        for (const record of this.records) {
            record.row.hidden = !visible.includes(record);
            this.highlight(record.row.querySelector('[data-field="title"]'), record.title, query);
            this.highlight(record.row.querySelector('[data-field="artist"]'), record.artist, query);
        }
        for (const record of visible) {
            this.tbody.appendChild(record.row);
        }

        if (visible.length === 0) {
            this.tbody.appendChild(this.emptyRow);
        } else {
            this.emptyRow.remove();
        }

        const total = this.records.length;
        this.countLabel.textContent = `Zobrazené: ${visible.length} z ${total} ${getPluralLabel(total)}`;
    }

    highlight(element, text, query) {
        element.textContent = '';
        const start = query === '' ? -1 : normalizeText(text).indexOf(normalizeText(query));

        if (start === -1) {
            element.textContent = text;
            return;
        }

        const end = start + query.length;
        const mark = document.createElement('mark');
        mark.textContent = text.slice(start, end);
        element.append(text.slice(0, start), mark, text.slice(end));
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const table = document.getElementById('catalog-table');
    const toolbar = document.getElementById('catalog-toolbar');

    if (table && toolbar) {
        new RecordCatalog(table, toolbar);
    }
});
