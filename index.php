<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Happy Monthsary 💖</title>
<link rel="stylesheet" href="monthsary.css">
</head>

<body>

<div class="container">

    <div class="envelope-wrapper" onclick="openEnvelope()">
        
        <div class="envelope" id="envelope">
            <div class="letter">
                <h2>Happy Monthsary ❤️</h2>
                <p>
                    Every moment with you is special.
                    Thank you for always making me feel loved,
                    appreciated, and cared for.
                </p>

                <p>
                    I'm so grateful to have you in my life.
                    You make my world brighter every day. ✨
                </p>

                <h3>I love you always 💖</h3>
            </div>
        </div>

        <div class="heart">💌</div>

    </div>

    <p class="instruction">Click the envelope to open 💕</p>

</div>

<script>
function openEnvelope(){
    document.getElementById("envelope").classList.toggle("open");
}
</script>

</body>
</html>