<!-- Tombol chat -->
<button id="chatbot-toggle-btn" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 bg-orange-600 text-white w-14 h-14 rounded-full shadow-[0_10px_25px_rgba(249,115,22,0.4)] flex items-center justify-center hover:bg-orange-700 hover:scale-110 transition-transform duration-300 focus:outline-none">
    <i class="fa-solid fa-robot text-2xl"></i>
    
    <span class="absolute top-0 right-0 flex h-3.5 w-3.5">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-green-500 border-2 border-white"></span>
    </span>
</button>

<!-- Jendela chat -->
<div id="chatbot-window" class="fixed bottom-20 right-4 sm:bottom-24 sm:right-6 z-50 w-[calc(100vw-2rem)] sm:w-[340px] bg-white rounded-2xl shadow-[0_5px_40px_rgba(0,0,0,0.15)] border border-gray-100 overflow-hidden flex-col transition-all duration-300 transform scale-95 opacity-0 pointer-events-none translate-y-4" style="height: 450px; max-height: calc(100vh - 100px); display: flex;">
    
    <div class="bg-orange-600 p-3.5 sm:p-4 flex items-center justify-between shadow-sm relative z-10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-orange-600 shadow-sm shrink-0">
                <i class="fa-solid fa-robot text-lg"></i>
            </div>
            <div>
                <h3 class="text-white font-bold text-sm tracking-wide leading-tight" style="font-family:'Poppins',sans-serif;">Asisten Toko Mitra</h3>
                <p class="text-orange-100 text-[10px] flex items-center gap-1.5 font-medium mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 inline-block animate-pulse"></span> Online
                </p>
            </div>
        </div>
        <div class="flex items-center gap-1">
            <button id="chatbot-clear-btn" title="Hapus Riwayat Chat" class="text-orange-200 hover:text-white transition-colors w-8 h-8 flex items-center justify-center rounded-full hover:bg-orange-700 focus:outline-none">
                <i class="fa-solid fa-trash-can text-sm"></i>
            </button>
            <button id="chatbot-close-btn" class="text-orange-200 hover:text-white transition-colors w-8 h-8 flex items-center justify-center rounded-full hover:bg-orange-700 focus:outline-none">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
    </div>

    <div id="chatbot-messages" class="flex-1 p-4 overflow-y-auto bg-gray-50 flex flex-col gap-3 scroll-smooth" style="scrollbar-width: thin;">
        <div class="flex gap-2 w-full">
            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0 text-sm mt-1">
                <i class="fa-solid fa-robot"></i>
            </div>
            <div class="bg-white border border-gray-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-sm text-gray-700 leading-relaxed max-w-[85%]">
                Halo! 👋 Saya asisten virtual Toko Mitra Sidoarjo.<br><br>Ada yang bisa saya bantu terkait produk oleh-oleh atau informasi toko kami?
            </div>
        </div>
    </div>

    <div class="p-3 bg-white border-t border-gray-100">
        <form id="chatbot-form" class="flex items-end gap-2 bg-gray-50 border border-gray-200 rounded-xl p-1.5 focus-within:ring-2 focus-within:ring-orange-500 focus-within:border-orange-500 transition-all">
            <textarea id="chatbot-input" rows="1" placeholder="Ketik pesan..." class="flex-1 bg-transparent border-none text-gray-700 text-sm py-2 px-2 focus:ring-0 resize-none overflow-y-auto" style="min-height: 36px; max-height: 100px; outline: none; box-shadow: none;"></textarea>
            
            <button type="submit" id="chatbot-send-btn" class="shrink-0 w-9 h-9 flex items-center justify-center bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none">
                <i class="fa-solid fa-paper-plane text-sm -ml-0.5 mt-0.5"></i>
            </button>
        </form>
        <div class="text-center mt-2.5 pb-0.5">
            <p class="text-[9px] text-gray-400 font-medium">⚡ Didukung oleh Gemini AI</p>
        </div>
    </div>
</div>

<style>
/* Styling tambahan untuk format text AI */
.chatbot-content strong { color: #ea580c; font-weight: 700; }
.chatbot-content ul { list-style-type: disc; margin-left: 1.2rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
.chatbot-content li { margin-bottom: 0.25rem; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('chatbot-toggle-btn');
    const closeBtn = document.getElementById('chatbot-close-btn');
    const clearBtn = document.getElementById('chatbot-clear-btn');
    const chatWindow = document.getElementById('chatbot-window');
    const chatForm = document.getElementById('chatbot-form');
    const chatInput = document.getElementById('chatbot-input');
    const messagesContainer = document.getElementById('chatbot-messages');
    const sendBtn = document.getElementById('chatbot-send-btn');

    let isChatOpen = false;

    // 1. Fungsi Buka Tutup Chat
    function toggleChat() {
        isChatOpen = !isChatOpen;
        if (isChatOpen) {
            chatWindow.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4', 'scale-95');
            chatInput.focus();
        } else {
            chatWindow.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4', 'scale-95');
        }
    }

    toggleBtn.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    // 1.5. Fungsi hapus riwayat chat
    clearBtn.addEventListener('click', async function() {
        if (confirm('Apakah Kakak yakin ingin menghapus riwayat obrolan ini?')) {
            try {
                const response = await fetch("<?php echo e(route('chatbot.clear')); ?>", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>",
                        'Content-Type': 'application/json'
                    }
                });
                if (response.ok) {
                    messagesContainer.innerHTML = `
                        <div class="flex gap-2 w-full">
                            <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0 text-sm mt-1 shadow-sm border border-orange-200">
                                <i class="fa-solid fa-robot"></i>
                            </div>
                            <div class="bg-white border border-gray-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-sm text-gray-700 leading-relaxed max-w-[85%]">
                                Halo! 👋 Saya asisten virtual Toko Mitra Sidoarjo.<br><br>Ada yang bisa saya bantu terkait produk oleh-oleh atau informasi toko kami?
                            </div>
                        </div>
                    `;
                }
            } catch (error) {
                console.error("Gagal menghapus riwayat chat:", error);
            }
        }
    });

    // 2. Auto resize textarea
    chatInput.addEventListener('input', function() {
        this.style.height = '36px'; // Reset height
        let newHeight = Math.min(this.scrollHeight, 100);
        this.style.height = newHeight + 'px';
        
        if(this.value.trim().length > 0) {
            sendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            sendBtn.disabled = false;
        } else {
            sendBtn.classList.add('opacity-50', 'cursor-not-allowed');
            sendBtn.disabled = true;
        }
    });

    // 3. Tekan 'Enter' untuk mengirim
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            if(!sendBtn.disabled) chatForm.dispatchEvent(new Event('submit'));
        }
    });

    // 4. Proses Pengiriman
    chatForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        
        const message = chatInput.value.trim();
        if (!message) return;

        appendUserMessage(message);
        
        chatInput.value = '';
        chatInput.style.height = '36px';
        sendBtn.disabled = true;
        sendBtn.classList.add('opacity-50', 'cursor-not-allowed');

        const typingId = appendTypingIndicator();
        scrollToBottom();

        try {
            const response = await fetch("<?php echo e(route('chatbot.chat')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "<?php echo e(csrf_token()); ?>"
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            
            document.getElementById(typingId).remove();

            if (response.ok) {
                appendBotMessage(formatMarkdown(data.reply));
            } else {
                appendBotMessage("Mohon maaf, terjadi kesalahan: " + (data.error || 'Server error.'));
            }
        } catch (error) {
            document.getElementById(typingId).remove();
            appendBotMessage("Maaf, gagal terhubung ke server. Periksa koneksi internet Anda.");
        }
        
        scrollToBottom();
    });

    function appendUserMessage(text) {
        const msgHtml = `
            <div class="flex gap-2 w-full justify-end mb-1">
                <div class="bg-orange-600 border border-orange-700 p-3 rounded-2xl rounded-tr-sm shadow-md text-sm text-white leading-relaxed max-w-[85%] break-words">
                    ${escapeHtml(text)}
                </div>
            </div>
        `;
        messagesContainer.insertAdjacentHTML('beforeend', msgHtml);
    }

    function appendBotMessage(htmlText) {
        const msgHtml = `
            <div class="flex gap-2 w-full mb-1">
                <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0 text-sm mt-1 shadow-sm border border-orange-200">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="bg-white border border-gray-100 p-3 rounded-2xl rounded-tl-sm shadow-sm text-sm text-gray-700 leading-relaxed max-w-[85%] chatbot-content">
                    ${htmlText}
                </div>
            </div>
        `;
        messagesContainer.insertAdjacentHTML('beforeend', msgHtml);
    }

    function appendTypingIndicator() {
        const id = 'typing-' + Date.now();
        const typingHtml = `
            <div id="${id}" class="flex gap-2 w-full mb-1">
                <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0 text-sm mt-1">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <div class="bg-white border border-gray-100 px-4 py-3 rounded-2xl rounded-tl-sm shadow-sm flex items-center gap-1 h-10">
                    <div class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
                    <div class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-bounce" style="animation-delay: 0.15s;"></div>
                    <div class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-bounce" style="animation-delay: 0.3s;"></div>
                </div>
            </div>
        `;
        messagesContainer.insertAdjacentHTML('beforeend', typingHtml);
        return id;
    }

    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function formatMarkdown(text) {
        let formatted = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        formatted = formatted.replace(/\*(.*?)\*/g, '<em>$1</em>');
        formatted = formatted.replace(/\n/g, '<br>');
        return formatted;
    }
});
</script>
<?php /**PATH D:\lomba\OlehOlehSidoarjo\resources\views/components/chatbot.blade.php ENDPATH**/ ?>