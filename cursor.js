(() => {
    "use strict";

    const cursorEmojis = {
        fern: "🌿",
        seedling: "🌱",
        sunflower: "🌻",
        clover: "🍀",
        turtle: "🐢",
        butterfly: "🦋"
    };

    const cursorStyle = document.createElement("style");
    cursorStyle.textContent = `
        html.greengage-cursor-active,
        html.greengage-cursor-active * {
            cursor: var(--greengage-cursor) !important;
        }

        html.greengage-cursor-active .cursor-preview-box,
        html.greengage-cursor-active .cursor-preview-box * {
            cursor: var(--greengage-preview-cursor, var(--greengage-cursor)) !important;
        }
    `;
    document.head.appendChild(cursorStyle);

    function getCursorUrl(cursorKey) {
        const emoji = cursorEmojis[cursorKey];
        if (!emoji) {
            return null;
        }

        const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"><text x="0" y="27" font-size="26">${emoji}</text></svg>`;
        return `url("data:image/svg+xml,${encodeURIComponent(svg)}") 2 2, pointer`;
    }

    function applyCursor(cursorKey) {
        const cursorUrl = getCursorUrl(cursorKey);
        if (!cursorUrl) {
            document.documentElement.classList.remove("greengage-cursor-active");
            document.documentElement.style.removeProperty("--greengage-cursor");
            return;
        }

        document.documentElement.style.setProperty("--greengage-cursor", cursorUrl);
        document.documentElement.classList.add("greengage-cursor-active");
    }

    async function readResponse(response) {
        const result = await response.json();
        if (!response.ok) {
            throw new Error(result.error || "Could not load cursor settings.");
        }
        return result;
    }

    async function loadState() {
        const response = await fetch("cursor_api.php", {
            credentials: "same-origin",
            headers: { "Accept": "application/json" }
        });
        const state = await readResponse(response);
        window.GreeNgageCursor.state = state;
        applyCursor(state.activeCursor);
        return state;
    }

    async function updateCursor(action, cursorKey) {
        const state = await window.GreeNgageCursor.ready;
        if (!state) {
            throw new Error("Could not load cursor settings. Refresh the page and try again.");
        }

        const response = await fetch("cursor_api.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Accept": "application/json",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                action,
                cursor: cursorKey,
                csrfToken: state.csrfToken
            })
        });
        const updatedState = await readResponse(response);
        window.GreeNgageCursor.state = updatedState;
        applyCursor(updatedState.activeCursor);
        return updatedState;
    }

    window.GreeNgageCursor = {
        getCursorUrl,
        applyCursor,
        updateCursor,
        state: null,
        ready: null
    };
    window.GreeNgageCursor.ready = loadState().catch(error => {
        console.error("Could not load saved cursor:", error);
        return null;
    });
})();
