<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SlipFile</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <div class="container">
            <header>
            <h1>SlipFile</h1>
            <p>Fast, secure file transfers.</p>
        </header>

        <?php
        if (isset($_GET['status'])) {
            if ($_GET['status'] == 'success') {
                echo '<div class="status-message status-success">File slipped successfully!</div>';
            } elseif ($_GET['status'] == 'error') {
                $msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'An error occurred.';
                echo '<div class="status-message status-error">' . $msg . '</div>';
            }
        }
        ?>

        <form action="transfer.php" method="POST" enctype="multipart/form-data" id="slipForm">
            <div class="form-group">
                <label for="senderEmail">Sender Email</label>
                <input type="email" id="senderEmail" name="senderEmail" required placeholder="student@college.edu">
            </div>

            <div class="form-group">
                <label for="recipientEmail">Recipient Email</label>
                <input type="email" id="recipientEmail" name="recipientEmail" required placeholder="destination@email.com">
            </div>

            <div class="file-drop-area" id="dropArea" onclick="document.getElementById('fileInput').click()">
                <p>Drag & Drop here or Click to Upload</p>
                <input type="file" id="fileInput" name="attachment" required>
                <div class="file-name-display" id="fileNameDisplay"></div>
            </div>

            <button type="submit">Slip It</button>
        </form>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <span class="dev-name">Suraj Gupta</span>
            <span class="dev-role">MCA Student</span>
        </div>
    </footer>

    <script>
        const dropArea = document.getElementById('dropArea');
        const fileInput = document.getElementById('fileInput');
        const fileNameDisplay = document.getElementById('fileNameDisplay');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropArea.classList.add('dragover');
        }

        function unhighlight(e) {
            dropArea.classList.remove('dragover');
        }

        dropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            if (files.length > 0) {
                fileInput.files = files;
                fileNameDisplay.textContent = 'Selected: ' + files[0].name;
            }
        }
    </script>
</body>
</html>
