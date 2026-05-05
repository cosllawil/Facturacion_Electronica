<div class="flex-1 flex flex-col h-screen max-h-screen  overflow-hidden" x-data="ariaChat()">
    <!-- Header de Aria -->
    <header class="h-16 flex items-center justify-between px-6 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-700 z-10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-purple-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-gray-800 dark:text-white leading-tight">Pedro IA</h1>
                <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Tu asistente de negocio inteligente
                </p>
            </div>
        </div>

        <button @click="resetChat()" class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/30 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/50 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nueva conversación
        </button>
    </header>

    <!-- Área de Chat -->
    <main class="flex-1 overflow-y-auto p-6 space-y-6 scrollbar-hide" id="chat-container" x-ref="chatContainer">
        <!-- Mensaje de Bienvenida -->
        <template x-if="messages.length === 0">
            <div class="flex flex-col items-center justify-center h-full text-center space-y-8 animate-fade-in-up">
                <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-purple-600 to-indigo-600 flex items-center justify-center text-white shadow-2xl shadow-purple-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div class="max-w-md">
                    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">¡Hola! Soy Pedro.</h2>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Estoy aquí para ayudarte a analizar tus ventas, stock y el crecimiento de tu negocio en tiempo real.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 w-full max-w-2xl px-4">
                    <template x-for="chip in suggestedChips" :key="chip.text">
                        <button @click="sendQuery(chip.text)" class="flex items-center gap-4 p-4 text-left bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl hover:border-purple-300 dark:hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/5 transition-all group">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center text-purple-600 dark:text-purple-400 group-hover:bg-purple-600 group-hover:text-white transition-all shadow-sm" x-html="getIcon(chip.icon)"></div>
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-200 group-hover:text-purple-600 dark:group-hover:text-purple-400" x-text="chip.text"></span>
                        </button>
                    </template>
                </div>
            </div>
        </template>

        <!-- Mensajes del Chat -->
        <template x-for="(msg, index) in messages" :key="index">
            <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                <div :class="msg.role === 'user' ? 'bg-purple-600 text-white rounded-2xl rounded-tr-none px-4 py-3 max-w-[80%] shadow-lg shadow-purple-500/20' : 'bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 rounded-2xl rounded-tl-none px-5 py-4 max-w-[90%] border border-gray-100 dark:border-gray-700 shadow-sm'">
                    <div class="prose dark:prose-invert prose-sm max-w-none" x-html="renderMarkdown(msg.content)"></div>
                </div>
            </div>
        </template>

        <!-- Indicador de Escribiendo... -->
        <div x-show="isTyping" class="flex justify-start animate-pulse">
            <div class="bg-gray-100 dark:bg-gray-800 rounded-2xl rounded-tl-none px-5 py-3 flex gap-1">
                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce"></span>
                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
            </div>
        </div>

        <!-- Div para anclar el scroll -->
        <div id="scroll-anchor"></div>
    </main>

    <!-- Área de Entrada -->
    <footer class="p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        <div class="max-w-4xl mx-auto relative flex items-end gap-2 bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-2xl p-2 focus-within:ring-2 focus-within:ring-purple-500/20 focus-within:border-purple-500 transition-all">
            <textarea
                x-model="inputQuery"
                @keydown.enter.prevent="sendQuery()"
                rows="1"
                placeholder="Pregúntale algo a Pedro..."
                class="flex-1 bg-transparent border-none focus:ring-0 text-gray-800 dark:text-white placeholder-gray-400 py-2 px-3 resize-none max-h-32 text-sm"
                @input="$el.style.height = 'auto'; $el.style.height = ($el.scrollHeight) + 'px'"></textarea>

            <button
                @click="sendQuery()"
                :disabled="!inputQuery.trim() || isTyping"
                class="p-2.5 bg-purple-600 text-white rounded-xl hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg shadow-purple-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </div>
        <p class="text-[10px] text-center text-gray-400 mt-2 px-4">
            Pedro puede analizar tus datos para ayudarte a tomar mejores decisiones. Revisa la información crítica.
        </p>
    </footer>
</div>