// Simple JavaScript for interactivity
document.addEventListener('DOMContentLoaded', () => {
    console.log("Feedback System JS Loaded");

    // Example: Confirm before submitting feedback
    const feedbackForm = document.querySelector('form');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', (e) => {
            if (!confirm("Are you sure you want to submit this feedback?")) {
                e.preventDefault();
            }
        });
    }
});