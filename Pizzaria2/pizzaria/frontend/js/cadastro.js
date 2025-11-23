document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formCadastro");
    const msgDiv = document.getElementById("mensagem");
    const cpfInput = document.querySelector('input[name="cpf"]');
    const telInput = document.querySelector('input[name="telefone"]');
    const dataInput = document.querySelector('input[name="data_nascimento"]');
    const cepInput = document.querySelector('input[name="cep"]');
    const enderecoInput = document.querySelector('input[name="endereco"]');
    const bairroInput = document.querySelector('input[name="bairro"]');
    const cidadeInput = document.querySelector('input[name="cidade"]');
    const ufInput = document.querySelector('input[name="uf"]');
    const senhaInput = document.querySelector('input[name="senha"]');
    const confirmarSenhaInput = document.querySelector('input[name="confirmar_senha"]');
    const inputFoto = document.getElementById("foto_perfil");
    const previewImg = document.getElementById("previewImagem");
    const btnRemoverFoto = document.getElementById("btnRemoverFoto");

    // Funções de máscaras
    function aplicarMascara(input, mascaraFunc) {
        input?.addEventListener("input", function () {
            this.value = mascaraFunc(this.value);
        });
    }

    function mascaraCPF(v) {
        v = v.replace(/\D/g, "").slice(0, 11);
        v = v.replace(/(\d{3})(\d)/, "$1.$2");
        v = v.replace(/(\d{3})(\d)/, "$1.$2");
        v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
        return v;
    }

    function mascaraTelefone(v) {
        v = v.replace(/\D/g, "").slice(0, 11);
        v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
        v = v.replace(/(\d{5})(\d{1,4})$/, "$1-$2");
        return v;
    }

    function mascaraData(v) {
        v = v.replace(/\D/g, "").slice(0, 8);
        if (v.length >= 5) {
            v = v.replace(/(\d{2})(\d{2})(\d{1,4})/, "$1/$2/$3");
        } else if (v.length >= 3) {
            v = v.replace(/(\d{2})(\d{1,2})/, "$1/$2");
        }
        return v;
    }

    function mascaraCEP(v) {
        v = v.replace(/\D/g, "").slice(0, 8);
        return v.replace(/(\d{5})(\d)/, "$1-$2");
    }

    aplicarMascara(cpfInput, mascaraCPF);
    aplicarMascara(telInput, mascaraTelefone);
    aplicarMascara(dataInput, mascaraData);
    aplicarMascara(cepInput, mascaraCEP);

    // Preenchimento automático do endereço via ViaCEP
    cepInput?.addEventListener("blur", async function () {
        const cep = this.value.replace(/\D/g, "");
        if (cep.length !== 8) return;

        try {
            const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
            const data = await response.json();

            if (data.erro) {
                alert("CEP não encontrado!");
                return;
            }

            enderecoInput.value = data.logradouro || "";
            bairroInput.value = data.bairro || "";
            cidadeInput.value = data.localidade || "";
            ufInput.value = data.uf || "";
        } catch (error) {
            console.error("Erro ao buscar CEP:", error);
            alert("Erro ao consultar CEP. Tente novamente.");
        }
    });

    // Validação de senha
    function validarFormulario() {
        if (!senhaInput?.value || !confirmarSenhaInput?.value) {
            msgDiv.textContent = "Preencha ambos os campos de senha.";
            msgDiv.style.color = "red";
            return false;
        }

        if (senhaInput.value !== confirmarSenhaInput.value) {
            msgDiv.textContent = "As senhas não coincidem.";
            msgDiv.style.color = "red";
            return false;
        }

        return true;
    }

    // Envio do formulário
    form?.addEventListener("submit", function (event) {
        event.preventDefault();

        if (!validarFormulario()) return;

        const dados = new FormData(form);

        fetch("../backend/processa_cadastro.php", {
            method: "POST",
            body: dados
        })
        .then(response => response.text())
        .then(texto => {
            const resposta = texto.trim();
            console.log("Resposta recebida:", resposta);

            msgDiv.textContent = resposta;
            const sucesso = resposta.toLowerCase().includes("cadastro realizado com sucesso");
            msgDiv.style.color = sucesso ? "green" : "red";

            // Redireciona após 2 segundos se o cadastro foi bem-sucedido
            if (sucesso) {
                setTimeout(() => {
                    window.location.href = "../frontend/login.php"; // Altere para o caminho real da sua página de login
                }, 2000);
            }
        })
        .catch(error => {
            msgDiv.textContent = "Erro ao conectar com o servidor.";
            msgDiv.style.color = "red";
            console.error("Erro:", error);
        });

    });

    // Preview da imagem de perfil
    inputFoto?.addEventListener("change", function () {
        const arquivo = this.files[0];
        if (arquivo) {
            const leitor = new FileReader();
            leitor.onload = function (e) {
                previewImg.src = e.target.result;
            };
            leitor.readAsDataURL(arquivo);
        }
    });

    btnRemoverFoto?.addEventListener("click", function () {
        inputFoto.value = "";
        previewImg.src = "../imagens_usuarios/padrao.png";
    });
});
