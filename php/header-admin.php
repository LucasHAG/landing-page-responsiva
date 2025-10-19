<style>
.tooltip-container {
    position: relative;
    display: inline-block;
}

.tooltip-text {
    visibility: hidden;
    opacity: 0;
    position: absolute;
    background-color: black;
    color: white;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 14px;
    white-space: nowrap;
    bottom: -30px;
    left: 50%;
    transform: translateX(-50%);
    transition: opacity 0.3s ease;
    z-index: 10;
}

.tooltip-container:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}
</style>

<header>
    <nav>
        <a href="index.php" class="logo">
            <img src="imagens/logo.png" alt="Logo da ICLAD Magazine">
        </a>

        <form action="pesquisa.php" method="GET" class="search-bar">
            <input type="text" name="q" placeholder="Pesquisar produto..." required>
            <button type="submit"><img src="imagens/lupa.svg" alt="Buscar"></button>
        </form>

        <a href="admin-perfil.php" class="login-link">Perfil Administrativo</a>

        <a href="admin-pedidos.php" class="cart-icon tooltip-container">
            <img src="imagens/pedidos.png" alt="Pedidos Realizados">
            <span class="tooltip-text">Pedidos Realizados</span>
        </a>
    </nav>
</header>
