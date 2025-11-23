document.addEventListener("DOMContentLoaded", function () {
    const form2fa = document.getElementById("form2fa");
    const msgDiv = document.getElementById("mensagem");

    if (form2fa) {
        form2fa.addEventListener("submit", function (event) {
            event.preventDefault();

            const dados = new FormData(form2fa);

            fetch("../backend/verificar_resposta_2fa.php", {
                method: "POST",
                body: dados
            })
            .then(response => response.text())
            .then(texto => {
                const resposta = texto.trim();
                console.log("Resposta 2FA:", resposta);

                if (resposta === "sucesso") {
                    msgDiv.style.color = "green";
                    msgDiv.innerHTML = "Verificação correta! Redirecionando...";
                    setTimeout(() => {
                        window.location.href = "index.php";
                    }, 1000);
                } else {
                    msgDiv.style.color = "red";
                    msgDiv.innerHTML = resposta;
                }
            })
            .catch(error => {
                console.error("Erro ao conectar:", error);
                msgDiv.style.color = "red";
                msgDiv.innerHTML = "Erro ao conectar com o servidor.";
            });
        });
    }
});
