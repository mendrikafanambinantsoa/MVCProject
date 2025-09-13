
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/signUp.css">
    <title>Inscription</title>
    <style>
        .dark-body{
            background-color: #15191b ;
            color: #fff;
            .formulaire-signUp h1 {
                color: #fff;
            }
            #notHaveAaccount{
                color: #fff;
            }
            .remember-forget-password a{
                color: #fff;
            }
            .formulaire-signUp  input[type="text"],input[type="email"],input[type="password"] {
                background: #15191b;
                color: #fff;
            }
        }

        #darkModeSignUp{
            display:none;
        }
        .err-input{
            border:2px solid red;
        }
        .a{
            background:yellow;
        }
    </style>
</head>
<body>
    <div class="pagesignUp">
        <input type="checkbox" name="" id="darkModeSignUp"/>
        <div class="otherside"></div>
        <div class="formulaire-signUp">
            <div><a href="Home.html" class="close-formulaire-signUp">x</a></div>
            <h1>S'inscrire</h1>
            <p>Veillez remplir les champs pour vous inscrire</p>
            <?php if(session()->getFlashdata('error')): ?>
                <p class="err"><?= session()->getFlashdata('error') ?></p>
            <?php elseif(session()->getFlashdata('success')): ?>
             <p class="success"><?= session()->getFlashdata('success') ?></p>
             <?php endif; ?>
            <form action="<?= base_url('signup/submit') ?>" method="post" enctype="multipart/form-data">
                <span>Votre nom*</span>
                <input type="text" class="btn nameUserSignUp" name="userNameSignUp" placeholder="par ex. Tommy" required/>
                <span>Votre email*</span>
                <input type="email" class="btn" name="userEmailSignUp" placeholder="exemple@exemple.com" required/>
                <span>Votre mot de passe*</span>
                <input type="password" class="btn passwordUserSignUp" name="userPasswordSignUp" placeholder="Mot de passe" required/>
                <span>Votre profil</span>
                <input type="file" name="image" required>
                <select name="userType" id="" required>
                    <option value="membre" class="form-control">Membre</option>
                    <option value="vendeur" class="form-control">Vendeur</option>
                </select>
                <input type="submit" class="btn-inscription" value="Inscription"/>
                <p class="err"></p>
                <div class="alreadyhaveanaccount">
                    <p>J'ai déjà un compte?<a href="Login" id="haveAnaccount">Se connecter</a></p>
                </div>
                <fieldset>
                    <legend>ou</legend>
                </fieldset>
            </form>
            <div class="socialmedia">
                <img src="images/facebook_f_39508a.png" alt="">
                <img src="images/google.png" alt="">
                <img src="images/twitter.png" alt="">
            </div>
        </div>
    </div>
    <script>
        const _getClass=(e)=>document.querySelector(e)
        
        /**
         * regex qui valide au moins 6 caracteres
         */
        function valideInputPassword(chaine){
            const regex=/^.{6,}$/
            return regex.test(chaine)
        }
        function valideInputName(chaine){
            const regex=/^.{3,}$/
            return regex.test(chaine)
        }
        
        // if(valideInputName("ueh5s",4)){ console.log('okii') }
        // else { console.log("nom") }
        const nameUser=_getClass(".nameUserSignUp")
        const passwordUser=_getClass(".passwordUserSignUp")
        
        /**
         * On controle les champs a chaque modification
         */
        passwordUser.addEventListener("input",(e)=>{
            if(!valideInputPassword(e.target.value) && e.target.value.length>0){
                if(!passwordUser.classList.contains("err-input")) passwordUser.classList.add("err-input")
            }
            else passwordUser.classList.remove("err-input")
        })
        nameUser.addEventListener("input",(e)=>{
            if(!valideInputName(e.target.value) && e.target.value.length>0){
                if(!nameUser.classList.contains("err-input")) nameUser.classList.add("err-input")
            }
            else nameUser.classList.remove("err-input")
        })

        // dark mode
        const darkModeSignUp=document.getElementById("darkModeSignUp")
        if(sessionStorage.getItem("isDark")!==null){
            darkModeSignUp.checked=true
            document.body.classList.add("dark-body")
        }
        else{
            darkModeSignUp.checked=false
        }
    </script>
</body>
</html>