document.getElementById('realOrderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // ডাটা সংগ্রহ
    let name = document.getElementById('custName').value;
    let phone = document.getElementById('custPhone').value;
    let address = document.getElementById('custAddress').value;
    let payment = document.querySelector('input[name="pay"]:checked').value;

    let formData = new FormData();
    formData.append('name', name);
    formData.append('phone', phone);
    formData.append('address', address);
    formData.append('payment', payment);

    // ডাটাবেসে পাঠানো
    fetch('save_order.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        console.log("Server Response:", data); // ব্রাউজার কনসোলে চেক করার জন্য
        if(data.trim() === "success") {
            alert("মাশাআল্লাহ! আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে।");
            document.getElementById('orderModal').style.display = 'none';
            document.getElementById('realOrderForm').reset();
            location.reload(); // অ্যাডমিন প্যানেল আপডেট দেখার জন্য
        } else {
            alert("দুঃখিত, ডাটাবেসে সেভ হতে সমস্যা হয়েছে। এরর: " + data);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("সার্ভার কানেকশন এরর! নিশ্চিত করুন আপনি localhost দিয়ে চালাচ্ছেন।");
    });
});