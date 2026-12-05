  </main>

  <footer class="footer">
    <div class="container">
      <div class="footer-bottom">
        &copy; 2026 SEU CUPCAKE — Confeitaria Artesanal. Trabalho do curso de Engenharia de Software.
      </div>
    </div>
  </footer>

  <script>
    // Abre e fecha o menu no celular
    var botaoMenu = document.getElementById('mobileToggle');
    var menu = document.getElementById('navMenu');
    botaoMenu.addEventListener('click', function () {
      menu.classList.toggle('open');
      botaoMenu.setAttribute('aria-expanded', menu.classList.contains('open'));
    });
  </script>
</body>
</html>
