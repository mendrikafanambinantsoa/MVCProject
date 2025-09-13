<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/csslogin.css">
    <style>
        .dark-body{
            background-color: #15191b ;
            color: #fff;
            .formulaire-login h1 {
                color: #fff;
            }
            #notHaveAaccount{
                color: #fff;
            }
            .remember-forget-password a{
                color: #fff;
            }
            .formulaire-login input[type="text"],input[type="email"],input[type="password"] {
                background: #15191b;
                color: #fff;
            }
        }

        #darkModeLogin{
            display:none;
        }
    </style>
</head>
<body>
    <div class="pagelogin">
        <input type="checkbox" name="" id="darkModeLogin"/>
        <div class="otherside"></div>
        <div class="formulaire-login">
            <div><a href="Home.html" class="close-formulaire-login">x</a></div>
            <h1>Se connecter</h1>
            <p>Connectez vous pour acceder a votre compte</p>
            <?php if(session()->getFlashdata('error')): ?>
                <p class="err"><?= session()->getFlashdata('error') ?></p>
            <?php endif; ?>

            <form action="<?= base_url('login/auth') ?>" method="post">
                
                <input type="email" class="btn" name="userEmailLogin" placeholder="Adresse e-mail" required/>

                <input type="password" class="btn" name="userPasswordLogin" placeholder="Mot de passe" required/>

                <div class="remember-forget-password">
                    <input type="checkbox" class=""><label>S'en souvenir</label>
                    <a href="">Mot de passe oublié?</a>
                </div>

                <input type="submit" class="btn-connexion" value="Connexion"/>
                <p class="err"></p>

                <div class="nothaveanaccount">
                    <p>Vous n'avez pas un compte?<a href="SignUp" id="notHaveAaccount">S'inscrire</a></p>
                </div>
            </form>
        </div>
    </div>
    <script>
        const darkModeLogin=document.getElementById("darkModeLogin")
        if(sessionStorage.getItem("isDark")!==null){
            darkModeLogin.checked=true
            document.body.classList.add("dark-body")
        }
        else{
            darkModeLogin.checked=false
        }
    </script>
</body>
</html>