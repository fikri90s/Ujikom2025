// Room Management JavaScript Functions

// Fungsi untuk mencari kamar
function searchRooms() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('roomsTableBody');
    const rows = table.getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;

        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell.textContent.toLowerCase().includes(filter)) {
                found = true;
                break;
            }
        }

        rows[i].style.display = found ? '' : 'none';
    }
}

// Fungsi untuk preview image
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    const file = input.files[0];

    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB!');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

// Fungsi untuk preview image di modal edit
function previewEditImage(input) {
    const preview = document.getElementById('editPreview');
    const previewContainer = document.getElementById('editImagePreview');
    const file = input.files[0];

    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB!');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

// Fungsi untuk edit kamar
function editRoom(roomId) {
    fetch(`/owner/kamar/${roomId}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const room = data.room;
                
                // Isi form edit dengan data kamar
                document.getElementById('edit_room_id').value = room.id;
                document.getElementById('edit_nama_kamar').value = room.nama_kamar;
                document.getElementById('edit_tipe_kamar').value = room.tipe_kamar;
                document.getElementById('edit_harga_per_malam').value = room.harga_per_malam;
                document.getElementById('edit_kapasitas').value = room.kapasitas;
                document.getElementById('edit_deskripsi').value = room.deskripsi || '';
                document.getElementById('edit_fasilitas').value = room.fasilitas || '';
                document.getElementById('edit_status').value = room.status;
                
                // Update form action
                document.getElementById('editRoomForm').action = `/owner/kamar/${room.id}`;
                
                // Show current image if exists
                const currentImageDiv = document.getElementById('currentImage');
                if (room.gambar) {
                    currentImageDiv.innerHTML = `
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Gambar Saat Ini:</label><br>
                            <img src="/storage/${room.gambar}" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                    `;
                } else {
                    currentImageDiv.innerHTML = '';
                }
                
                // Reset edit image preview
                document.getElementById('editImagePreview').style.display = 'none';
                document.getElementById('edit_gambar').value = '';
                
                // Show modal
                const editModal = new bootstrap.Modal(document.getElementById('editRoomModal'));
                editModal.show();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengambil data kamar');
        });
}

// Auto close alert setelah 5 detik
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Konfirmasi hapus kamar
function confirmDelete(roomId, roomName) {
    if (confirm(`Apakah Anda yakin ingin menghapus kamar "${roomName}"?`)) {
        document.getElementById(`deleteForm${roomId}`).submit();
    }
}