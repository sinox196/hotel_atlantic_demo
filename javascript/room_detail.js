document.addEventListener('DOMContentLoaded', () => {
    const checkInDate = document.getElementById('checkInDate');
    const checkOutDate = document.getElementById('checkOutDate');
    const adultsInput = document.getElementById('adults');
    const childrenInput = document.getElementById('children');

    const numNightsSpan = document.getElementById('numNights');
    const subTotalSpan = document.getElementById('subTotal');
    const serviceFeeSpan = document.getElementById('serviceFee');
    const finalTotalSpan = document.getElementById('finalTotal');
    const reserveButton = document.getElementById('reserveButton');

    // Hidden Form Fields (using IDs for easy targeting)
    const bookingForm = document.getElementById('bookingForm');
    const formCheckIn = document.getElementById('formCheckIn');
    const formCheckOut = document.getElementById('formCheckOut');
    const formNumNights = document.getElementById('formNumNights');
    const formFinalTotal = document.getElementById('formFinalTotal');

    // Get values from hidden inputs within the booking form
    const basePrice = parseFloat(bookingForm.querySelector('input[name="basePrice"]').value);
    const taxRate = parseFloat(bookingForm.querySelector('input[name="taxRate"]').value);
    
    // Set min date to today
    const today = new Date().toISOString().split('T')[0];
    checkInDate.setAttribute('min', today);
    checkOutDate.setAttribute('min', today);

    function calculatePrice() {
        const checkIn = checkInDate.value;
        const checkOut = checkOutDate.value;

        if (!checkIn || !checkOut) {
            numNightsSpan.textContent = '0';
            subTotalSpan.textContent = '0.00';
            serviceFeeSpan.textContent = '0.00';
            finalTotalSpan.textContent = '0.00';
            reserveButton.disabled = true;
            return;
        }

        const date1 = new Date(checkIn);
        const date2 = new Date(checkOut);
        
        // Check if check-out is before or same as check-in
        if (date2 <= date1) {
            // Do not reset check-out date here to avoid infinite loops, but display error
            numNightsSpan.textContent = '0';
            subTotalSpan.textContent = '0.00';
            serviceFeeSpan.textContent = '0.00';
            finalTotalSpan.textContent = '0.00';
            reserveButton.disabled = true;
            // Removed alert here for smoother user experience, relying on disabled button
            return;
        }

        // Calculate number of nights
        const diffTime = Math.abs(date2 - date1);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        const subTotal = diffDays * basePrice;
        const serviceFee = subTotal * taxRate;
        const total = subTotal + serviceFee;

        // Enable/Disable Reserve Button
        reserveButton.disabled = diffDays <= 0;

        // Update DOM
        numNightsSpan.textContent = diffDays;
        subTotalSpan.textContent = subTotal.toFixed(2);
        serviceFeeSpan.textContent = serviceFee.toFixed(2);
        finalTotalSpan.textContent = total.toFixed(2);

        // Update Hidden Form Fields for submission to room_confirm.php
        formCheckIn.value = checkIn;
        formCheckOut.value = checkOut;
        formNumNights.value = diffDays;
        formFinalTotal.value = total.toFixed(2);
        bookingForm.querySelector('#formAdults').value = adultsInput.value;
        bookingForm.querySelector('#formChildren').value = childrenInput.value;
    }

    checkInDate.addEventListener('change', () => {
        // Enforce check-out min date after check-in
        if (checkInDate.value) {
            const nextDay = new Date(checkInDate.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOutDate.setAttribute('min', nextDay.toISOString().split('T')[0]);
        }
        calculatePrice();
    });
    checkOutDate.addEventListener('change', calculatePrice);
    adultsInput.addEventListener('change', calculatePrice);
    childrenInput.addEventListener('change', calculatePrice);

    reserveButton.addEventListener('click', () => {
        if (!reserveButton.disabled) {
            // Trigger submission of the hidden booking form
            bookingForm.submit();
        } else {
            alert("Please select valid check-in and check-out dates to proceed.");
        }
    });
});