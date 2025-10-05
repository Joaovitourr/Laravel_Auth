<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    
    <style>
        /* Resetando algumas propriedades básicas */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 24px;
        }

        .textbox {
            margin-bottom: 20px;
        }

        .textbox input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .textbox input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Login</h2>
            <form method="POST" action="{{ route('auth.login')}}">
                <div class="textbox">
                    <input type="text" placeholder="Usuário" required id="email" name="email">
                </div>
                <div class="textbox">
                    <input type="password" placeholder="Senha" required id="password" name="password">
                </div>
                <input type="submit" value="Entrar" class="btn-login btn">
                    <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}" />
            </form>
        </div>
    </div>
</body>

<script> 


  
// const login =  () => { 

       
//     const btn = document.querySelector(".btn");

//     btn.addEventListener("click", (e) => {

//         e.preventDefault();


//         const email = document.getElementById('email').value;
//         const password = document.getElementById('password').value;
//         const token = document.getElementById('token').value;


//         fetch("{{ route('auth.login') }}", {
//             method: "POST",
//             headers:  {'Content-type' : "application/json",
//             'X-CSRF-TOKEN' : token},
//             body: JSON.stringify({
//                 email: email, 
//                 password: password, 
            
//             })
//         }).then(response => response.json())
//         .then((data) => {

//             console.log(data);
           
//             if(data.success){
//                 window.location = data.success;
//             }
//         })

 

// })


// }


// login();

</script>
</html>
