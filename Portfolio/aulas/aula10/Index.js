 
    document.addEventListener('DOMContentLoaded', () => {
      const titulo = document.getElementById('titulo');
      const imagem = document.getElementById('computador');
      const msg = document.getElementById('mensagem');

      if (!titulo && !imagem) {
        console.warn('Elementos esperados (titulo ou computador) não encontrados no DOM.');
      }

      if (titulo) {
        titulo.addEventListener('click', () => {
          
          titulo.textContent = titulo.textContent === 'O computador' ? 'The computer' : 'O computador';
        });
      }

      if (imagem && msg) {
        imagem.addEventListener('click', (evento) => {
          
          const rect = imagem.getBoundingClientRect();
          const x = evento.clientX - rect.left;
          const y = evento.clientY - rect.top;
          const largura = imagem.clientWidth;
          const altura = imagem.clientHeight;

          let componente = '';

          if (y < altura * 0.3 && x > largura * 0.3 && x < largura * 0.8) {
            componente = 'Monitor: Exibe as informações e imagens do computador.';
          } else if (y > altura * 0.7 && x > largura * 0.2 && x < largura * 0.8) {
            componente = 'Teclado: Utilizado para digitar comandos e textos.';
          } else if (y > altura * 0.7 && x > largura * 0.8) {
            componente = 'Rato (Mouse): Dispositivo de apontamento usado para selecionar e mover objetos na tela.';
          } else if (x < largura * 0.25) {
            componente = 'CPU (Gabinete): Contém os componentes internos como processador e memória.';
          } else {
            componente = 'Computador: Um dispositivo eletrônico capaz de receber, processar e armazenar informações.';
          }

          msg.textContent = componente;
        });
      } else if (imagem && !msg) {
        console.warn('Imagem presente mas elemento #mensagem não encontrado — mensagem não será exibida.');
      }
    });
