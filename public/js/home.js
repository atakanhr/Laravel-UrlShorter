const copy = document.getElementById('copy');

copy?.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(document.querySelector('.result a').href);
        copy.textContent = 'Copied';
    } catch {
        // The clipboard API needs HTTPS or localhost; select the link instead.
        getSelection().selectAllChildren(document.querySelector('.result a'));
        copy.textContent = 'Press Ctrl+C';
    }
    setTimeout(() => { copy.textContent = 'Copy'; }, 2000);
});
