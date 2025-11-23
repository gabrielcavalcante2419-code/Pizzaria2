document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formLogin");
    const msgDiv = document.getElementById("mensagem");

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const dados = new FormData(form);

        fetch("../backend/processa_login.php", {
            method: "POST",
            body: dados
        })
        .then(response => response.text())
        .then(texto => {

            const resposta = texto.trim();
            console.log("Resposta recebida:", texto); // ✅ ajuda no debug

            if (resposta === "2fa") {
                msgDiv.style.color = "blue";
                msgDiv.innerHTML = "Verificação de segurança necessária...";
                setTimeout(() => {
                    window.location.href = "confirmar_2fa.php";
                }, 1000);
            } else if (resposta === "sucesso") {
                msgDiv.style.color = "green";
                msgDiv.innerHTML = "Login bem-sucedido! Redirecionando...";
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 1000);
            } else {
                msgDiv.style.color = "red";
                msgDiv.innerHTML = resposta; // Mensagem de erro
            }
        })
        .catch(error => {
            console.error("Erro ao conectar:", error);
            msgDiv.style.color = "red";
            msgDiv.innerHTML = "Erro ao conectar com o servidor.";
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const msgDiv = document.getElementById("mensagem");
    const sucesso = msgDiv.dataset.sucesso;

    if (sucesso === "senha_redefinida") {
        msgDiv.innerHTML = "<p style='color: green;'>Senha redefinida com sucesso! Faça login abaixo.</p>";
    }
});