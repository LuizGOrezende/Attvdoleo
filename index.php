<style>
.text{
    flex: 1; 
    display: flex;
    justify-content: center; 
    align-items: center; 
    height: 100vh;
    margin: 0;
    flex-direction: column;
    gap: 10px;
    color: #444;
}
header{
    background-color: #acadad;
    color: white;
    padding: 20px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

header h1{
    margin: 0;
}

form{
    margin-top: 0;
    display: flex;
    align-items: center;
    gap: 5px;
}

input{
    padding: 8px;
    border: none;
    border-radius: 5px;
    margin: 5px;
}

button{
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    background-color: white;
    color: #5d6373;
    font-weight: bold;
    cursor: pointer;
}

button:hover{
    background-color: #eaeaea;
}
.menu-lateral{
    width: 200px;
    height: 100vh;
    background-color: #acadad;
    padding-top: 20px;
}

.menu-lateral a{
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
}

.menu-lateral a:hover{
    background-color: #5b7ccc;
}
.container{
    display: flex;
}

.public-box{
    background-color: #f0f0f0;
    border-radius: 10px;
    padding: 30px 50px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.public-box p{
    color: #666;
    font-size: 15px;
}
</style>
<header>
    <h1>Bem-vindo ao Portal</h1>
    <form method="POST" action="proc.php">
        Login: <input type="text" name="Login" placeholder="Usuário">
        Senha: <input type="password" name="Senha" placeholder="Senha">
        <button type="submit">Entrar</button>
    </form>
</header>
<div class="container">
    <div class="menu-lateral">
        <a href="index.php">🏠 Início</a>
    </div>
    <div class="text">
        <div class="public-box">
            <h2>📢 Conteúdo Público</h2>
            <p>Você está acessando como visitante.</p>
            <p>Faça login para acessar mais funcionalidades.</p>
        </div>
    </div>
</div>
