<?php
include("templates/header.php");
?>



<section class="py-5 bg-white">
  <div class="container" style="max-width: 600px;">


    <div class="text-center mb-4">
      <h2 class="fw-bold text-dark">Contato NexusTech</h2>
      <p class="text-muted">Tem alguma dúvida? Envie uma mensagem para nós!</p>
    </div>


    <form id="formContato" class="p-4 border rounded shadow-sm bg-light">

      <div class="mb-3">
        <label for="nome" class="form-label fw-semibold text-dark">Nome</label>
        <input type="text" class="form-control" id="nome" placeholder="Seu nome" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label fw-semibold text-dark">E-mail</label>
        <input type="email" class="form-control" id="email" placeholder="seuemail@email.com" required>
      </div>

      <div class="mb-3">
        <label for="mensagem" class="form-label fw-semibold text-dark">Mensagem</label>
        <textarea class="form-control" id="mensagem" rows="4" placeholder="Digite sua mensagem aqui..." required></textarea>
      </div>


      <button type="submit" class="btn w-100 fw-bold text-white" style="background-color: #02680e;">
        Enviar Mensagem
      </button>

    </form>

  </div>
</section>


<script>
  const formulario = document.getElementById('formContato');


  formulario.addEventListener('submit', function(evento) {
    evento.preventDefault();

    alert('Mensagem enviada com sucesso para a NexusTech!');


    formulario.reset();
  });
</script>




<?php
include("templates/footer.php");
?>