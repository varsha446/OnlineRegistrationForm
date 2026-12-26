$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {
        event.preventDefault();

        const form = this;
        const data = new FormData(form);

        const name = data.get("fullname").trim();
        const mobile = data.get("mobile").trim();
        const email = data.get("email").trim();
        const pincode = data.get("pincode").trim();

        if (name.length < 3) {
            alert("Please enter a valid full name.");
            return;
        }

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Please enter a valid 10-digit mobile number.");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        if (!/^[0-9]{6}$/.test(pincode)) {
            alert("Please enter a valid 6-digit PIN code.");
            return;
        }

        const escapeHTML = value =>
            String(value).replace(/[&<>"']/g, char => ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;"
            })[char]);

        const fields = [
            ["Full Name", "fullname"],
            ["Email Address", "email"],
            ["Mobile Number", "mobile"],
            ["Date of Birth", "dob"],
            ["Gender", "gender"],
            ["College", "college"],
            ["Course", "course"],
            ["Current Year", "year"],
            ["Address", "address"],
            ["PIN Code", "pincode"]
        ];

        const details = fields.map(([label, key]) => `
            <p><strong>${label}:</strong> ${escapeHTML(data.get(key))}</p>
        `).join("");

        $(".container").html(`
            <h2>✓ Application Submitted Successfully!</h2>
            <p class="subtitle">Thank you, ${escapeHTML(name)}! Your application details are shown below.</p>

            <h3>Submitted Information</h3>
            ${details}

            <br>
            <button type="button" id="backButton">Back to Registration Form</button>
        `);

        $("#backButton").on("click", function () {
            location.reload();
        });

        window.scrollTo(0, 0);
    });

    $("input, select, textarea").on("focus", function () {
        $(this).css("background-color", "#f0efff");
    });

    $("input, select, textarea").on("blur", function () {
        $(this).css("background-color", "#fcfcff");
    });

});
