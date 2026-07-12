function validasi(){
    let nama = document.getElementById("nama").value;
    let email = document.getElementById("email").value;
    let hari = document.getElementById("hari").value;

    document.getElementById("errorNama").innerHTML = "";
    document.getElementById("errorEmail").innerHTML = "";
    document.getElementById("errorHari").innerHTML = "";

    if(nama==""){
        document.getElementById("errorNama").innerHTML = "Nama tidak boleh kosong";
        return false;
    }

    if(email==""){
        document.getElementById("errorEmail").innerHTML = "Email tidak boleh kosong";
        return false;
    }

    if(hari < 1 || isNaN(hari)){
        document.getElementById("errorHari").innerHTML = "Minimal 1 hari";
        return false;
    }

    return true;
}