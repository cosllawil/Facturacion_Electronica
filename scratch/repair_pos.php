<?php
$file = 'c:/www/Apache24/htdocs/Facturacion_Electronica/views/pos/index.php';
$content = file_get_contents($file);

// Find the stable point before corruption
$search = 'Crear y agregar';
$pos = strpos($content, $search);

if ($pos !== false) {
    // Truncate from the stable point
    $clean = substr($content, 0, $pos + strlen($search));
    
    // Append the correct ending
    $ending = "\n                        </button>\n                    </div>\n                </form>\n            </div>\n        </div>\n    </template>\n</div> <!-- END pos-app -->\n\n<script>\n    function updateClock() {\n        const now = new Date();\n        const hrs = now.getHours();\n        const mins = String(now.getMinutes()).padStart(2, '0');\n        const secs = String(now.getSeconds()).padStart(2, '0');\n        const ampm = hrs >= 12 ? 'p. m.' : 'a. m.';\n        const h = hrs % 12 || 12;\n\n        const clockEl = document.getElementById('current-time');\n        if (clockEl) {\n            clockEl.innerText = `${h}:${mins}:${secs} ${ampm}`;\n        }\n    }\n    setInterval(updateClock, 1000);\n    updateClock();\n\n    function updateNetworkStatus() {\n        const isOnline = navigator.onLine;\n        const badge = document.getElementById('network-badge');\n        const dot = document.getElementById('network-dot');\n        const text = document.getElementById('network-text');\n\n        if (!badge) return;\n\n        if (isOnline) {\n            badge.className = 'flex items-center gap-1.5 px-2 py-1 bg-[#ECFDF5] text-[#059669] rounded-lg border border-[#10B981]/10 transition-colors';\n            if (dot) dot.className = 'w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse';\n            if (text) text.innerText = 'Conectado';\n        } else {\n            badge.className = 'flex items-center gap-1.5 px-2 py-1 bg-red-50 text-red-600 rounded-lg border border-red-200 transition-colors shadow-sm shadow-red-900/10';\n            if (dot) dot.className = 'w-1.5 h-1.5 rounded-full bg-red-500';\n            if (text) text.innerText = 'Sin Conexión';\n        }\n    }\n\n    window.addEventListener('online', updateNetworkStatus);\n    window.addEventListener('offline', updateNetworkStatus);\n    updateNetworkStatus();\n</script>";
    
    file_put_contents($file, $clean . $ending);
    echo "Restoration successful.";
} else {
    echo "Could not find stable point.";
}
