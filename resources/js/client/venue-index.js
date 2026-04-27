/**
 * Venue Index (Listing) Page JS
 */
document.addEventListener('DOMContentLoaded', () => {
    const priceRange = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    const filterForm = document.getElementById('filterForm');
    const sortSelect = document.getElementById('sortSelect');

    if (priceRange && priceDisplay) {
        priceRange.addEventListener('input', () => {
            const value = Number(priceRange.value).toLocaleString('vi-VN');
            priceDisplay.textContent = `0d - ${value}d`;
        });
    }

    if (filterForm && sortSelect) {
        sortSelect.addEventListener('change', () => {
            filterForm.submit();
        });
    }

    const gridBtn = document.getElementById('gridView');
    const listBtn = document.getElementById('listView');
    const gridContainer = document.getElementById('venueGrid');

    if (gridBtn && listBtn && gridContainer) {
        gridBtn.addEventListener('click', () => {
            gridBtn.classList.add('bg-green-600', 'text-white');
            gridBtn.classList.remove('text-slate-500');
            listBtn.classList.remove('bg-green-600', 'text-white');
            listBtn.classList.add('text-slate-500');
            gridContainer.classList.remove('flex', 'flex-col');
            gridContainer.classList.add('grid', 'grid-cols-1', 'sm:grid-cols-2', 'xl:grid-cols-3');
        });

        listBtn.addEventListener('click', () => {
            listBtn.classList.add('bg-green-600', 'text-white');
            listBtn.classList.remove('text-slate-500');
            gridBtn.classList.remove('bg-green-600', 'text-white');
            gridBtn.classList.add('text-slate-500');
            gridContainer.classList.remove('grid', 'grid-cols-1', 'sm:grid-cols-2', 'xl:grid-cols-3');
            gridContainer.classList.add('flex', 'flex-col', 'gap-4');
        });
    }
});
