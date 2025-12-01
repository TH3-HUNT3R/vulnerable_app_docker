document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('upload-form');
    const statusDiv = document.getElementById('upload-status');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            statusDiv.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';

            const formData = new FormData(this);
            
            fetch('upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    statusDiv.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                } else if (data.success) {
                    statusDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    // Update profile picture preview
                    const profilePic = document.querySelector('.img-fluid.rounded-circle');
                    if (profilePic) {
                        profilePic.src = data.path + '?t=' + new Date().getTime();
                    }
                }
            })
            .catch(error => {
                statusDiv.innerHTML = `<div class="alert alert-danger">An unexpected error occurred. Check the console for details.</div>`;
                console.error('Error:', error);
            });
        });
    }
});