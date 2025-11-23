document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formEditarPerfil");
    const mensagem = document.getElementById("mensagem");
    const inputFoto = document.getElementById("foto_perfil");
    const previewImg = document.getElementById("previewImagem");
    const btnRemover = document.getElementById("btnRemoverFoto");
    const inputRemoverFoto = document.getElementById("remover_foto");

    // Alternar visibilidade da senha
    document.querySelectorAll(".toggle-senha-pf-a").forEach(btn => {
        btn.addEventListener("click", () => {
            const target = document.getElementById(btn.dataset.target);
            if (target) {
                target.type = target.type === "password" ? "text" : "password";
                btn.textContent = target.type === "password" ? "👁️" : "🙈";
            }
        });
    });

    // Preview da imagem ao selecionar arquivo
    if (inputFoto) {
        inputFoto.addEventListener("change", () => {
            const file = inputFoto.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImg.src = e.target.result;
                    inputRemoverFoto.value = "0"; // Se escolher nova foto, não remove
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Botão remover foto - reseta preview, limpa input e marca para remover no backend
    if (btnRemover) {
        btnRemover.addEventListener("click", () => {
            if (inputFoto) inputFoto.value = "";
            previewImg.src = "../imagens_usuarios/padrao.png";
            inputRemoverFoto.value = "1"; // sinaliza remoção da foto no backend
        });
    }

    // Envio do formulário
    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const senha = form.senha.value;
        const confirmarSenha = form.confirmar_senha.value;

        if (senha !== confirmarSenha) {
            alert("As senhas não coincidem.");
            return;
        }

        const formData = new FormData(form);

        try {
            const response = await fetch("../backend/salvar_perfil_usuario.php", {
                method: "POST",
                body: formData
            });

            const resultado = await response.json();

            mensagem.textContent = resultado.mensagem;
            mensagem.style.color = resultado.status === "sucesso" ? "green" : "red";
            mensagem.style.display = "block";

            if (resultado.status === "sucesso") {
                setTimeout(() => {
                    window.location.href = "index.php";
                }, 1500);
            }

        } catch (error) {
            console.error("Erro ao salvar perfil:", error);
            alert("Erro ao tentar salvar o perfil.");
        }
    });
});
