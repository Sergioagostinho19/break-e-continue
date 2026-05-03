<?php
$executar = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $executar = true;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scanner Hacker Pro</title>

<style>
:root {
    --bg: #000;
    --text: #00ff00;
    --card: #010101;
}

/* MATRIX CANVAS */
canvas {
    position: fixed;
    top: 0;
    left: 0;
    z-index: -1;
}

/* layout */
body {
    font-family: "Courier New", monospace;
    background: var(--bg);
    color: var(--text);
    margin: 0;
    padding: 10px;
}

.container {
    background: rgba(0,0,0,0.8);
    padding: 20px;
    border-radius: 10px;
    max-width: 500px;
    margin: auto;
    text-align: center;
    box-shadow: 0 0 20px #00ff00;
}

button {
    margin: 5px;
    padding: 10px;
    border: 1px solid #00ff00;
    background: black;
    color: #00ff00;
    cursor: pointer;
}

.barra-container {
    width: 100%;
    height: 18px;
    background: #002200;
    margin-top: 10px;
}

.barra {
    height: 100%;
    width: 0%;
    background: #00ff00;
    box-shadow: 0 0 10px #00ff00;
}

.porta {
    padding: 8px;
    margin: 5px 0;
    text-align: left;
    border-left: 3px solid #00ff00;
}

/* status */
.aberta { color: #00ff00; }
.fechada { color: #ff0000; }

</style>
</head>

<body>

<canvas id="matrix"></canvas>

<div class="container">
    <h2>🟢 Hacker Scanner</h2>
    <p id="ip"></p>

    <form method="POST">
        <button type="submit">▶️ Iniciar</button>
    </form>

    <button onclick="togglePause()">⏸️ Pausar</button>
    <button onclick="resetar()">🔁 Reset</button>

    <div class="barra-container">
        <div class="barra" id="barra"></div>
    </div>

    <div id="porcentagem">0%</div>
    <div id="resultado"></div>

    <audio id="som" src="https://www.soundjay.com/button/beep-07.wav"></audio>
</div>

<?php if ($executar): ?>
<script>
// ===== MATRIX EFFECT =====
const canvas = document.getElementById("matrix");
const ctx = canvas.getContext("2d");

canvas.height = window.innerHeight;
canvas.width = window.innerWidth;

let letters = "01";
letters = letters.split("");

let fontSize = 14;
let columns = canvas.width / fontSize;

let drops = [];
for (let i = 0; i < columns; i++) drops[i] = 1;

function draw() {
    ctx.fillStyle = "rgba(0,0,0,0.05)";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = "#0f0";
    ctx.font = fontSize + "px monospace";

    for (let i = 0; i < drops.length; i++) {
        let text = letters[Math.floor(Math.random()*letters.length)];
        ctx.fillText(text, i*fontSize, drops[i]*fontSize);

        if (drops[i]*fontSize > canvas.height && Math.random() > 0.95)
            drops[i] = 0;

        drops[i]++;
    }
}

setInterval(draw, 33);

// ===== SCANNER =====
let porta = 1;
let total = 20;
let pausado = false;

let barra = document.getElementById("barra");
let resultado = document.getElementById("resultado");
let porcentagem = document.getElementById("porcentagem");
let som = document.getElementById("som");

// IP fake
function gerarIP() {
    return `192.168.${Math.floor(Math.random()*255)}.${Math.floor(Math.random()*255)}`;
}
document.getElementById("ip").innerText = "IP: " + gerarIP();

// efeito digitando
function digitar(texto, callback) {
    let i = 0;
    let div = document.createElement("div");
    div.className = "porta";
    resultado.appendChild(div);

    function escrever() {
        if (i < texto.length) {
            div.innerHTML += texto.charAt(i);
            i++;
            setTimeout(escrever, 15);
        } else if (callback) {
            callback();
        }
    }
    escrever();
}

function processar() {

    if (pausado) return;
    if (porta > total) return;

    som.currentTime = 0;
    som.play();

    if (porta === 18) {
        digitar("⚠️ Varredura interrompida na porta 18");
        atualizarBarra();
        return;
    }

    if (porta % 5 === 0) {
        digitar("⏭️ Porta " + porta + " ignorada");
    } else {
        let status = Math.random() > 0.5 ? "ABERTA" : "FECHADA";
        let classe = status === "ABERTA" ? "aberta" : "fechada";

        digitar("Porta " + porta + " → <span class='"+classe+"'>" + status + "</span>");
    }

    atualizarBarra();
    porta++;

    setTimeout(processar, 300);
}

function atualizarBarra() {
    let progresso = (porta / total) * 100;
    barra.style.width = progresso + "%";
    porcentagem.innerText = Math.floor(progresso) + "%";
}

function togglePause() {
    pausado = !pausado;
    if (!pausado) processar();
}

function resetar() {
    porta = 1;
    pausado = false;
    resultado.innerHTML = "";
    barra.style.width = "0%";
    porcentagem.innerText = "0%";
    document.getElementById("ip").innerText = "IP: " + gerarIP();
}

processar();
</script>
<?php endif; ?>

</body>
</html>