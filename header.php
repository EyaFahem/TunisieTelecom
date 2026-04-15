    

<header class="navbar">
  
     <div class="left">
        <img src="/TunisieTelecom/tt.jpg" alt="Logo" class="logo">
        <span class="title">Tunisie Telecom</span>
    </div>
    <div class="center">
        <a href="/TunisieTelecom/acceuil.php" >Home</a>
        <a href="/TunisieTelecom/connexion/gerer_admins.php" >Gérer les Administrateurs</a>
        <a href="/TunisieTelecom/connexion/gerer_stagaires.php" >Gérer les Stagaires</a>
        <a href="/TunisieTelecom/gestion_sites/sites.php" > Les Sites</a>
        
    </div>
    <div class="right">
        <a href="?logout=true" class="logout-btn">Déconnecter</a>                                

    </div>




    <style>
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 4px 30px;
    background-color: white;
}

.left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo {
    width: 80px;
    height: 80px;
}

.title {
    font-weight: bold;
    font-size: 18px;
}

.center a {
    margin: 0 10px;
    text-decoration: none;
    font-weight: bold;
    color: #003366;
}

.center a:hover {
    text-decoration: none;
    color: #1695d4ff;
    
}

.logout-btn {
    background-color: #5ca0d3;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: bold;
}

.logout-btn:hover {
    background-color: #e67512ff;
  
}


    </style>
   
</header>
