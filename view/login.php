<?php ob_start(); ?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;800&display=swap');

.auth-page-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
    font-family: 'Montserrat', sans-serif;
}

.auth-container {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 14px 28px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
    width: 768px;
    max-width: 100%;
    min-height: 480px;
}

.auth-container h1 {
    font-weight: bold;
    margin: 0;
    color: #54b4a4;
}

.auth-container h1.white {
    color: #fff;
}

.auth-container p {
    font-size: 14px;
    font-weight: 100;
    line-height: 20px;
    letter-spacing: 0.5px;
    margin: 20px 0 30px;
}

.auth-container span {
    font-size: 12px;
    color: #a0a5a8;
}

.auth-container a {
    color: #333;
    font-size: 14px;
    text-decoration: none;
    margin: 15px 0;
}

.auth-container button {
    border-radius: 20px;
    border: 1px solid #54b4a4;
    background-color: #54b4a4;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: bold;
    padding: 12px 45px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
    cursor: pointer;
    margin-top: 15px;
}

.auth-container button:active {
    transform: scale(0.95);
}

.auth-container button:focus {
    outline: none;
}

.auth-container button.ghost {
    background-color: transparent;
    border-color: #FFFFFF;
}

.auth-container form {
    background-color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 50px;
    height: 100%;
    text-align: center;
}

.auth-container input {
    background-color: #eee;
    border: none;
    padding: 12px 15px;
    margin: 8px 0;
    width: 100%;
    border-radius: 5px;
}

.form-container {
    position: absolute;
    top: 0;
    height: 100%;
    transition: all 0.6s ease-in-out;
}

.sign-in-container {
    left: 0;
    width: 50%;
    z-index: 2;
}

.auth-container.right-panel-active .sign-in-container {
    transform: translateX(100%);
}

.sign-up-container {
    left: 0;
    width: 50%;
    opacity: 0;
    z-index: 1;
}

.auth-container.right-panel-active .sign-up-container {
    transform: translateX(100%);
    opacity: 1;
    z-index: 5;
    animation: show 0.6s;
}

@keyframes show {
    0%, 49.99% {
        opacity: 0;
        z-index: 1;
    }
    50%, 100% {
        opacity: 1;
        z-index: 5;
    }
}

.overlay-container {
    position: absolute;
    top: 0;
    left: 50%;
    width: 50%;
    height: 100%;
    overflow: hidden;
    transition: transform 0.6s ease-in-out;
    z-index: 100;
}

.auth-container.right-panel-active .overlay-container{
    transform: translateX(-100%);
}

.overlay {
    background: #54b4a4;
    background: -webkit-linear-gradient(to right, #459a8c, #54b4a4);
    background: linear-gradient(to right, #459a8c, #54b4a4);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: 0 0;
    color: #FFFFFF;
    position: relative;
    left: -100%;
    height: 100%;
    width: 200%;
    transform: translateX(0);
    transition: transform 0.6s ease-in-out;
}

.auth-container.right-panel-active .overlay {
    transform: translateX(50%);
}

.overlay-panel {
    position: absolute;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 0 40px;
    text-align: center;
    top: 0;
    height: 100%;
    width: 50%;
    transform: translateX(0);
    transition: transform 0.6s ease-in-out;
}

.overlay-left {
    transform: translateX(-20%);
}

.auth-container.right-panel-active .overlay-left {
    transform: translateX(0);
}

.overlay-right {
    right: 0;
    transform: translateX(0);
}

.auth-container.right-panel-active .overlay-right {
    transform: translateX(20%);
}

.social-container {
    margin: 20px 0;
}

.social-container a {
    border: 1px solid #DDDDDD;
    border-radius: 50%;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    margin: 0 5px;
    height: 40px;
    width: 40px;
    color: #333;
}
.social-container a:hover {
    background-color: #54b4a4;
    color: white;
    border-color: #54b4a4;
}
</style>

<div class="auth-page-wrapper">
    <div class="auth-container" id="authContainer">
        
        <div class="form-container sign-up-container">
            <form action="/register" method="POST">
                <h1>Criar Conta</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social"><i class="bi bi-google"></i></a>
                    <a href="#" class="social"><i class="bi bi-linkedin"></i></a>
                </div>
                <span>ou use seu e-mail para registro:</span>
                <input type="text" name="name" placeholder="Nome" required />
                <input type="email" name="email" placeholder="E-mail" required />
                <input type="password" name="password" placeholder="Senha" required />
                <button type="submit">Cadastrar-se</button>
            </form>
        </div>
        
        <div class="form-container sign-in-container">
            <form action="/login" method="POST">
                <h1>Entrar</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social"><i class="bi bi-google"></i></a>
                    <a href="#" class="social"><i class="bi bi-linkedin"></i></a>
                </div>
                <span>ou use sua conta de e-mail:</span>
                
                <?php if(isset($error)): ?>
                    <span style="color: red; margin-bottom:10px; font-size:12px; font-weight:bold;"><?= htmlspecialchars($error) ?></span>
                <?php endif; ?>

                <input type="email" name="email" placeholder="E-mail" required />
                <input type="password" name="password" placeholder="Senha" required />
                <a href="#">Esqueceu sua senha?</a>
                <button type="submit">Entrar</button>
            </form>
        </div>
        
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1 class="white">Bem-vindo de Volta!</h1>
                    <p>Para se manter conectado conosco, faça login com suas informações de acesso</p>
                    <button class="ghost" id="signIn">Entrar</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1 class="white">Olá, Amigo(a)!</h1>
                    <p>Insira seus dados pessoais e comece a sua jornada conosco</p>
                    <button class="ghost" id="signUp">Cadastrar-se</button>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const container = document.getElementById('authContainer');

        if (signUpButton && signInButton && container) {
            signUpButton.addEventListener('click', (e) => {
                e.preventDefault();
                container.classList.add("right-panel-active");
            });

            signInButton.addEventListener('click', (e) => {
                e.preventDefault();
                container.classList.remove("right-panel-active");
            });
        }

        // Se for renderizado como a página de registro, já ativa a animação para o painel de registro.
        <?php if ($_SERVER['REQUEST_URI'] == '/register'): ?>
            container.classList.add("right-panel-active");
        <?php endif; ?>
    });
</script>

<?php 
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
