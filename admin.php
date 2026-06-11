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
}
header{
    background-color: #cf1d1d;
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

.header-links{
    display: flex;
    gap: 15px;
    align-items: center;
}

.header-links a{
    color: white;
    text-decoration: none;
    font-weight: bold;
    padding: 6px 12px;
    border-radius: 5px;
    background-color: rgba(255,255,255,0.2);
}

.header-links a:hover{
    background-color: rgba(255,255,255,0.35);
}

.menu-lateral{
    width: 200px;
    height: 100vh;
    background-color: #cf1d1d;
    padding-top: 20px;
}

.menu-lateral a{
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
}

.menu-lateral a:hover{
    background-color: #983434;
}
.container{
    display: flex;
}

.admin-box{
    background-color: #fff3f3;
    border-left: 5px solid #cf1d1d;
    border-radius: 10px;
    padding: 30px 50px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(207,29,29,0.15);
}

.admin-box p{
    color: #666;
    font-size: 15px;
}
</style>
<header>
    <h1>👤 Olá, Admin!</h1>
    <div class="header-links">
        <a href="#">🔐 Login</a>
        <a href="#">⚙️ Configurações</a>
    </div>
</header>
<div class="container">
    <div class="menu-lateral">
        <a href="index.php">🏠 Início</a>
        <a href="#">👥 Gerenciar Usuários</a>
        <a href="#">📊 Relatórios</a>
        <a href="#">⚙️ Configurações</a>
        <a href="#">🔒 Permissões</a>
    </div>
    <div class="text">
        <div class="admin-box">
            <h2> Painel do Administrador</h2>
            <p>Você tem acesso total ao sistema.</p>
            <p>Gerencie usuários, relatórios e configurações.</p>
        </div>
    </div>
</div>
