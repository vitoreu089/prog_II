// Confirma a exclusão antes de enviar a solicitação ao PHP.
document.querySelectorAll('form.excluir').forEach(form => {
    form.addEventListener('submit', event => {
        if (!confirm(form.dataset.confirmacao || 'Deseja excluir este registro?')) event.preventDefault();
    });
});

// Cadastro: CPF/CNPJ, municípios do IBGE e endereço do ViaCEP.
const formCliente = document.getElementById('form-cliente');
if (formCliente) {
    const documento = document.getElementById('documento');
    const tipo = document.getElementById('tipo');
    const retornoDoc = document.getElementById('retorno-documento');
    const uf = document.getElementById('uf');
    const cidade = document.getElementById('cidade');
    const manual = document.getElementById('cidade-manual');
    const retornoCidades = document.getElementById('retorno-cidades');
    const municipios = new Map();
    const codigosUF = {AC:12, AL:27, AP:16, AM:13, BA:29, CE:23, DF:53, ES:32, GO:52, MA:21, MT:51, MS:50, MG:31, PA:15, PB:25, PR:41, PE:26, PI:22, RJ:33, RN:24, RS:43, RO:11, RR:14, SC:42, SP:35, SE:28, TO:17};
    let consulta = 0;

    function ajustarDocumento() {
        documento.inputMode = tipo.value === 'PF' ? 'numeric' : 'text';
        retornoDoc.textContent = 'Validação dos dígitos, sem consulta cadastral.';
        retornoDoc.className = 'form-text';
    }
    tipo.addEventListener('change', ajustarDocumento);
    documento.addEventListener('input', ajustarDocumento);
    ajustarDocumento();
    async function validarDocumento() {
        const valor = documento.value;
        const pessoa = tipo.value;
        if (!valor.trim()) return;
        retornoDoc.textContent = 'Verificando...';
        try {
            const resposta = await fetch(formCliente.dataset.validacao, {
                method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': formCliente.querySelector('[name="_token"]').value},
                body: JSON.stringify({tipo: pessoa, documento: valor})
            });
            if (!resposta.ok) throw new Error('Falha na validação');
            const dados = await resposta.json();
            if (documento.value !== valor || tipo.value !== pessoa) return;
            retornoDoc.textContent = dados.mensagem;
            retornoDoc.className = 'form-text ' + (dados.valido ? 'text-success' : 'text-danger');
        } catch (erro) {
            if (documento.value === valor && tipo.value === pessoa) retornoDoc.textContent = 'Não foi possível consultar. O documento será verificado ao salvar.';
        } 
    }
    documento.addEventListener('blur', validarDocumento);

    async function consultarJson(url) {
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 10000);
        try {
            const resposta = await fetch(url, {signal: controller.signal});
            if (!resposta.ok) throw new Error('Falha na consulta');
            return await resposta.json();
        } finally { clearTimeout(timeout); }
    }
    function modoManual(ativo, valor = '') {
        manual.hidden = !ativo;
        manual.disabled = !ativo;
        cidade.hidden = ativo;
        cidade.disabled = ativo;
        if (ativo) {
            cidade.removeAttribute('name');
            manual.name = 'cidade';
            manual.value = valor;
        } else {
            manual.removeAttribute('name');
            cidade.name = 'cidade';
        }
    }
    async function carregarCidades(estado, selecionada = '') {
        const numero = ++consulta;
        modoManual(false);
        cidade.replaceChildren(new Option('Selecione', ''));
        if (selecionada) cidade.add(new Option(selecionada, selecionada, true, true));
        if (!estado) {
            modoManual(true, selecionada);
            retornoCidades.textContent = 'Selecione o estado para listar as cidades.';
            return;
        }
        retornoCidades.textContent = 'Carregando municípios...';
        try {
            if (!municipios.has(estado)) {
                const lista = await consultarJson(`https://servicodados.ibge.gov.br/api/v1/localidades/estados/${codigosUF[estado]}/municipios`);
                if (!Array.isArray(lista) || !lista.length) throw new Error('Municípios indisponíveis');
                municipios.set(estado, lista.map(item => item.nome).sort((a,b) => a.localeCompare(b, 'pt-BR')));
            }
            if (numero !== consulta) return;
            const nomes = municipios.get(estado);
            const atual = cidade.value;
            cidade.replaceChildren(new Option('Selecione', ''));
            nomes.forEach(nome => cidade.add(new Option(nome, nome)));
            if (atual && !nomes.includes(atual)) cidade.add(new Option(atual + ' (cadastro anterior)', atual));
            cidade.value = atual;
            retornoCidades.textContent = 'Municípios consultados na API do IBGE.';
        } catch (erro) {
            if (numero !== consulta) return;
            modoManual(true, cidade.value);
            retornoCidades.textContent = 'IBGE indisponível. Digite a cidade manualmente.';
        }
    }
    uf.addEventListener('change', () => carregarCidades(uf.value));
    carregarCidades(uf.value, cidade.value);

    const botao = document.getElementById('buscar-cep');
    botao.addEventListener('click', async () => {
        const campoCep = document.getElementById('cep');
        const retorno = document.getElementById('retorno-cep');
        const cep = campoCep.value.replace(/\D/g, '');
        if (cep.length !== 8) {
            retorno.textContent = 'Informe um CEP com 8 dígitos.';
            return;
        }
        botao.disabled = true;
        retorno.textContent = 'Consultando CEP...';
        try {
            const endereco = await consultarJson(`https://viacep.com.br/ws/${cep}/json/`);
            if (campoCep.value.replace(/\D/g, '') !== cep) {
                retorno.textContent = 'CEP alterado. Faça uma nova consulta.';
                return;
            }
            if (endereco.erro) {
                retorno.textContent = 'CEP não encontrado. Confira ou preencha manualmente.';
                return;
            }
            document.getElementById('logradouro').value = endereco.logradouro || '';
            document.getElementById('bairro').value = endereco.bairro || '';
            uf.value = endereco.uf || '';
            await carregarCidades(uf.value, endereco.localidade || '');
            retorno.textContent = 'Endereço encontrado. Confira e complete os dados.';
        } catch (erro) {
            retorno.textContent = 'Não foi possível consultar o CEP. Preencha o endereço manualmente.';
        } finally { botao.disabled = false; }
    });
}

// MediaDevices: captura uma foto localmente e a coloca no campo de arquivo.
const formFoto = document.getElementById('form-foto');
if (formFoto) {
    const foto = document.getElementById('foto');
    const video = document.getElementById('camera');
    const abrir = document.getElementById('abrir-camera');
    const capturar = document.getElementById('capturar-foto');
    const fechar = document.getElementById('fechar-camera');
    const preview = document.getElementById('preview-foto');
    const retorno = document.getElementById('retorno-camera');
    let stream = null;
    let urlFoto = null;
    function pararCamera() {
        if (stream) stream.getTracks().forEach(track => track.stop());
        stream = null;
        video.srcObject = null;
        video.hidden = capturar.hidden = fechar.hidden = true;
        abrir.disabled = false;
    }
    function mostrarFoto() {
        if (urlFoto) URL.revokeObjectURL(urlFoto);
        urlFoto = null;
        preview.hidden = true;
        foto.setCustomValidity('');
        if (!foto.files.length) return;
        if (foto.files[0].size > 5 * 1024 * 1024) {
            foto.setCustomValidity('O limite é de 5 MB por imagem.');
            retorno.textContent = 'A imagem ultrapassa 5 MB.';
            return;
        }
        urlFoto = URL.createObjectURL(foto.files[0]);
        preview.src = urlFoto;
        preview.hidden = false;
        retorno.textContent = 'Confira a foto e clique em Enviar foto.';
    }
    foto.addEventListener('change', () => { pararCamera(); mostrarFoto(); });
    abrir.addEventListener('click', async () => {
        if (!navigator.mediaDevices?.getUserMedia) {
            retorno.textContent = 'Câmera indisponível. Use HTTPS ou localhost, ou selecione uma foto.';
            return;
        }
        abrir.disabled = true;
        try {
            stream = await navigator.mediaDevices.getUserMedia({video: {facingMode: {ideal: 'environment'}}, audio: false});
            video.srcObject = stream;
            video.hidden = capturar.hidden = fechar.hidden = false;
            capturar.disabled = true;
            await video.play();
            capturar.disabled = false;
            retorno.textContent = 'Posicione o documento e capture a foto.';
        } catch (erro) {
            pararCamera();
            retorno.textContent = 'Não foi possível abrir a câmera. Confira a permissão ou selecione uma foto.';
        }
    });
    capturar.addEventListener('click', () => {
        if (!video.videoWidth || !video.videoHeight) return;
        const canvas = document.createElement('canvas');
        const escala = Math.min(1, 1920 / Math.max(video.videoWidth, video.videoHeight));
        canvas.width = Math.round(video.videoWidth * escala);
        canvas.height = Math.round(video.videoHeight * escala);
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        pararCamera();
        canvas.toBlob(blob => {
            if (!blob) { retorno.textContent = 'Falha na captura.'; return; }
            try {
                const arquivos = new DataTransfer();
                arquivos.items.add(new File([blob], `documento-${Date.now()}.jpg`, {type: 'image/jpeg'}));
                foto.files = arquivos.files;
                mostrarFoto();
            } catch (erro) {
                retorno.textContent = 'Captura não suportada neste navegador. Selecione uma foto.';
            }
        }, 'image/jpeg', 0.9);
    });
    fechar.addEventListener('click', pararCamera);
    formFoto.addEventListener('submit', pararCamera);
    window.addEventListener('pagehide', () => { pararCamera(); if (urlFoto) URL.revokeObjectURL(urlFoto); });
}
