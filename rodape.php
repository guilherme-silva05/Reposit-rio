<hr style="margin-top: 40px; border: 0; border-top: 1px solid #ccc;">
    <footer style="text-align: center; padding: 15px ; color: #777;
    
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: #0077cc;
    color: white;

    ">
        <p>&copy; <?php echo date('Y'); ?> - Sistema de Agenda de Contatos. Todos os direitos reservados.</p>
    </footer>

    <script>
        const btnTheme = document.getElementById('toggle-theme');
        
        // Verifica se o usuário já tinha uma preferência salva anteriormente
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            btnTheme.textContent = 'Modo Claro';
        }

        // Evento de clique no botão do navbar
        btnTheme.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                btnTheme.textContent = 'Modo Claro';
            } else {
                localStorage.setItem('theme', 'light');
                btnTheme.textContent = 'Modo Escuro';
            }
        });
    </script>
</body>
</html>