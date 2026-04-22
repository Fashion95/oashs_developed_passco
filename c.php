

<!DOCTYPE html>
<html lang="en">
<?php
include'../include/header.php';

?>
<body>
   <?php 
include'../include/sidebar.php';

?>
    <!-- Main Content -->
    <div class="main-content" id="main-content">
    <div class="container">
    <div class="calculator">
        <div class="display" id="display">0</div>
        <div class="buttons">
            <button class="btn clear" onclick="clearDisplay()">C</button>
            <button class="btn" onclick="deleteLast()">⌫</button>
            <button class="btn operator" onclick="appendValue('%')">%</button>
            <button class="btn operator" onclick="appendValue('/')">÷</button>
            <button class="btn" onclick="appendValue('π')">π</button>

            <button class="btn" onclick="appendValue('7')">7</button>
            <button class="btn" onclick="appendValue('8')">8</button>
            <button class="btn" onclick="appendValue('9')">9</button>
            <button class="btn operator" onclick="appendValue('*')">×</button>
            <button class="btn" onclick="appendValue('e')">e</button>

            <button class="btn" onclick="appendValue('4')">4</button>
            <button class="btn" onclick="appendValue('5')">5</button>
            <button class="btn" onclick="appendValue('6')">6</button>
            <button class="btn operator" onclick="appendValue('-')">−</button>
            <button class="btn" onclick="appendValue('^')">^</button>

            <button class="btn" onclick="appendValue('1')">1</button>
            <button class="btn" onclick="appendValue('2')">2</button>
            <button class="btn" onclick="appendValue('3')">3</button>
            <button class="btn operator" onclick="appendValue('+')">+</button>
            <button class="btn" onclick="appendValue('√(')">√</button>

            <button class="btn" onclick="appendValue('0')">0</button>
            <button class="btn" onclick="appendValue('.')">.</button>
            <button class="btn" onclick="appendValue('ln(')">ln</button>
            <button class="btn" onclick="appendValue('x²')">x²</button>
            <button class="btn" onclick="appendValue('x³')">x³</button>

            <button class="btn" onclick="appendValue('sin(')">sin</button>
            <button class="btn" onclick="appendValue('cos(')">cos</button>
            <button class="btn" onclick="appendValue('tan(')">tan</button>
            <button class="btn" onclick="appendValue('log(')">log</button>
            <button class="btn equal" onclick="calculateResult()">=</button>
         
        </div>
    </div>

    <script>
        let display = document.getElementById("display");
        // let buttonClickSound = new Audio('../assets/Dream_It_Possible.mp3'); // Add button sound

        function playSound() {
            buttonClickSound.play();
        }

        function appendValue(value) {
            playSound();
            if (display.innerText === "0") {
                display.innerText = value;
            } else {
                display.innerText += value;
            }
        }

        function clearDisplay() {
            playSound();
            display.innerText = "0";
        }

        function deleteLast() {
            playSound();
            display.innerText = display.innerText.slice(0, -1);
            if (display.innerText === "") {
                display.innerText = "0";
            }
        }

        function calculateResult() {
            playSound();
            let expression = display.innerText
                .replace(/π/g, "Math.PI")
                .replace(/e/g, "Math.E")
                .replace(/√\(/g, "Math.sqrt(")
                .replace(/log\(/g, "Math.log10(")
                .replace(/ln\(/g, "Math.log(")
                .replace(/sin\(/g, "Math.sin(")
                .replace(/cos\(/g, "Math.cos(")
                .replace(/tan\(/g, "Math.tan(")
                .replace(/x²/g, "**2")
                .replace(/x³/g, "**3")
                .replace(/\^/g, "**");

            try {
                display.innerText = eval(expression);
            } catch {
                display.innerText = "Error";
            }
        }
    </script>


    <footer style="background: #2E7D32; color: white; text-align: center; padding: 15px; position: fixed; bottom: 0; width: 100%;">
            <p>&copy; 2025 Edu Dashboard. All rights reserved.</p>
            <p><a href="mailto:oashsdeveloped@gmail.com" style="color: yellow; text-decoration: none;">Feedback & Contact Us</a></p>
    </footer>

    <script>
        function toggleSidebar() {
            let sidebar = document.getElementById("sidebar");
            let mainContent = document.getElementById("main-content");
            sidebar.classList.toggle("collapsed");
            if (sidebar.classList.contains("collapsed")) {
                mainContent.style.marginLeft = "60px";
            } else {
                mainContent.style.marginLeft = "250px";
            }
        }

        function toggleDarkMode() {
            document.body.classList.toggle("dark-mode");
        }

        function logout() {
            alert("Logging out...");
            window.location.href = "login.html"; // Redirect to login page
        }
    </script>
</body>
</html>
