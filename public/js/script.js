// Potvrdenie pred zmazaním záznamu (prevzaté z dokumentácie frameworku Vaííčko, článok Spracovanie formulárov)
// Pri odoslaní formulára s atribútom data-confirm sa zobrazí otázka. Ak používateľ klikne na „Zrušiť“, formulár sa neodošle.
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !confirm(message)) {
        event.preventDefault();
    }
});
