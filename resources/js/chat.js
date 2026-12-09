window.sendMessage = function (chatId, form) {
    const data = new FormData(form);

    let message = data.get('message') || '';
    let cleanedMessage = message.replace(/(?:\s*<br\s*\/?>)*\s*$/, '');
    data.set('message', cleanedMessage);

    let button = document.getElementById('send_button');

    if (!data.get('message') && !data.get('files[]').size && !data.get('images[]').size)
        return window.pushToastAlert(__('Enter a message or attach files'), 'error');

    button.classList.add('loading');
    button.disabled = true;

    axios.post('/chat/' + chatId + '/send', data, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    }).catch(e => {
        if (e.response.status === 419) {
            pushToastAlert('Your session has expired. Please refresh the page.', "error")
        } else window.pushToastAlert(__('Network error. Please try again'), 'error');

        button.classList.remove('loading');
        button.disabled = false;
    }).then(r => {
        if (r.data.success) {
            const container = document.getElementById('chat-messages');
            let date = new Date().toLocaleDateString(window.locale, {
                month: "short",
                day: "numeric",
                hour: "numeric",
                minute: "numeric",
            });
            let messageElement = ``;

            if (data.get('message')) messageElement = messageElement + `<div class="flex justify-end">
        <div
            class="flex flex-col w-full max-w-100 leading-1.5 px-3 py-2 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-b-2xl ml-6 rounded-tl-xl">
            <div class="flex items-center space-x-2 mb-2">
                <span class="text-xs text-slate-500">${date}</span>
            </div>

            <p class="text-sm text-slate-800 dark:text-slate-200 whitespace-pre-line">${data.get('message')}</p>
            </div>
        </div>`;

            if (data.get('images[]').size) {
                messageElement = messageElement + `<div class="flex justify-end">
            <div class="flex flex-col w-full max-w-100 leading-1.5 px-3 py-2 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-b-2xl ml-6 rounded-tl-xl">
                <div class="flex items-center space-x-2 mb-2">
                    <span class="text-xs text-slate-500">${date}</span>
                </div>
                <div class="grid gap-2 ${data.getAll('images[]').length > 1 ? data.getAll('images[]').length > 4 ? 'grid-cols-3' : 'grid-cols-2' : 'grid-cols-1'}">`;

                for (let image of data.getAll('images[]')) {
                    messageElement = messageElement + `<img src="${URL.createObjectURL(image)}" class="rounded-2xl" />`;
                }

                messageElement = messageElement + `</div></div></div>`;
            }

            if (data.get('files[]').size) {
                messageElement = messageElement + `<div class="flex justify-end">
            <div class="flex flex-col w-full max-w-100 leading-1.5 px-3 py-2 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 rounded-b-2xl ml-6 rounded-tl-xl">
                <div class="flex items-center space-x-2 mb-2">
                    <span class="text-xs text-slate-500">${date}</span>
                </div>
                <div class="space-y-2">`;

                for (let file of data.getAll('files[]')) {
                    messageElement = messageElement + `<div class="bg-slate-100 dark:bg-slate-950 p-3 rounded-2xl">
            <div class="flex items-center">
                <div class="rounded-2xl overflow-hidden min-w-14 w-14 h-14 mr-4 bg-white/40 dark:bg-slate-900/40 border border-slate-300 dark:border-slate-700 flex items-center justify-center">
                    <svg class="w-7 h-7 text-slate-500" aria-hidden="true" fill="none" viewBox="0 0 16 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 17V2a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h12M5 15V1m8 18v-4">
                        </path>
                    </svg>
                </div>

                <div>
                    <div class="text-slate-800 dark:text-slate-200 font-semibold mb-1">${file.name}</div>

                    <div class="flex h-4"></div>
                </div>
            </div>
        </div>`;
                }

                messageElement = messageElement + `</div></div></div>`;
            }

            container.insertAdjacentHTML('beforeend', messageElement);

            container.scrollTo(0, container.scrollHeight);

            const component = Alpine.$data(form);
            component.text = '';
            const file = form.querySelector('#input-file-chat');
            file.value = null;
            file.dispatchEvent(new Event('change'));
            const image = form.querySelector('#input-image-chat');
            image.value = null;
            image.dispatchEvent(new Event('change'));
        }

        button.classList.remove('loading');
        button.disabled = false;
    });

    return;
}