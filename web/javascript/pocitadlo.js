// Ohlásí zobrazení stránky počítadlu (přehled je na /pocitadlo.php).
// Na vlastním počítači bez PHP požadavek jen tiše selže.
fetch("pocitadlo.php", { method: "POST", keepalive: true }).catch(() => {});
