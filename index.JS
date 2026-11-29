async function chamarapi(cep)
{
    const URL = `https://viacep.com.br/ws/${cep}/json/`

    try
    {
        const resp = await fetch(URL);

        if (resp.status == 200)
        {
            const dados = await resp.json();
            console.log(dados)

            if (dados.erro)
            {
                alert("CEP inválido! Este CEP não existe!")
                return
            }

            document.getElementById("Estado").value = dados.uf
            document.getElementById("Cidade").value = dados.localidade
            document.getElementById("Bairro").value = dados.bairro
            document.getElementById("Logradouro").value = dados.logradouro
        }
        else
        {
            alert("Não foi possível consultar o CEP. Tente novamente.")
        }
    }
    catch (erro)
    {
        alert("Sem conexão com o serviço de CEP. Tente novamente.")
    }
}

async function bora() {
    const cep_digitado = document.getElementById("CEP").value
    if (cep_digitado.length == 8)
    {
    chamarapi(cep_digitado)
    }
    else
    {
    alert("O CEP deve ter 8 digitos!")
    }
}
