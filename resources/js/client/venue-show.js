/**
 * Venue Detail Page JS
 */
document.addEventListener('DOMContentLoaded', () => {
    const slots = document.querySelectorAll('[data-slot-button]');
    const selectedContainer = document.getElementById('selectedSlots');
    const subtotalEl = document.getElementById('subtotal');
    const totalEl = document.getElementById('totalPrice');

    if (!slots.length || !selectedContainer || !subtotalEl || !totalEl) {
        return;
    }

    slots.forEach((slot) => {
        slot.addEventListener('click', () => {
            if (slot.disabled) {
                return;
            }

            slots.forEach((item) => item.classList.remove('time-slot-selected'));
            slot.classList.add('time-slot-selected');

            const time = slot.dataset.time ?? slot.querySelector('div:first-child')?.textContent ?? '';
            const price = Number.parseInt(slot.dataset.price ?? '150000', 10);

            selectedContainer.innerHTML = `
                <div class="flex justify-between items-center text-slate-800 font-medium">
                    <span>Khung gio: ${time}</span>
                    <span class="text-green-600">${price.toLocaleString('vi-VN')}d</span>
                </div>
            `;

            subtotalEl.textContent = `${price.toLocaleString('vi-VN')}d`;
            totalEl.textContent = `${price.toLocaleString('vi-VN')}d`;
        });
    });
});
