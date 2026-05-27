// Obtém todos os passos do formulário
const formSteps = document.querySelectorAll('.form-step');
// Obtém todos os indicadores de progresso
const progressSteps = document.querySelectorAll('.progress-step');
// Obtém o formulário
const form = document.getElementById('multi-step-form');

// Obtém os botões de navegação
const nextButton = document.querySelector('.next-btn');
const prevButton = document.querySelector('.prev-btn');
const submitButton = document.querySelector('.submit-btn');

let currentStep = 0;

// Função para mostrar o passo atual e esconder os outros
function showStep(stepIndex) {
    // Esconde todos os passos do formulário
    formSteps.forEach(step => {
        step.classList.remove('active');
    });

    // Exibe o passo atual
    formSteps[stepIndex].classList.add('active');

    // Atualiza a barra de progresso
    updateProgressBar(stepIndex);
}

// Função para atualizar os botões de navegação
function updateButtons() {
    // Esconde o botão "Voltar" no primeiro passo
    if (currentStep === 0) {
        prevButton.classList.add('hidden');
    } else {
        prevButton.classList.remove('hidden');
    }

    // Altera o botão "Próximo" para "Enviar" no último passo
    if (currentStep === formSteps.length - 1) {
        nextButton.classList.add('hidden');
        submitButton.classList.remove('hidden');
    } else {
        nextButton.classList.remove('hidden');
        submitButton.classList.add('hidden');
    }
}

// Função para atualizar a barra de progresso
function updateProgressBar(stepIndex) {
    progressSteps.forEach((step, index) => {
        if (index <= stepIndex) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
}

// Função para validar o passo atual
function validateStep() {
    // Obtém o passo atual
    const currentStepElement = formSteps[currentStep];
    // Encontra todos os campos obrigatórios dentro do passo atual
    const requiredInputs = currentStepElement.querySelectorAll('[required]');

    let isValid = true;
    requiredInputs.forEach(input => {
        if (input.type === 'radio' || input.type === 'checkbox') {
            const radioGroupName = input.name;
            const radios = document.querySelectorAll(`[name="${radioGroupName}"]`);
            if (!Array.from(radios).some(radio => radio.checked)) {
                isValid = false;
                // Adiciona um estilo visual de erro, se necessário
                // Ex: input.parentElement.classList.add('error');
            }
        } else if (!input.value.trim()) {
            isValid = false;
            // Ex: input.classList.add('error-border');
        }
    });

    return isValid;
}

// Adiciona o evento de clique para o botão "Próximo"
nextButton.addEventListener('click', () => {
    // Só avança se o passo atual for válido
    if (validateStep()) {
        if (currentStep < formSteps.length - 1) {
            currentStep++;
            showStep(currentStep);
            updateButtons();
        }
    } else {
        alert('Por favor, preencha todos os campos obrigatórios para continuar.');
    }
});

// Adiciona o evento de clique para o botão "Voltar"
prevButton.addEventListener('click', () => {
    if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
        updateButtons();
    }
});

// Adiciona o evento de submissão do formulário
form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (validateStep()) {
        // Lógica para enviar o formulário para o backend
        alert('Formulário enviado com sucesso!');
        // Aqui você faria uma requisição AJAX para enviar os dados
        // const formData = new FormData(form);
        // fetch('seu-endpoint-de-submissao', {
        //     method: 'POST',
        //     body: formData
        // });
        // Ou limpar o formulário e resetar o estado
        form.reset();
        currentStep = 0;
        showStep(currentStep);
        updateButtons();
    } else {
        alert('Por favor, preencha todos os campos obrigatórios para enviar.');
    }
});

// Inicializa o formulário no primeiro passo
showStep(currentStep);
updateButtons();

