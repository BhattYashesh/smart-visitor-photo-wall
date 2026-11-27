document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('photos');
    const summary = document.getElementById('fileSummary');
    const form = document.getElementById('uploadForm');
    const button = document.getElementById('uploadButton');

    if (input && summary) {
        input.addEventListener('change', () => {
            const files = Array.from(input.files || []);
            const total = files.reduce((sum, file) => sum + file.size, 0);
            const tooLarge = files.filter(file => file.size > 5 * 1024 * 1024);
            summary.textContent = `${files.length} file(s) selected · ${(total / 1024 / 1024).toFixed(2)} MB total` +
                (tooLarge.length ? ` · ${tooLarge.length} file(s) exceed 5 MB and will be rejected.` : '');
        });
    }
    if (form && button) {
        form.addEventListener('submit', () => {
            if (form.reportValidity()) {
                button.disabled = true;
                button.textContent = 'Uploading… please wait';
            }
        });
    }
});
