<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Contact</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            display: flex;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .contact-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .contact-card h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #222;
        }

        .copy-btn {
            background: none;
            border: none;
            font-size: 1.4rem;
            cursor: pointer;
            position: relative;
            transition: 0.3s;
        }

        .copy-btn:hover {
            color: #007bff;
        }

        .tooltip {
            visibility: hidden;
            opacity: 0;
            position: absolute;
            top: -30px;
            right: 0;
            background: #333;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            transition: opacity 0.3s;
            pointer-events: none;
        }

        .copy-btn:hover .tooltip,
        .contact-box:hover .tooltip {
            visibility: visible;
            opacity: 1;
        }

        .contact-card p.description {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: #555;
        }

        .contact-box {
            display: flex;
            align-items: center;
            background: #f1f1f1;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
        }

        .contact-box:hover {
            background: #e0e0e0;
        }

        .contact-box span {
            font-weight: bold;
            margin-left: 10px;
        }

        /* Ghost Button Styling */
        .view-more-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            border: 2px solid #007bff;
            color: #007bff;
            border-radius: 30px;
            background: transparent;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: 0.4s ease;
        }

        .view-more-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: #007bff;
            transition: all 0.4s ease;
            z-index: -1;
        }

        .view-more-btn:hover::before {
            left: 0;
        }

        .view-more-btn:hover {
            color: #fff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.6);
        }

        .center-btn {
            width: 100%;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="contact-card" id="card1">
        <div class="contact-card-header">
            <h1>B.P.C Library</h1>
            <button class="copy-btn" onclick="copyCard('card1')">
                <span class="material-icons">content_copy</span>
                <span class="tooltip">Click to Copy All</span>
            </button>
        </div>
        <p class="description">3/20 Girija Para Lane, Khagra, Berhampore, Murshidabad, West Bengal,742103</p>

        <div class="contact-box" onclick="copyText('info@citylibrary.com')">
            📧 <span>Email: info@citylibrary.com</span>
            <span class="tooltip">Click to Copy</span>
        </div>
        <div class="contact-box" onclick="copyText('+91 98765 43210')">
            📞 <span>Phone: +91 98765 43210</span>
            <span class="tooltip">Click to Copy</span>
        </div>
        <div class="contact-box" onclick="copyText('https://maps.app.goo.gl/mecoJwvzZExDNkd26')">
            🗺️ <span>https://maps.app.goo.gl/mecoJwvzZExDNkd26</span>
            <span class="tooltip">Click to Copy</span>
        </div>
    </div>

    <div class="contact-card" id="card2">
        <div class="contact-card-header">
            <h1>Onkit Nandi</h1>
            <button class="copy-btn" onclick="copyCard('card2')">
                <span class="material-icons">content_copy</span>
                <span class="tooltip">Click to Copy All</span>
            </button>
        </div>
        <p class="description">Chowrigacha, Berhampore, Murshidabad, WB, 742405</p>

        <div class="contact-box" onclick="copyText('onkitnandi5@gmail.com')">
            📧 <span>Email: onkitnandi5@gmail.com</span>
            <span class="tooltip">Click to Copy</span>
        </div>
        <div class="contact-box" onclick="copyText('+91 73188 56619')">
            📞 <span>Phone: +91 73188 56619</span>
            <span class="tooltip">Click to Copy</span>
        </div>
        <div class="contact-box" onclick="copyText('https://maps.app.goo.gl/A1eZiwrKtjs9SmiF7')">
            🗺️ <span>https://maps.app.goo.gl/A1eZiwrKtjs9SmiF7</span>
            <span class="tooltip">Click to Copy</span>
        </div>
    </div>

    <!-- Centered Ghost Button -->
    <div class="center-btn">
        <button class="view-more-btn" onclick="openPopup()">View More</button>
    </div>

    <script>
        function copyText(text) {
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: `"${text}" copied to clipboard`,
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        }

        function copyCard(cardId) {
            let card = document.getElementById(cardId);
            let elements = card.querySelectorAll("h1, p.description, .contact-box span");
            let details = [];
            elements.forEach(el => {
                details.push(el.innerText);
            });
            let finalText = details.join("\n");

            navigator.clipboard.writeText(finalText).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Full contact details copied',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        }

        // Popup Function
        function openPopup() {
            Swal.fire({
                title: 'Send a Message',
                input: 'textarea',
                inputPlaceholder: 'Type your message here...',
                confirmButtonText: 'Send to the Developer',
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please type a message before sending!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'error',
                        title: 'There is an issue',
                        text: 'Please try again later.',
                        confirmButtonColor: '#007bff'
                    });
                }
            });
        }
    </script>

</body>

</html>