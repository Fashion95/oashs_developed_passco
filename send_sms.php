
<!DOCTYPE html>
<html lang="en">
<?php
include'../include/head.php';

?>
<body>
   <?php 
include'../include/side.php';

?>
        <main class="content">
        <h2><i class="fas fa-paper-plane"></i> Send Message</h2>
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" id="search" placeholder="Search recipient...">
        </div>
        <div class="recipient-list" id="recipientList">
            <label><input type="checkbox" value="user1@example.com"> User 1 - 1234567890</label>
            <label><input type="checkbox" value="user2@example.com"> User 2 - 0987654321</label>
        </div>
        <div class="toggle-buttons">
            <button class="toggle-btn active" id="smsBtn">SMS</button>
            <button class="toggle-btn" id="emailBtn">Email</button>
        </div>
        <div class="input-group">
            <label>Message</label>
            <textarea id="message" placeholder="Type your message here..." rows="4"></textarea>
        </div>
        <button class="send-btn" id="sendBtn"><i class="fas fa-paper-plane"></i> Send</button>
        <a href="index.php" class="home-link">Go to Home</a>
    </div>
    
    <script>
        document.getElementById("smsBtn").addEventListener("click", function() {
            this.classList.add("active");
            document.getElementById("emailBtn").classList.remove("active");
        });
        document.getElementById("emailBtn").addEventListener("click", function() {
            this.classList.add("active");
            document.getElementById("smsBtn").classList.remove("active");
        });
        document.getElementById("search").addEventListener("input", function() {
            let filter = this.value.toLowerCase();
            let recipients = document.querySelectorAll(".recipient-list label");
            recipients.forEach(label => {
                let text = label.textContent.toLowerCase();
                label.style.display = text.includes(filter) ? "block" : "none";
            });
        });
    </script>
                
</body>
</html>
