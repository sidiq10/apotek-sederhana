<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('AI Chatbot Apotek') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div id="chat-container" class="h-96 overflow-y-auto border border-gray-300 rounded-lg p-4 mb-4 bg-gray-50">
                        <div class="message bot-message mb-4">
                            <div class="flex items-start">
                                <div class="bg-blue-500 text-white rounded-lg px-4 py-2 max-w-xs">
                                    <strong>Apotek Bot:</strong><br>
                                    Halo! Saya adalah asisten AI Apotek Online. Saya bisa membantu Anda dengan rekomendasi obat OTC, status pesanan, panduan upload resep, dan FAQ. Apa yang bisa saya bantu hari ini?
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="chat-form" class="flex">
                        <input type="text" id="message-input" class="flex-1 border border-gray-300 rounded-l-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ketik pesan Anda di sini..." required>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-r-lg">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatForm = document.getElementById('chat-form');
            const messageInput = document.getElementById('message-input');
            const chatContainer = document.getElementById('chat-container');

            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const message = messageInput.value.trim();
                if (message === '') return;

                // Add user message
                addMessage('user', message);
                messageInput.value = '';

                // Send to server
                fetch('/chatbot/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ message: message })
                })
                .then(response => response.json())
                .then(data => {
                    addMessage('bot', data.response);
                })
                .catch(error => {
                    console.error('Error:', error);
                    addMessage('bot', 'Maaf, terjadi kesalahan. Silakan coba lagi.');
                });
            });

            function addMessage(sender, message) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${sender}-message mb-4`;

                const flexDiv = document.createElement('div');
                flexDiv.className = 'flex items-start';

                const bubbleDiv = document.createElement('div');
                bubbleDiv.className = sender === 'user' ? 'bg-green-500 text-white rounded-lg px-4 py-2 max-w-xs ml-auto' : 'bg-blue-500 text-white rounded-lg px-4 py-2 max-w-xs';

                if (sender === 'bot') {
                    const strong = document.createElement('strong');
                    strong.textContent = 'Apotek Bot:';
                    bubbleDiv.appendChild(strong);
                    bubbleDiv.appendChild(document.createElement('br'));
                }

                bubbleDiv.innerHTML += message;

                flexDiv.appendChild(bubbleDiv);
                messageDiv.appendChild(flexDiv);
                chatContainer.appendChild(messageDiv);

                // Scroll to bottom
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
    </script>
</x-app-layout>
