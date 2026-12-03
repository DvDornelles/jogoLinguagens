function toggleMenu() {
    const dropdown = document.getElementById("menuDropdown");
    dropdown.classList.toggle("mostrar-menu");
}

// Fechar o menu se o usuário clicar fora dele
window.onclick = function(event) {
    if (!event.target.matches('.menu-hamburguer') && !event.target.matches('.traco')) {
        const dropdowns = document.getElementsByClassName("dropdown-content");
        for (let i = 0; i < dropdowns.length; i++) {
            let openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('mostrar-menu')) {
                    openDropdown.classList.remove('mostrar-menu');
            }
        }
    }
}

let musica_muskito = new Audio("/jogo/audio/musica.muskito.mp3");
function musicaMuskito(){
    musica_muskito.play();
}

//contato backend

const URL_PLACAR = "http://localhost:8000/backend/placar.php";

function formatarTempo(min, seg){
    const m = String(Number(min) || 0).padStart(2,"0");
    const s = String(Number(seg) || 0).padStart(2,"0");
    return `${m}:${s}`;
}

async function carregarTabelaPlacar() {
    const corpo = document.getElementById('corpo-placar');
    if (!corpo) {return};

    try{
        const resposta = await fetch(URL_PLACAR, {method: "GET"});
        const dados = await resposta.json();

        if (!resposta.ok || dados.ok === false){
            throw new Error(dados.erro || "Não foi possível carregar o placar.");
        }

        const lista = Array.isArray(dados)? dados : (dados.ranking || []); //operador ternário --> Se dados for array

        if(lista.length === 0){
            corpo.innerHTML = `
                <tr>
                    <td id="mensagem" colspan="3">Nenhum tempo registrado ainda. Seja o primeiro!</td>
                </tr>
            `;
            return;
        }

        corpo.innerHTML = "";

        lista.forEach((item, index) =>{
            const nome = escaparHtml(item.nome ?? "Anônimo");
            const tempo = escaparHtml(formatarTempo(item.min, item.seg));

            corpo.innerHTML += `
                <tr>
                    <td>${index + 1}º</td>
                    <td>${nome}</td>
                    <td>${tempo}</td>
                </tr>
            `;
        });
    } catch (erro){
        corpo.innerHTML = `
            <tr>
                <td colspan="3">Erro ao carregar o placar.</td>
            </tr>
        `;
        console.error(erro);
    }
}

function escaparHtml(valor) {
    return String(valor)
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#39;");
}

if (window.location.pathname.endsWith("/jogar.html")) {carregarTabelaPlacar();}