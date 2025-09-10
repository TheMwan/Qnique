var objPeople = [
    {
        username : "admin",
        password : "1234"
    }
]
function getInfo() {
    var username = document.getElementById('username')
    var password = document.getElementById('password')

    for (var i = 0 ; i< objPeople.length;i++) {
        if (username == objPeople[i].username && password == objPeople[i].password) {
            console.log("Welcome back, " + username)
            alert("Welcome back, " + username);
            window.location.href = "home.html";
            return
        }

    }
    console.log("incorrect username or password");
    alert("incorrect username or password");
}
