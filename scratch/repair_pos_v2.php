<?php
$file = 'c:/www/Apache24/htdocs/Facturacion_Electronica/views/pos/index.php';
$content = file_get_contents($file);

// Find the stable point BEFORE my corrupted script but AFTER the modal content
$search = 'Crear y agregar';
$pos = strpos($content, $search);

if ($pos !== false) {
    // Truncate from the stable point
    $clean = substr($content, 0, $pos + strlen($search));
    
    // Use Single Quotes for the ending to avoid interpolation
    $ending = '
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div> <!-- END pos-app -->

<script>
    function updateClock() {
        const now = new Date();
        const hrs = now.getHours();
        const mins = String(now.getMinutes()).padStart(2, "0");
        const secs = String(now.getSeconds()).padStart(2, "0");
        const ampm = hrs >= 12 ? "p. m." : "a. m.";
        const h = hrs % 12 || 12;

        const clockEl = document.getElementById("current-time");
        if (clockEl) {
            clockEl.innerText = `${h}:${mins}:${secs} ${ampm}`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    function updateNetworkStatus() {
        const isOnline = navigator.onLine;
        const badge = document.getElementById("network-badge");
        const dot = document.getElementById("network-dot");
        const text = document.getElementById("network-text");

        if (!badge) return;

        if (isOnline) {
            badge.className = "flex items-center gap-1.5 px-2 py-1 bg-[#ECFDF5] text-[#059669] rounded-lg border border-[#10B981]/10 transition-colors";
            if (dot) dot.className = "w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse";
            if (text) text.innerText = "Conectado";
        } else {
            badge.className = "flex items-center gap-1.5 px-2 py-1 bg-red-50 text-red-600 rounded-lg border border-red-200 transition-colors shadow-sm shadow-red-900/10";
            if (dot) dot.className = "w-1.5 h-1.5 rounded-full bg-red-500";
            if (text) text.innerText = "Sin Conexión";
        }
    }

    window.addEventListener("online", updateNetworkStatus);
    window.addEventListener("offline", updateNetworkStatus);
    updateNetworkStatus();
</script>';
    
    file_put_contents($file, $clean . $ending);
    echo "Restoration successful (Second Attempt).";
} else {
    echo "Could not find stable point.";
}
