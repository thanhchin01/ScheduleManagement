export function initChatPage() {
    const messageArea = document.getElementById('messageArea');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.querySelector('[data-chat-send]');

    if (!messageArea || !messageInput || !sendButton) {
        return;
    }

    const sendMessage = () => {
        const message = messageInput.value.trim();

        if (!message) {
            return;
        }

        const wrapper = document.createElement('div');
        wrapper.className = 'flex flex-col items-end max-w-[75%] ml-auto';
        wrapper.innerHTML = `
            <div class="chat-bubble-sent"></div>
            <div class="text-[10px] text-slate-400 mt-1"></div>
        `;

        wrapper.querySelector('.chat-bubble-sent').textContent = message;
        wrapper.querySelector('.text-[10px]').textContent = new Date().toLocaleTimeString('vi-VN', {
            hour: '2-digit',
            minute: '2-digit',
        });

        messageArea.appendChild(wrapper);
        messageArea.scrollTop = messageArea.scrollHeight;
        messageInput.value = '';
    };

    sendButton.addEventListener('click', sendMessage);
    messageInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
        }
    });
}
