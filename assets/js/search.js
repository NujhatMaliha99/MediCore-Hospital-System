document.addEventListener('input', function (event) {
    if (!event.target.matches('[data-table-search]')) return;
    const query = event.target.value.toLowerCase();
    const tableId = event.target.getAttribute('data-table-search');
    const rows = document.querySelectorAll(`#${tableId} tbody tr`);
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
    });
});
