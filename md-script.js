document.addEventListener('DOMContentLoaded', () => {
    // Handling Back Button
    const backBtn = document.querySelector('header button.material-symbols-outlined');
    if (backBtn) {
        backBtn.addEventListener('click', () => {
            window.history.back();
        });
    }

    // Submit Action
    const submitBtn = document.querySelector('button.gradient-violet');
    if (submitBtn) {
        submitBtn.addEventListener('click', (e) => {
            e.preventDefault();
            console.log("Application Submitted!");
            // Add your form validation or API calls here
        });
    }
});