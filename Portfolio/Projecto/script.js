document.addEventListener('DOMContentLoaded', function () {
    console.log('🚀 Sistema de Tarefas carregado com sucesso!');

    const taskForm = document.getElementById('taskForm');

    // Efeitos visuais para o formulário

    if (taskForm) {
        const inputs = taskForm.querySelectorAll('input, textarea, select');

        inputs.forEach(input => {
            // Efeito de foco

            input.addEventListener('focus', function () {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function () {
                this.parentElement.classList.remove('focused');
            });
        });

        // Validação em tempo real

        const tituloInput = document.getElementById('titulo');
        if (tituloInput) {
            tituloInput.addEventListener('input', function () {
                if (this.value.length > 0) {
                    this.style.borderColor = '#27ae60';
                } else {
                    this.style.borderColor = '#e74c3c';
                }
            });
        }
    }

    // Animações para as tarefas

    function animateTasks() {
        const taskItems = document.querySelectorAll('.task-item');
        taskItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.1}s`;
            item.classList.add('fade-in');
        });
    }

    // Inicializar animações

    animateTasks();

    // Efeitos de hover melhorados

    const buttons = document.querySelectorAll('.btn, button');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-2px)';
        });

        button.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
        });
    });

    // Confirmação para ações destrutivas

    const deleteButtons = document.querySelectorAll('.btn-excluir, .btn-limpar');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const message = this.classList.contains('btn-limpar')
                ? 'Tem certeza que deseja excluir TODAS as tarefas? Esta ação não pode ser desfeita!'
                : 'Tem certeza que deseja excluir esta tarefa?';

            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // Feedback visual para ações

    const actionButtons = document.querySelectorAll('.btn-concluir, .btn-excluir');
    actionButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            if (!this.classList.contains('btn-excluir') || confirm('Tem certeza?')) {
                this.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            }
        });
    });

    // Efeito de digitação no placeholder

    const titulo = document.getElementById('titulo');
    if (titulo) {
        const placeholders = [
            "Fazer relatório mensal...",
            "Estudar PHP...",
            "Reunião com a equipe...",
            "Comprar material...",
            "Enviar e-mail importante..."
        ];
        let currentIndex = 0;
        let charIndex = 0;
        let isDeleting = false;

        function typeEffect() {
            const currentText = placeholders[currentIndex];

            if (isDeleting) {
                titulo.placeholder = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                titulo.placeholder = currentText.substring(0, charIndex + 1);
                charIndex++;
            }

            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                setTimeout(typeEffect, 2000);
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                currentIndex = (currentIndex + 1) % placeholders.length;
                setTimeout(typeEffect, 500);
            } else {
                setTimeout(typeEffect, isDeleting ? 50 : 100);
            }
        }

        // Iniciar efeito apenas se o campo estiver vazio

        if (!titulo.value) {
            typeEffect();
        }
    }
});

// Adicionar estilos dinâmicos

const dynamicStyles = `
.form-group.focused label {
    color: #3498db;
    transform: translateY(-2px);
}

.form-group.focused input,
.form-group.focused textarea,
.form-group.focused select {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.task-item {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.task-item:hover {
    animation: pulse 2s infinite;
}

/* Scroll personalizado */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #3498db;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #2980b9;
}
`;

const styleSheet = document.createElement('style');
styleSheet.textContent = dynamicStyles;
document.head.appendChild(styleSheet);