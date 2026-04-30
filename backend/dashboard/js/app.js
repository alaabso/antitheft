document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('devices-grid');
    const loading = document.getElementById('loading');

    // Due to the junction setup, point backwards one directory into the api folder
    const API_URL = '../api/get_dashboard_data.php';
    const UPDATE_API_URL = '../api/update_device_status.php';

    async function fetchDevices() {
        try {
            const response = await fetch(API_URL);
            const result = await response.json();
            
            if (result.status === 'success') {
                renderDevices(result.data);
            }
        } catch (error) {
            console.error('Error fetching devices:', error);
            grid.innerHTML = `<div class="loading-state"><p style="color: #ef4444;">Failed to load data. Ensure XAMPP MySQL database is running and credentials in config/db.php match.</p></div>`;
            loading.style.display = 'none';
        }
    }

    function renderDevices(devices) {
        loading.style.display = 'none';
        
        if (devices.length === 0) {
            grid.innerHTML = '<div class="loading-state"><p>No devices registered yet system is idle.</p></div>';
            return;
        }

        grid.innerHTML = devices.map(device => {
            const isStolen = device.is_stolen == 1; 
            
            let locHtml = '';
            if (device.locations && device.locations.length > 0) {
                locHtml = '<div class="location-log">';
                device.locations.forEach(loc => {
                    locHtml += `<div class="location-item">
                        <span>L: ${parseFloat(loc.latitude).toFixed(4)}, ${parseFloat(loc.longitude).toFixed(4)}</span>
                        <span>${new Date(loc.logged_at).toLocaleTimeString()}</span>
                    </div>`;
                });
                locHtml += '</div>';
            } else {
                locHtml = '<p class="text-secondary" style="font-size: 0.75rem; margin-top: 0.5rem;">No location logs.</p>';
            }

            let photoHtml = '';
            if (device.photos && device.photos.length > 0) {
                photoHtml = `<img class="photo-thumb" src="../${device.photos[0].photo_url.replace(/^\//,'')}" alt="Captured intruder" />`;
            } else {
                photoHtml = '<p class="text-secondary" style="font-size: 0.75rem;">No automated captures.</p>';
            }

            return `
            <div class="device-card" data-id="${device.device_id}">
                <div class="card-header">
                    <h2>Device #${device.device_id.substring(0, 8)}</h2>
                    <span class="status-badge ${isStolen ? 'status-stolen' : 'status-normal'}">
                        ${isStolen ? 'COMPROMISED' : 'SECURE'}
                    </span>
                </div>
                <div class="device-data">
                    <p>Trusted Number: <span class="data-value">${device.trusted_number}</span></p>
                    <p>Enrolled: <span class="data-value">${new Date(device.created_at).toLocaleDateString()}</span></p>
                </div>
                
                <div>
                   <p style="font-size: 0.75rem; font-weight:600; color:var(--text-secondary);">LAT/LNG FEED</p>
                   ${locHtml}
                </div>

                <div>
                   <p style="font-size: 0.75rem; font-weight:600; color:var(--text-secondary); margin-top: 0.5rem;">SYSTEM CAPTURE</p>
                   ${photoHtml}
                </div>

                <button class="action-btn ${isStolen ? 'btn-mark-safe' : 'btn-mark-stolen'}" onclick="toggleStatus('${device.device_id}', ${!isStolen})">
                    ${isStolen ? 'RESTORE SAFE MODE' : 'ENGAGE LOCKDOWN'}
                </button>
            </div>`;
        }).join('');
    }

    window.toggleStatus = async function(deviceId, newStatus) {
        try {
            const response = await fetch(UPDATE_API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ device_id: deviceId, is_stolen: newStatus })
            });
            const result = await response.json();
            
            if (result.status === 'success') {
                fetchDevices(); 
            } else {
                alert('Failed to update status');
            }
        } catch (error) {
            console.error('Error updating status:', error);
        }
    };

    fetchDevices();
    setInterval(fetchDevices, 10000); // 10s poll
});
