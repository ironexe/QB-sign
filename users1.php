<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/x-icon" href="qb.jpg">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>utilisateurs</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


</head>
<script>
function toggleContentVisibility(eyeIcon) {
        const cellToHide = eyeIcon.parentElement.parentElement.querySelector(".cellToHide");
        const password = "y"; 

        const isVisible = cellToHide.style.visibility === "visible";

        if (isVisible) {
            cellToHide.style.visibility = "hidden";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        } else {
            const enteredPassword = prompt("Entrer le Mot de Passe pour continuer :");

            if (enteredPassword === password) {
                cellToHide.style.visibility = "visible";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            } else {
                cellToHide.style.visibility = "hidden";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            }
        }
    }
    function confirmDelete() {
        const enteredPassword = prompt("Entrer le Mot de Passe pour continuer : ");
        const password = "y"; 

        if (enteredPassword !== password) {
            alert("Echec! Veuillez reessayez.");
            return false;
        }

        return true; 
    }
</script>
<style>
  li{
    
    text-decoration: none;
    display: inline;
    padding: 50px;
}
.buttons-container {
  display: flex; /* Use flexbox to place buttons in a row */
  justify-content: center; /* Center the buttons horizontally */
  margin-top: px;
}
    .button-64 {
  margin-left: 80px;
  margin-left: 30px;
  min-width: 196px;
  margin-top: 50px;
  background-image: linear-gradient(144deg,rgb(179, 146, 26), #e4de1b 50%,#9ee721);
  border: 0;
  border-radius: 8px;
  box-shadow: rgba(151, 65, 252, 0.2) 0 15px 30px -5px;
  box-sizing: border-box;
  color: #ffffff;
  display: flex;
  font-family: Phantomsans, sans-serif;
  font-size: 2022px;
  justify-content: center;
  line-height: 1em;
  max-width: 100%;
  min-width: 140px;
  padding: 3px;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  cursor: pointer;
}

.button-64:active,
.button-64:hover {
  color: #000000;
  outline: 0;
}

.button-64 span {
  background-color: rgb(0, 0, 0);
  padding: 15px 24px;
  border-radius: 6px;
  width: 100%;
  height: 45%;
  transition: 300ms;
}

.button-64:hover span {
  background: none;
}

@media (min-width: 768px) {
  .button-64 {
    font-size: 24px;
    min-width: 196px;
  }
  .boutton-64 {
  margin-left: 500px;
  min-width: 196px;
  margin-top: 50px;
  background-image: linear-gradient(144deg,rgb(179, 146, 26), #e4de1b 50%,#9ee721);
  border: 0;
  border-radius: 8px;
  box-shadow: rgba(151, 65, 252, 0.2) 0 15px 30px -5px;
  box-sizing: border-box;
  color: #ffffff;
  display: flex;
  font-family: Phantomsans, sans-serif;
  font-size: 2022px;
  justify-content: center;
  line-height: 1em;
  max-width: 100%;
  min-width: 140px;
  padding: 3px;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  white-space: nowrap;
  cursor: pointer;
}

.boutton-64:active,
.boutton-64:hover {
  color: #000000;
  outline: 0;
}

.boutton-64 span {
  background-color: rgb(0, 0, 0);
  padding: 15px 24px;
  border-radius: 6px;
  width: 100%;
  height: 45%;
  transition: 300ms;
}

.boutton-64:hover span {
  background: none;
}

@media (min-width: 768px) {
  .boutton-64 {
    font-size: 24px;
    min-width: 196px;
  }
}
.phone-input {
      display: flex;
    }

.phone-input input {
      flex: 1;
      margin: 5px;
      padding: 10px;
      font-size: 16px;}
.form__group {
        font-size: larger;
    margin-left: 300px;
    position: relative;
    padding: 15px 0 0;
    margin-top: 10px;
    width: 50%;
}
.form__fieldd {
    
    font-family: inherit;
    width: 50px;
    border: 0;
    border-bottom:  2px solid #000000;
    border-right:  2px solid #000000;
    outline: 0;
    font-size: 1000px;
    color: #000000;
    padding: 7px 0;
    background: transparent;
    transition: border-color 0.2s;
}

.form__field {
  

    font-family: inherit;
    width: 100%;
    border: 0;
    border-bottom: 2px solid #000000;
    border-right:  2px solid #000000;
    outline: 0;
    font-size: 1.3rem;
    color: #000000;
    padding: 7px 0;
    background: transparent;
    transition: border-color 0.2s;
}
.form__field::placeholder {
    color: transparent;
}
.form__field:placeholder-shown ~ .form__label {
    font-size: 1.3rem;
    cursor: text;
    top: 20px;
}
.form__label {
    position: absolute;
    top: 0;
    display: block;
    transition: 0.2s;
    font-size: 1rem;
    color: #9daa11;
}
.form__field:focus {
    padding-bottom: 6px;
    font-weight: 700;
    border-width: 3px;
    border-image: linear-gradient(to right, #d6cf09, #000000);
    border-image-slice: 1;
}
.form__field:focus ~ .form__label {
    position: absolute;
    top: 0;
    display: block;
    transition: 0.2s;
    font-size: 1rem;
    color: #000000;
    font-weight: 700;
}
/* reset input */
.form__field:required, .form__field:invalid {
    box-shadow: none;
}
.btn-show-pass {
    font-size: 15px;
    color: #000000;
  
    display: -webkit-box;
    display: -webkit-flex;
    display: -moz-box;
    display: -ms-flexbox;
    display: flex;
    align-items: center;
    position: absolute;
    height: 100%;
    top: 0;
    right: 0;
    padding-right: 5px;
    cursor: pointer;
    -webkit-transition: all 0.4s;
    -o-transition: all 0.4s;
    -moz-transition: all 0.4s;
    transition: all 0.4s;
  }
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.navbar {
    font-family: georgia;
    background: rgb(121,93,9);
    background: linear-gradient(90deg, rgba(121,93,9,1) 0%, rgba(202,237,34,1) 100%);
    overflow: hidden;
}


.navbar a {
    float: left;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
}

.navbar a:hover {
    background-color: #ddd;
    color: black;
}

/* Apply styles for active paragraph link */
.navbar a.active {
    color: brown; /* Change this color to your desired active color */
}

.phone-input {
      display: flex;
    }

.phone-input input {
      flex: 1;
      margin: 5px;
      padding: 10px;
      font-size: 16px;}
.content {
    display: none;
    padding: 20px;
}
  .ye{
    visibility: hidden;
  }
  .form__fieldd {
    
    font-family: inherit;
    width: 50px;
    border: 0;
    border-bottom:  2px solid #000000;
    border-right:  2px solid #000000;
    outline: 0;
    font-size: 1000px;
    color: black;
    padding: 7px 0;
    background: transparent;
    transition: border-color 0.2s;
}
  .r{

  width:50px;
    border: none;
    background-color: none;
  }
  button{
    background: none;
    border: none;
  }
  
  i:hover{
    
    cursor:pointer;
  }
  button:hover{
    
    cursor:pointer;
  }

 </style>

<body>
    <div class="navbar">
        <a href="#" onclick="showParagraph('paragraph5')">Signature</a>
        <a href="#" onclick="showParagraph('paragraph1')">Ajouter Admin</a>
        <a href="#" onclick="showParagraph('paragraph2')">Ajouter Utilisateur</a>
        <a href="#" onclick="showParagraph('paragraph3')">Liste Utilisateurs</a>
        <a href="#" onclick="showParagraph('paragraph4')">Liste Admins</a>
        
    </div><br>
    <div id="paragraph5" class="content">
    <form action="index2.php" style="text-align: center;" method="post">
        <h1 style="font-family: georgia; margin-top: 0px;"  >récuperation des informations</h1><br><br>
        
        <div class="form__group field">

            <input type="text" class="form__field" placeholder="Name" name="nom" id='nom' required />
            <label style="font-family: georgia;" for="nom" class="form__label">Name</label></div>

        <div class="form__group field">

            <input type="text" class="form__field" placeholder="Email" name="email" id='email' required />
            <label style="font-family: georgia;" for="email" class="form__label">Email</label></div>

        

            

<div class="form__group field">

            <input type="text" class="form__field" placeholder="Fonction" name="fct" id='fct' required />
            <label style="font-family: georgia;" for="fct" class="form__label">Fonction</label></div><br>
            
            <div class="form__group field">
                <div  class="phone-input">
                    <input  class="form__fieldd" maxlength="4" name="tcountry-code" id="country-code" oninput="handleInput(this, 'country-code', 'first-part')" required type="number" disabled placeholder="+212" oninput="moveFocus(this, 4)" />
                    <input class="form__fieldd" maxlength="3" name="tfirst-part" id="first-part" required type="number" oninput="handleInput(this, 'country-code', 'second-part')" oninput="moveFocus(this, 3)" />
                    <input class="form__fieldd" maxlength="3" name="tsecond-part" id="second-part" required type="number" oninput="handleInput(this, 'first-part', 'third-part')" oninput="moveFocus(this, 3)" />
                    <input class="form__fieldd" maxlength="3" name="tthird-part" id="third-part" required type="text" oninput="handleInput(this, 'second-part', '')" oninput="limiterNombre(this)" />
                  </div>
                <label style="font-size: 20px; font-family: georgia;" for="name"  class="form__label">Téléphone</label></div><br>

                <div class="form__group field">
                <div class="phone-input">
                    <input class="form__fieldd" maxlength="4" name="mcountry-code" id="mcountry-code" required type="number" oninput="handleInput(this, 'mcountry-code', 'mfirst-part')" disabled placeholder="+212" oninput="moveFocus(this, 4)" />
                    <input class="form__fieldd" maxlength="3" name="mfirst-part" id="mfirst-part" required type="number" oninput="handleInput(this, 'mcountry-code', 'msecond-part')" oninput="moveFocus(this, 3)" />
                    <input class="form__fieldd" maxlength="3" name="msecond-part" id="msecond-part" required type="number" oninput="handleInput(this, 'mfirst-part', 'mthird-part')" oninput="moveFocus(this, 3)" />
                    <input class="form__fieldd" maxlength="3" name="mthird-part" id="mthird-part" required type="text" oninput="handleInput(this, 'msecond-part', '')" oninput="limiterNombre(this)" />
                  </div>
                <label style="font-size: 20px; font-family: georgia;" for="name"  class="form__label">Mobile</label></div>

        <div class="buttons-container">
<button type="submit" class="button-64" role="button"><span style="font-size: 30px; font-family: georgia;"  class="text">Confirmer</span></button>
<button type="reset" class="button-64" role="button"><span style="font-size: 30px; font-family: georgia;" class="text">Effacer tout</span></button>
        </div><br><br>
                    </form>
    </div>

    <div id="paragraph1" class="content">
    <form action="index11.php" style="text-align: center;" method="post">
<h2 style="font-family: georgia;" >Ajouter Nouveau Admin</h2>



<div class="form__group field">
                <input type="text" class="form__field" placeholder="Login" maxlength="9" name="nlog" id='nlog' required />
                <label style="font-family: georgia;" for="nlog"  class="form__label">Login</label></div>


                

<div class="form__group field">

                <input type="text" class="form__field" placeholder="Telephone" maxlength="9"   name="npswd" id='npswd' required />
                <label style="font-family: georgia;" for="npswd" class="form__label">Mot de Passe</label></div>


    <button  class="boutton-64" role="button"><span style="font-family: georgia;" class="text">ajouter Utilisateur</span></button>
  
    </form>
    </div>

    <div id="paragraph2" class="content">
    <form action="index1.php" style="text-align: center;" method="post">
<h2 style="font-family: georgia;" >Ajouter Nouveau Utilisateur</h2>



<div class="form__group field">
                <input type="text" class="form__field" placeholder="Login" maxlength="9" name="nlog" id='nlog' required />
                <label style="font-family: georgia;" for="nlog"  class="form__label">Login</label></div>


                

<div class="form__group field">

                <input type="text" class="form__field" placeholder="Mot de Passe" maxlength="9"   name="npswd" id='npswd' required />
                <label style="font-family: georgia;" for="npswd" class="form__label">Mot de Passe</label></div>


    <button  class="boutton-64" role="button"><span style="font-family: georgia;" class="text">ajouter compte</span></button>
  </a:button>
    </form>
    </div><br><br>

    <div style="justify-items: center;" id="paragraph3" class="content">
     <?php   
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "conn1";
     $conn = new mysqli($servername, $username, $password, $dbname);
     
     if ($conn->connect_error) {
         die("Erreur de connexion à la base de données : " . $conn->connect_error);
     }
    $sql = "SELECT * FROM empl WHERE logi IS NOT NULL AND logi <> ''";
    $result = $conn->query($sql);
    if (isset($_POST['nlog'])) {
        $nnom = $_POST['nlog'];
    }
    if (isset($_POST['npswd'])) {
        $npasswd = $_POST['npswd'];
    }
    
    
    
    if ($result !== false && $result->num_rows > 0){
        echo "<table style='width: 50%;'>";
        
        
        echo "<caption style='margin-left: -170px; font-size: 30px; font-family: georgia;'>Table des Utilisateurs</caption>";

        echo "<tr><th>utilisateur</th><th>mot de passe</th></tr>";
    
        if ($result->num_rows > 0) { while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["logi"] . "</td>";
            echo "<td class='ye cellToHide'>" . $row["passwd"] . "</td>";
            echo '<td class="r"><i class="fas fa-eye-slash eyeIcon" onclick="toggleContentVisibility(this)"></i></td>';
            echo '<td class="r">
            <form onsubmit="return confirmDelete();" action="delete_user.php" method="post">
                <input type="hidden" name="delete_id" value="' . $row["id"] . '">
                <button><img src="gb.png" height="20px"></button>
                
            </form>
          </td>';
    echo "</tr>";        echo "</tr>";
            
        }
    
        echo "</table>";echo "</div>";
    }else {
        echo "<tr><td style='font-family: georgia;'>Aucun utilisateur trouvé.</td></tr>";
    }}
        
    
        ?>
    </div>

    <div id="paragraph4" class="content">
    <?php
     
     $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "conn1";
     $conn = new mysqli($servername, $username, $password, $dbname);
     
     if ($conn->connect_error) {
         die("Erreur de connexion à la base de données : " . $conn->connect_error);
     }
     
     
     $sql = "SELECT * FROM admin WHERE logi IS NOT NULL AND logi <> ''";
     $result = $conn->query($sql);
     if (isset($_POST['nlog'])) {
         $nnom = $_POST['nlog'];
     }
     if (isset($_POST['npswd'])) {
         $npasswd = $_POST['npswd'];
     }
     
     
     
     if ($result !== false && $result->num_rows > 0){
         echo "<div class='table-container'>";
         
         echo "<table style='width: 50%;'>";
 echo "<caption style='margin-left: -180px; font-size: 30px; font-family: georgia;'>Table des Administrateurs</caption>";
 echo "<tr><th>utilisateur</th><th>mot de passe</th></tr>";
 
 if ($result->num_rows > 0) {
   while ($row = $result->fetch_assoc()) {
       echo "<tr>";
       echo "<td>" . $row["logi"] . "</td>";
       echo "<td class='ye cellToHide'>" . $row["passwd"] . "</td>";
       echo '<td class="r"><i class="fas fa-eye-slash eyeIcon" onclick="toggleContentVisibility(this)"></i></td>';
       echo '<td class="r">
           <form onsubmit="return confirmDelete();" action="delete_user1.php" method="post">
               <input type="hidden" name="delete_id" value="' . $row["id"] . '">
               <button role="button"><img src="gb.png" height="20px"></button>
           </form>
       </td>';
       echo "</tr>";
   }
 }
 echo "</table>";
     }else {
         echo "<tr><td style='font-family: georgia;'>Aucun admin trouvé.</td></tr>";
     }?>
    </div>
    

    <script>
        function showParagraph(paragraphId) {
            const paragraphs = document.getElementsByClassName('content');
            for (let i = 0; i < paragraphs.length; i++) {
                paragraphs[i].style.display = 'none';
            }
            document.getElementById(paragraphId).style.display = 'block';
        }
        function showParagraph(paragraphId) {
            const paragraphs = document.getElementsByClassName('content');
            for (let i = 0; i < paragraphs.length; i++) {
                paragraphs[i].style.display = 'none';
            }
            document.getElementById(paragraphId).style.display = 'block';
        }

        function showParagraph(paragraphId) {
            const paragraphs = document.getElementsByClassName('content');
            for (let i = 0; i < paragraphs.length; i++) {
                paragraphs[i].style.display = 'none';
            }
            document.getElementById(paragraphId).style.display = 'block';
            
            localStorage.setItem('lastParagraph', paragraphId);
        }

        window.onload = function() {
          const lastParagraph = localStorage.getItem('lastParagraph');
            if (lastParagraph) {
                showParagraph(lastParagraph);
            } else {
                showParagraph("paragraph5");
            }
        };
        function handleInput(input, prevInputId, nextInputId) {
      const currentValue = input.value;

      if (currentValue === '') {
        if (prevInputId) {
          const prevInput = document.getElementById(prevInputId);
          if (prevInput && prevInput.value !== '') {
            prevInput.focus();
            return;
          }
        }
      }

      if (input.selectionStart === 0 && input.selectionEnd === 0) {
        if (prevInputId) {
          const prevInput = document.getElementById(prevInputId);
          if (prevInput) {
            prevInput.focus();
            return;
          }
        }
      }

      const maxLength = parseInt(input.getAttribute('maxlength'));
      if (currentValue.length >= maxLength) {
        if (nextInputId) {
          const nextInput = document.getElementById(nextInputId);
          if (nextInput) {
            nextInput.focus();
          }
        }
      }
    }
  






function limiterNombre(input) {
    const maxLength = 30;
  
    var bg=input.replace(/\D/g, "");

    if (input.value.length > maxLength) {
      input.value = input.value.slice(0, maxLength);
    }
  }
    </script>

</body>
    
        
        
    



</html>