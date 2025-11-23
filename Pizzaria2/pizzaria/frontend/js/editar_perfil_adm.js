document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formEditarUsuarioAdm");
    const mensagem = document.getElementById("mensagem");

    if (!form) return;

    // Toggle visibilidade da senha
    const senhaToggleButtons = document.querySelectorAll(".toggle-senha-pf-a");
    senhaToggleButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            if (input.type === "password") {
                input.type = "text";
                btn.textContent = "🙈";
            } else {
                input.type = "password";
                btn.textContent = "👁️";
            }
        });
    });

    // Submissão do formulário com validação das senhas
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const senha = form.senha.value;
        const confirmar = form.confirmar_senha.value;

        if (senha !== confirmar) {
            mensagem.textContent = "As senhas não coincidem.";
            mensagem.style.color = "red";
            mensagem.style.display = "block";
            return;
        }

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: formData
            });

            const resultado = await response.json();

            mensagem.textContent = resultado.mensagem;
            mensagem.style.color = resultado.status === "sucesso" ? "green" : "red";
            mensagem.style.display = "block";

            if (resultado.status === "sucesso") {
                setTimeout(() => {
                    window.location.href = "../frontend/adm.php";
                }, 1500);
            }
        } catch (error) {
            console.error("Erro ao enviar:", error);
            mensagem.textContent = "Erro ao enviar dados.";
            mensagem.style.color = "red";
            mensagem.style.display = "block";
        }
    });
});

function previewImagem(input) {
    const preview = document.getElementById("preview-foto");
    const removerInput = document.getElementById("remover_foto");
    removerInput.value = "0"; // Marca como não removido ao adicionar nova imagem

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removerImagem() {
    const preview = document.getElementById("preview-foto");
    const removerInput = document.getElementById("remover_foto");
    removerInput.value = "1";
    preview.src = "../imagens_usuarios/foto_padrao.jpg";
}
