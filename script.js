document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('seats-container');
  const seatCountEl = document.getElementById('seat-count');
  const bookBtn = document.getElementById('bookBtn');
  const resetBtn = document.getElementById('resetBtn');
  const modal = document.getElementById('bookingModal');
  const closeBtn = document.querySelector('.close');
  const bookingForm = document.getElementById('bookingForm');
  const selectedSeatsInput = document.getElementById('selectedSeatsInput');

  // Generate 8 rows (A-H), 10 seats each (1-10)
  for (let r = 0; r < 8; r++) {
    for (let c = 0; c < 10; c++) {
      const seat = document.createElement('div');
      const rowLabel = String.fromCharCode(65 + r); // A, B, C...
      const seatId = `${rowLabel}${c + 1}`;
      seat.classList.add('seat');
      seat.innerText = seatId;
      seat.dataset.seatId = seatId;

      // Simulate some pre-occupied seats (optional)
      if (['A3', 'B2', 'C5', 'D7'].includes(seatId)) {
        seat.classList.add('occupied');
      }

      seat.addEventListener('click', () => {
        if (!seat.classList.contains('occupied')) {
          seat.classList.toggle('selected');
          updateSelection();
        }
      });

      container.appendChild(seat);
    }
  }

  function updateSelection() {
    const selectedSeats = document.querySelectorAll('.seat.selected');
    seatCountEl.textContent = selectedSeats.length;
  }

  bookBtn.addEventListener('click', () => {
    const selectedSeats = document.querySelectorAll('.seat.selected');
    if (selectedSeats.length === 0) {
      alert('⚠️ Please select at least one seat.');
      return;
    }

    // Store selected seat IDs in hidden input (comma-separated)
    const seatIds = Array.from(selectedSeats).map(seat => seat.dataset.seatId).join(',');
    selectedSeatsInput.value = seatIds;

    // Show modal
    modal.style.display = 'flex';
  });

  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  window.addEventListener('click', (e) => {
    if (e.target === modal) modal.style.display = 'none';
  });

  bookingForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const name = document.getElementById('name').value.trim();
    const className = document.getElementById('class').value.trim();
    const studentNumber = document.getElementById('studentNumber').value.trim();
    const seatIds = selectedSeatsInput.value;

    if (!name || !className || !studentNumber || !seatIds) {
      alert('❌ Please fill in all fields.');
      return;
    }

    // Send to book.php
    const formData = new FormData();
    formData.append('name', name);
    formData.append('class', className);
    formData.append('student_number', studentNumber);
    formData.append('seat_id', seatIds); // e.g., "A1,B2,C3"

    try {
      const response = await fetch('book.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.text();
      alert(result); // Show success/error message

      if (response.ok) {
        // Mark seats as occupied and reset
        document.querySelectorAll('.seat.selected').forEach(seat => {
          seat.classList.remove('selected');
          seat.classList.add('occupied');
        });
        updateSelection();
        modal.style.display = 'none';
        bookingForm.reset();
      }
    } catch (error) {
      alert('❌ Network error. Please try again.');
    }
  });

  resetBtn.addEventListener('click', () => {
    document.querySelectorAll('.seat.selected').forEach(seat => {
      seat.classList.remove('selected');
    });
    updateSelection();
  });
});