document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-toggle-target]").forEach((trigger) => {
        trigger.addEventListener("click", () => {
            const target = document.querySelector(trigger.dataset.toggleTarget);
            target?.classList.toggle("hidden");
        });
    });

    document.querySelectorAll("[data-tab-target]").forEach((trigger) => {
        trigger.addEventListener("click", () => {
            const group = trigger.dataset.tabGroup;

            document.querySelectorAll(`[data-tab-panel="${group}"]`).forEach((panel) => {
                panel.classList.toggle("hidden", panel.id !== trigger.dataset.tabTarget);
            });

            document.querySelectorAll(`[data-tab-target][data-tab-group="${group}"]`).forEach((tab) => {
                const active = tab === trigger;
                tab.classList.toggle("bg-emerald-700", active);
                tab.classList.toggle("text-white", active);
                tab.classList.toggle("bg-white", !active);
                tab.classList.toggle("text-stone-700", !active);
            });
        });
    });

    document.querySelectorAll("[data-slot-button]").forEach((button) => {
        button.addEventListener("click", () => {
            document.querySelectorAll("[data-slot-button]").forEach((item) => {
                item.classList.remove("border-emerald-700", "bg-emerald-50");
            });

            button.classList.add("border-emerald-700", "bg-emerald-50");

            const target = document.querySelector("[data-selected-slot]");
            if (target) {
                target.textContent = `${button.dataset.time} - ${button.dataset.price}`;
            }
        });
    });
});
