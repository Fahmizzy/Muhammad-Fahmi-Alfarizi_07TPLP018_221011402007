<?php
$conn = mysqli_connect("localhost", "root", "", "phpdasar");
function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row= mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}


function registrasi($data){
    global $conn;

    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $password2 = mysqli_real_escape_string($conn, $data["password2"]);

    $result = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    if(mysqli_fetch_assoc($result)){
        echo "<script>
                alert('Username Sudah Terdaftar!')
              </script>";
        return false;
    }

    if($password !== $password2){
        echo "<script>
                alert('Konfirmasi Password Tidak Sesuai!');
              </script>";
        return false;      
    }

    $password = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO user VALUES('', '$username', '$password')");

    return mysqli_affected_rows($conn);
}

function daftar($data){
    global $conn;

    $nama = mysqli_real_escape_string($conn, $_POST["nama"]);
    $nim = mysqli_real_escape_string($conn, $_POST["nim"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $jurusan = mysqli_real_escape_string($conn, $_POST["jurusan"]);
    $turnamen = mysqli_real_escape_string($conn, $_POST["turnamen"]);

    $sql = "INSERT INTO mahasiswa (nama, nim, email, jurusan, turnamen) VALUES ('$nama', '$nim', '$email', '$jurusan', '$turnamen')";
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}
?>